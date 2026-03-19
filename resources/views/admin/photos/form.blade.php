@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ isset($photo) ? 'Edit ' . ($photo->isVideo() ? 'Video' : 'Foto') : ($type === 'video' ? 'Tambah Video' : 'Upload Foto') }}</h1>
    <a href="{{ route('admin.photos.index', ['type' => isset($photo) ? $photo->type : $type]) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

@if(isset($photo))
    {{-- EDIT MODE --}}
    <div class="card">
        <form action="{{ route('admin.photos.update', $photo) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $photo->title) }}" required>
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $photo->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if($photo->isVideo())
                {{-- VIDEO EDIT: Google Drive Link --}}
                <div class="form-group">
                    <label for="video_url">Link Google Drive</label>
                    <input type="url" class="form-control" id="video_url" name="video_url" value="{{ old('video_url', $photo->video_url) }}" required placeholder="https://drive.google.com/file/d/.../view">
                    <small style="color: #71717a; font-size: 12px;">Pastikan file di-set <strong>"Anyone with the link"</strong> agar bisa diakses publik.</small>
                </div>

                @if($photo->gdrive_embed_url)
                <div class="form-group">
                    <label>Preview Video</label>
                    <div style="max-width: 500px; aspect-ratio: 16/9; border-radius: 12px; overflow: hidden; margin-top: 8px; border: 1px solid rgba(255,255,255,0.06);">
                        <iframe src="{{ $photo->gdrive_embed_url }}" width="100%" height="100%" frameborder="0" allowfullscreen allow="autoplay"></iframe>
                    </div>
                </div>
                @endif
            @else
                {{-- PHOTO EDIT: File --}}
                <div class="form-group">
                    <label>Media Saat Ini</label>
                    <img src="{{ $photo->image_url }}" class="img-preview" alt="Preview">
                </div>

                <div class="form-group">
                    <label for="image">Ganti File (kosongkan jika tidak ingin mengubah)</label>
                    <div class="file-input-wrapper" style="width: 100%;">
                        <input type="file" name="image" id="image" accept="image/*">
                    </div>
                </div>
            @endif

            <div class="form-group">
                <label for="description">Deskripsi (opsional)</label>
                <textarea class="form-control" id="description" name="description">{{ old('description', $photo->description) }}</textarea>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $photo->is_featured) ? 'checked' : '' }}>
                    <label for="is_featured" style="color: #e4e4e7;">Tandai sebagai unggulan</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
@elseif($type === 'video')
    {{-- CREATE MODE: Video via Google Drive link --}}
    <div class="card">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 12px 16px; background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.15); border-radius: 10px;">
            <i class="fab fa-google-drive" style="color: #f59e0b;"></i>
            <span style="font-size: 13px; color: #a1a1aa;">
                Video menggunakan link <strong style="color: #fafafa;">Google Drive</strong>. Pastikan file di-set <strong style="color: #fafafa;">"Anyone with the link"</strong>.
            </span>
        </div>

        <form action="{{ route('admin.photos.store') }}" method="POST">
            @csrf
            <input type="hidden" name="upload_type" value="video">
            @if($selectedCategory)
                <input type="hidden" name="redirect_category" value="{{ $selectedCategory }}">
            @endif

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $selectedCategory) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="title">Judul Video</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Wedding Cinematic - Budi & Siti">
            </div>

            <div class="form-group">
                <label for="video_url">Link Google Drive</label>
                <input type="url" class="form-control" id="video_url" name="video_url" value="{{ old('video_url') }}" required placeholder="https://drive.google.com/file/d/.../view">
                <small style="color: #71717a; font-size: 12px; display: block; margin-top: 6px;">
                    <i class="fas fa-info-circle"></i> Cara mendapatkan link:
                    <strong>Google Drive → Klik kanan file → Share → Copy link</strong>
                </small>
            </div>

            {{-- Preview --}}
            <div class="form-group" id="videoPreviewWrapper" style="display: none;">
                <label>Preview</label>
                <div style="max-width: 500px; aspect-ratio: 16/9; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.06);">
                    <iframe id="videoPreviewIframe" src="" width="100%" height="100%" frameborder="0" allowfullscreen allow="autoplay"></iframe>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi (opsional)</label>
                <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1">
                    <label for="is_featured" style="color: #e4e4e7;">Tandai sebagai unggulan</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Tambah Video</button>
        </form>
    </div>
@else
    {{-- CREATE MODE: Photo multi-upload --}}
    <div class="card">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 12px 16px; background: rgba(167,139,250,0.08); border: 1px solid rgba(167,139,250,0.15); border-radius: 10px;">
            <i class="fas fa-camera" style="color: #a78bfa;"></i>
            <span style="font-size: 13px; color: #a1a1aa;">
                Upload foto ke kategori foto. Format: <strong style="color: #fafafa;">JPG, PNG, WEBP</strong> (maks 50MB). Judul otomatis dari nama file.
            </span>
        </div>

        <form action="{{ route('admin.photos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="upload_type" value="photo">
            @if($selectedCategory)
                <input type="hidden" name="redirect_category" value="{{ $selectedCategory }}">
            @endif

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $selectedCategory) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Foto</label>
                <div id="dropzone" style="border: 2px dashed rgba(255,255,255,0.1); border-radius: 16px; padding: 48px 24px; text-align: center; cursor: pointer; transition: all 0.3s; position: relative;">
                    <input type="file" name="files[]" id="fileInput" accept="image/*" multiple required style="position: absolute; inset: 0; opacity: 0; cursor: pointer;">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #3f3f46; margin-bottom: 12px;"></i>
                    <p style="color: #a1a1aa; font-size: 15px; margin-bottom: 4px;">Klik atau drag & drop file di sini</p>
                    <p style="color: #52525b; font-size: 13px;"><i class="fas fa-image"></i> Format: JPG, PNG, WEBP</p>
                </div>
            </div>

            <div id="previewGrid" style="display: none; margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 12px; font-size: 14px; font-weight: 500; color: #a1a1aa;">
                    <span id="fileCount">0</span> file dipilih
                </label>
                <div id="previewContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px;"></div>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1">
                    <label for="is_featured" style="color: #e4e4e7;">Tandai semua sebagai unggulan</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
                <i class="fas fa-upload"></i> Upload
            </button>
        </form>
    </div>
@endif

<script>
// ===== Photo file preview =====
const fileInput = document.getElementById('fileInput');
const dropzone = document.getElementById('dropzone');
const previewGrid = document.getElementById('previewGrid');
const previewContainer = document.getElementById('previewContainer');
const fileCount = document.getElementById('fileCount');
const uploadBtn = document.getElementById('uploadBtn');

if (fileInput) {
    fileInput.addEventListener('change', function() {
        previewContainer.innerHTML = '';
        const files = this.files;

        if (files.length > 0) {
            previewGrid.style.display = 'block';
            fileCount.textContent = files.length;
            uploadBtn.disabled = false;
            dropzone.style.borderColor = 'rgba(167,139,250,0.4)';

            Array.from(files).forEach((file, i) => {
                const name = file.name.replace(/\.[^/.]+$/, '');
                const size = (file.size / 1024 / 1024).toFixed(1);

                const card = document.createElement('div');
                card.style.cssText = 'background: #16181d; border: 1px solid rgba(255,255,255,0.06); border-radius: 12px; overflow: hidden;';

                const reader = new FileReader();
                reader.onload = e => {
                    card.innerHTML = `
                        <div style="width:100%; aspect-ratio:4/3; overflow:hidden;">
                            <img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div style="padding: 10px;">
                            <div style="font-size: 12px; color: #a1a1aa; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${name}"><i class="fas fa-image" style="color: #22c55e;"></i> ${name}</div>
                            <div style="font-size: 11px; color: #52525b; margin-top: 2px;">${size} MB</div>
                        </div>`;
                };
                reader.readAsDataURL(file);
                previewContainer.appendChild(card);
            });
        } else {
            previewGrid.style.display = 'none';
            uploadBtn.disabled = true;
        }
    });

    if (dropzone) {
        ['dragenter', 'dragover'].forEach(ev => {
            dropzone.addEventListener(ev, e => { e.preventDefault(); dropzone.style.borderColor = '#a78bfa'; });
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropzone.addEventListener(ev, e => { e.preventDefault(); dropzone.style.borderColor = 'rgba(255,255,255,0.1)'; });
        });
    }
}

// ===== Video GDrive preview =====
const videoUrlInput = document.getElementById('video_url');
const previewWrapper = document.getElementById('videoPreviewWrapper');
const previewIframe = document.getElementById('videoPreviewIframe');

if (videoUrlInput && previewWrapper) {
    let debounceTimer;
    videoUrlInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const url = this.value;
            const fileId = extractGdriveId(url);
            if (fileId) {
                previewIframe.src = 'https://drive.google.com/file/d/' + fileId + '/preview';
                previewWrapper.style.display = 'block';
            } else {
                previewWrapper.style.display = 'none';
                previewIframe.src = '';
            }
        }, 600);
    });

    function extractGdriveId(url) {
        if (!url) return null;
        let match = url.match(/\/file\/d\/([a-zA-Z0-9_-]+)/);
        if (match) return match[1];
        match = url.match(/[?&]id=([a-zA-Z0-9_-]+)/);
        if (match) return match[1];
        return null;
    }
}
</script>
@endsection
