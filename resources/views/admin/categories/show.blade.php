@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        {{-- Breadcrumb --}}
        <div style="margin-bottom: 4px; display: flex; align-items: center; gap: 6px; font-size: 14px;">
            <a href="{{ route('admin.categories.index', ['type' => $category->type]) }}" style="color: #71717a;"><i class="fas fa-arrow-left"></i> Kategori {{ $category->isVideo() ? 'Video' : 'Foto' }}</a>
        </div>
        <h1 style="display: flex; align-items: center; gap: 12px;">
            <span style="width: 40px; height: 40px; background: linear-gradient(135deg, {{ $category->isVideo() ? 'rgba(245,158,11,0.15), rgba(239,68,68,0.1)' : 'rgba(167,139,250,0.15), rgba(245,158,11,0.1)' }}); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <i class="fas {{ $category->isVideo() ? 'fa-video' : 'fa-camera' }}" style="color: {{ $category->isVideo() ? '#f59e0b' : '#a78bfa' }};"></i>
            </span>
            {{ $category->name }}
            <span class="badge" style="font-size: 14px;">{{ $media->count() }} {{ $category->isVideo() ? 'video' : 'foto' }}</span>
        </h1>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('admin.photos.create', ['category' => $category->id, 'type' => $category->type]) }}" class="btn btn-primary"><i class="fas fa-plus"></i> Upload ke {{ $category->name }}</a>
    </div>
</div>

@if($media->count())
    @if($category->isVideo())
        {{-- Video Grid --}}
        <div class="card">
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px;">
                @foreach($media as $item)
                <div style="background: #0f1117; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.04);">
                    <div style="position: relative; aspect-ratio: 16/9; background: #0a0b0f; overflow: hidden;">
                        @if($item->isGdriveVideo())
                            <iframe src="{{ $item->gdrive_embed_url }}" style="width: 100%; height: 100%; border: none;" allowfullscreen allow="autoplay"></iframe>
                        @else
                            <video src="{{ $item->image_url }}" muted preload="none" style="width: 100%; height: 100%; object-fit: cover;" onmouseover="this.play()" onmouseout="this.pause(); this.currentTime=0;"></video>
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 44px; height: 44px; background: rgba(0,0,0,0.6); border-radius: 50%; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                                <i class="fas fa-play" style="color: #fff; font-size: 14px;"></i>
                            </div>
                        @endif
                        @if($item->is_featured)
                            <span style="position: absolute; top: 6px; right: 6px; background: rgba(245,158,11,0.9); color: #fff; padding: 3px 6px; border-radius: 5px; font-size: 10px; z-index: 2;"><i class="fas fa-star"></i></span>
                        @endif
                    </div>
                    <div style="padding: 12px;">
                        <div style="font-size: 13px; color: #e4e4e7; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 6px;">{{ $item->title }}</div>
                        <div class="actions">
                            <a href="{{ route('admin.photos.edit', $item) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.photos.destroy', $item) }}?from_category=1" method="POST" onsubmit="return confirm('Hapus video ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @else
        {{-- Photo Grid --}}
        <div class="card">
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px;">
                @foreach($media as $item)
                <div style="background: #0f1117; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.04);">
                    <div style="position: relative; aspect-ratio: 4/3; overflow: hidden;">
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform=''">
                        @if($item->is_featured)
                            <span style="position: absolute; top: 6px; right: 6px; background: rgba(245,158,11,0.9); color: #fff; padding: 3px 6px; border-radius: 5px; font-size: 10px;"><i class="fas fa-star"></i></span>
                        @endif
                    </div>
                    <div style="padding: 10px;">
                        <div style="font-size: 12px; color: #e4e4e7; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 6px;">{{ $item->title }}</div>
                        <div class="actions">
                            <a href="{{ route('admin.photos.edit', $item) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.photos.destroy', $item) }}?from_category=1" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endif
@else
    <div class="card" style="text-align: center; padding: 60px 24px;">
        <i class="fas {{ $category->isVideo() ? 'fa-video' : 'fa-cloud-upload-alt' }}" style="font-size: 48px; color: #3f3f46; margin-bottom: 16px;"></i>
        <p style="color: #71717a; margin-bottom: 16px;">Belum ada {{ $category->isVideo() ? 'video' : 'foto' }} di kategori ini.</p>
        <a href="{{ route('admin.photos.create', ['category' => $category->id, 'type' => $category->type]) }}" class="btn btn-primary"><i class="fas fa-plus"></i> Upload Sekarang</a>
    </div>
@endif
@endsection
