@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>
        @if($type === 'video')
            <i class="fas fa-video" style="color: #f59e0b;"></i> Semua Video
        @else
            <i class="fas fa-camera" style="color: #a78bfa;"></i> Semua Foto
        @endif
    </h1>
    <a href="{{ route('admin.photos.create', ['type' => $type]) }}" class="btn btn-primary"><i class="fas fa-plus"></i> Upload {{ $type === 'video' ? 'Video' : 'Foto' }}</a>
</div>

<div class="card">
    @if($items->count())
        @if($type === 'video')
            {{-- Video Grid --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px;">
                @foreach($items as $item)
                <div style="background: #0f1117; border-radius: 14px; overflow: hidden; border: 1px solid rgba(255,255,255,0.04);">
                    <div style="position: relative; aspect-ratio: 16/9; background: #0a0b0f;">
                        <video src="{{ $item->image_url }}" muted preload="none" style="width: 100%; height: 100%; object-fit: cover;" onmouseover="this.play()" onmouseout="this.pause(); this.currentTime=0;"></video>
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 48px; height: 48px; background: rgba(0,0,0,0.6); border-radius: 50%; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                            <i class="fas fa-play" style="color: #fff; font-size: 16px;"></i>
                        </div>
                        @if($item->is_featured)
                            <span style="position: absolute; top: 8px; right: 8px; background: rgba(245,158,11,0.9); color: #fff; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;"><i class="fas fa-star"></i> Unggulan</span>
                        @endif
                    </div>
                    <div style="padding: 14px;">
                        <h4 style="font-size: 14px; color: #fafafa; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->title }}</h4>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="badge">{{ $item->category?->name ?? '-' }}</span>
                            <div class="actions">
                                <a href="{{ route('admin.photos.edit', $item) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.photos.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus video ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            {{-- Photo Grid --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 14px;">
                @foreach($items as $item)
                <div style="background: #0f1117; border-radius: 14px; overflow: hidden; border: 1px solid rgba(255,255,255,0.04);">
                    <div style="position: relative;">
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy" style="width: 100%; aspect-ratio: 4/3; object-fit: cover;">
                        @if($item->is_featured)
                            <span style="position: absolute; top: 8px; right: 8px; background: rgba(245,158,11,0.9); color: #fff; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;"><i class="fas fa-star"></i></span>
                        @endif
                    </div>
                    <div style="padding: 12px;">
                        <h4 style="font-size: 13px; color: #fafafa; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->title }}</h4>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="badge" style="font-size: 11px;">{{ $item->category?->name ?? '-' }}</span>
                            <div class="actions">
                                <a href="{{ route('admin.photos.edit', $item) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.photos.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    @else
        <p style="color: #71717a; text-align: center; padding: 48px;">
            <i class="fas {{ $type === 'video' ? 'fa-video' : 'fa-camera' }}" style="font-size: 48px; display: block; margin-bottom: 12px; opacity: 0.3;"></i>
            Belum ada {{ $type === 'video' ? 'video' : 'foto' }}.
            <a href="{{ route('admin.photos.create', ['type' => $type]) }}">Upload sekarang!</a>
        </p>
    @endif
</div>
@endsection
