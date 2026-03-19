@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>Pengaturan Website</h1>
</div>

<div class="card">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="form-group">
            <label for="site_name">Nama Website</label>
            <input type="text" class="form-control" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" placeholder="Nama Studio / Brand kamu">
        </div>

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $settings['name'] ?? '') }}" placeholder="Nama lengkap kamu (tampil di About)">
        </div>

        <div class="form-group">
            <label for="tagline">Tagline</label>
            <input type="text" class="form-control" id="tagline" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? '') }}" placeholder="Contoh: Capturing Moments, Creating Memories">
        </div>

        <div class="form-group">
            <label for="bio">Bio / Tentang</label>
            <textarea class="form-control" id="bio" name="bio" placeholder="Ceritakan tentang diri kamu sebagai fotografer...">{{ old('bio', $settings['bio'] ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="profile_photo">Foto Profil</label>
            <div class="file-input-wrapper" style="width: 100%;">
                <input type="file" name="profile_photo" id="profile_photo" accept="image/*" onchange="previewProfile(this)">
            </div>
            @if(!empty($settings['profile_photo']))
                <img src="{{ asset('storage/' . $settings['profile_photo']) }}" class="img-preview" id="profile_preview" alt="Profile" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-top: 10px;">
            @else
                <img class="img-preview" id="profile_preview" style="display:none; width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-top: 10px;" alt="Profile">
            @endif
        </div>

        <hr style="border-color: rgba(255,255,255,0.06); margin: 24px 0;">
        <h3 style="color: #fafafa; margin-bottom: 16px;">Kontak & Sosial Media</h3>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" placeholder="email@example.com">
        </div>

        <div class="form-group">
            <label for="whatsapp">Nomor WhatsApp</label>
            <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" placeholder="628xxxxxxxxxx (tanpa +, spasi, atau strip)">
            <small style="color: #71717a; margin-top: 4px; display: block;">Format: 628xxx (kode negara tanpa +)</small>
        </div>

        <div class="form-group">
            <label for="instagram">Instagram</label>
            <input type="text" class="form-control" id="instagram" name="instagram" value="{{ old('instagram', $settings['instagram'] ?? '') }}" placeholder="https://instagram.com/username">
        </div>

        <div class="form-group">
            <label for="github">GitHub</label>
            <input type="text" class="form-control" id="github" name="github" value="{{ old('github', $settings['github'] ?? '') }}" placeholder="https://github.com/username">
        </div>

        <div class="form-group">
            <label for="linkedin">LinkedIn</label>
            <input type="text" class="form-control" id="linkedin" name="linkedin" value="{{ old('linkedin', $settings['linkedin'] ?? '') }}" placeholder="https://linkedin.com/in/username">
        </div>

        <hr style="border-color: rgba(255,255,255,0.06); margin: 24px 0;">
        <h3 style="color: #fafafa; margin-bottom: 16px;">Media & Dokumen</h3>

        <div class="form-group">
            <label for="showreel_video">Video Showreel (Hero Background)</label>
            <div class="file-input-wrapper" style="width: 100%;">
                <input type="file" name="showreel_video" id="showreel_video" accept="video/*">
            </div>
            <small style="color: #71717a; margin-top: 4px; display: block;">Format: MP4, MOV, WEBM — Max 50MB. Akan tampil di background hero section.</small>
            @if(!empty($settings['showreel_video']))
                <div style="margin-top: 10px; padding: 10px 16px; background: rgba(167,139,250,0.1); border: 1px solid rgba(167,139,250,0.2); border-radius: 10px; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-video" style="color: #a78bfa;"></i>
                    <span style="color: #d4d4d8; font-size: 13px;">Showreel terupload ✓</span>
                </div>
            @endif
        </div>

        <div class="form-group">
            <label for="cv_file">CV / Resume (PDF)</label>
            <div class="file-input-wrapper" style="width: 100%;">
                <input type="file" name="cv_file" id="cv_file" accept="application/pdf">
            </div>
            <small style="color: #71717a; margin-top: 4px; display: block;">Format: PDF — Max 10MB. Pengunjung bisa download dari halaman portfolio.</small>
            @if(!empty($settings['cv_file']))
                <div style="margin-top: 10px; padding: 10px 16px; background: rgba(245,158,11,0.1); border: 1px solid rgba(245,158,11,0.2); border-radius: 10px; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-file-pdf" style="color: #f59e0b;"></i>
                    <span style="color: #d4d4d8; font-size: 13px;">CV terupload ✓</span>
                    <a href="{{ asset('storage/' . $settings['cv_file']) }}" target="_blank" style="color: #f59e0b; font-size: 13px; margin-left: 8px;">Lihat</a>
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengaturan</button>
    </form>
</div>

<script>
function previewProfile(input) {
    const preview = document.getElementById('profile_preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
