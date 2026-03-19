@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <a href="{{ route('admin.photos.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Upload</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $totalPhotos }}</div>
        <div class="stat-label"><i class="fas fa-camera" style="color: #a78bfa;"></i> Foto</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $totalVideos }}</div>
        <div class="stat-label"><i class="fas fa-video" style="color: #f59e0b;"></i> Video</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $totalCategories }}</div>
        <div class="stat-label"><i class="fas fa-folder"></i> Kategori</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $featuredCount }}</div>
        <div class="stat-label"><i class="fas fa-star" style="color: #f59e0b;"></i> Unggulan</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $totalVisitors }}</div>
        <div class="stat-label"><i class="fas fa-users" style="color: #22c55e;"></i> Pengunjung</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $todayVisitors }}</div>
        <div class="stat-label"><i class="fas fa-eye" style="color: #38bdf8;"></i> Hari Ini</div>
    </div>
</div>

{{-- Recent Photos --}}
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="color: #fafafa; display: flex; align-items: center; gap: 8px;"><i class="fas fa-camera" style="color: #a78bfa;"></i> Foto Terbaru</h3>
        <a href="{{ route('admin.photos.index', ['type' => 'photo']) }}" style="font-size: 13px; color: #a78bfa;">Lihat Semua →</a>
    </div>
    @if($recentPhotos->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px;">
            @foreach($recentPhotos as $photo)
            <div style="background: #0f1117; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.04);">
                <img src="{{ $photo->thumbnail_url }}" alt="{{ $photo->title }}" loading="lazy" style="width: 100%; aspect-ratio: 4/3; object-fit: cover;">
                <div style="padding: 10px;">
                    <div style="font-size: 13px; color: #e4e4e7; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $photo->title }}</div>
                    <div style="font-size: 11px; color: #71717a; margin-top: 2px;">{{ $photo->category->name }}</div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p style="color: #71717a; text-align: center; padding: 32px;">Belum ada foto. <a href="{{ route('admin.photos.create') }}">Upload sekarang!</a></p>
    @endif
</div>

{{-- Recent Videos --}}
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="color: #fafafa; display: flex; align-items: center; gap: 8px;"><i class="fas fa-video" style="color: #f59e0b;"></i> Video Terbaru</h3>
        <a href="{{ route('admin.photos.index', ['type' => 'video']) }}" style="font-size: 13px; color: #f59e0b;">Lihat Semua →</a>
    </div>
    @if($recentVideos->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 12px;">
            @foreach($recentVideos as $video)
            <div style="background: #0f1117; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.04);">
                <div style="position: relative; aspect-ratio: 16/9; background: #0a0b0f;">
                    <video src="{{ $video->image_url }}" muted preload="none" style="width: 100%; height: 100%; object-fit: cover;" onmouseover="this.play()" onmouseout="this.pause(); this.currentTime=0;"></video>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 40px; height: 40px; background: rgba(0,0,0,0.6); border-radius: 50%; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                        <i class="fas fa-play" style="color: #fff; font-size: 14px;"></i>
                    </div>
                </div>
                <div style="padding: 10px;">
                    <div style="font-size: 13px; color: #e4e4e7; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $video->title }}</div>
                    <div style="font-size: 11px; color: #71717a; margin-top: 2px;">{{ $video->category->name }}</div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p style="color: #71717a; text-align: center; padding: 32px;">Belum ada video. <a href="{{ route('admin.photos.create') }}">Upload sekarang!</a></p>
    @endif
</div>
@endsection
