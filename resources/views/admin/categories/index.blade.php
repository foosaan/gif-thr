@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>
        @if($type === 'video')
            <i class="fas fa-video" style="color: #f59e0b;"></i> Kategori Video
        @else
            <i class="fas fa-camera" style="color: #a78bfa;"></i> Kategori Foto
        @endif
    </h1>
    <div style="display: flex; gap: 10px; align-items: center;">
        {{-- Type Tabs --}}
        <a href="{{ route('admin.categories.index', ['type' => 'photo']) }}"
           style="padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all 0.2s; {{ $type === 'photo' ? 'background: rgba(167,139,250,0.15); color: #a78bfa; border: 1px solid rgba(167,139,250,0.3);' : 'color: #71717a; border: 1px solid rgba(255,255,255,0.06);' }}">
            <i class="fas fa-camera"></i> Foto
        </a>
        <a href="{{ route('admin.categories.index', ['type' => 'video']) }}"
           style="padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all 0.2s; {{ $type === 'video' ? 'background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3);' : 'color: #71717a; border: 1px solid rgba(255,255,255,0.06);' }}">
            <i class="fas fa-video"></i> Video
        </a>
        <a href="{{ route('admin.categories.create', ['type' => $type]) }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
    </div>
</div>

@if($categories->count())
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        @foreach($categories as $category)
        <div style="background: #12141a; border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; overflow: hidden; transition: all 0.3s; cursor: pointer;" onclick="window.location='{{ route('admin.categories.show', $category) }}'" onmouseover="this.style.transform='translateY(-4px)'; this.style.borderColor='rgba(167,139,250,0.2)'; this.style.boxShadow='0 12px 40px rgba(0,0,0,0.4)';" onmouseout="this.style.transform=''; this.style.borderColor='rgba(255,255,255,0.06)'; this.style.boxShadow='';">
                {{-- Cover --}}
                <div style="position: relative; width: 100%; aspect-ratio: 16/9; background: linear-gradient(135deg, #1a1b2e 0%, #0f1117 100%); overflow: hidden;">
                    @if($category->cover)
                        @if($category->cover->isVideo())
                            <video src="{{ $category->cover->image_url }}" muted preload="none" style="width: 100%; height: 100%; object-fit: cover;"></video>
                        @else
                            <img src="{{ $category->cover->thumbnail_url }}" alt="{{ $category->name }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform=''">
                        @endif
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 8px;">
                            <i class="fas fa-folder-open" style="font-size: 32px; color: #3f3f46;"></i>
                            <span style="font-size: 12px; color: #52525b;">Belum ada media</span>
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div style="padding: 16px 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <div>
                            <h3 style="color: #fafafa; font-size: 17px; font-weight: 600; margin-bottom: 2px;">{{ $category->name }}</h3>
                            <span style="color: #52525b; font-size: 12px;">{{ $category->slug }}</span>
                        </div>
                        <div style="display: flex; gap: 6px;" onclick="event.stopPropagation();">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Semua media juga akan terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <i class="fas {{ $type === 'video' ? 'fa-video' : 'fa-camera' }}" style="color: {{ $type === 'video' ? '#f59e0b' : '#a78bfa' }}; font-size: 13px;"></i>
                        <span style="color: #e4e4e7; font-weight: 600; font-size: 15px;">{{ $category->media_count }}</span>
                        <span style="color: #71717a; font-size: 12px;">{{ $type === 'video' ? 'video' : 'foto' }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card" style="text-align: center; padding: 60px 24px;">
        <i class="fas {{ $type === 'video' ? 'fa-video' : 'fa-camera' }}" style="font-size: 48px; color: #3f3f46; margin-bottom: 16px;"></i>
        <p style="color: #71717a; margin-bottom: 16px;">Belum ada kategori {{ $type === 'video' ? 'video' : 'foto' }}.</p>
        <a href="{{ route('admin.categories.create', ['type' => $type]) }}" class="btn btn-primary"><i class="fas fa-plus"></i> Buat Sekarang</a>
    </div>
@endif
@endsection
