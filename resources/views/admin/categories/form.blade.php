@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1>
        @if(isset($category))
            Edit Kategori
        @else
            Tambah Kategori {{ $type === 'video' ? 'Video' : 'Foto' }}
        @endif
    </h1>
    <a href="{{ route('admin.categories.index', ['type' => isset($category) ? $category->type : $type]) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card">
    <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        @unless(isset($category))
            <input type="hidden" name="type" value="{{ $type }}">
        @endunless

        @php $currentType = isset($category) ? $category->type : $type; @endphp

        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 12px 16px; background: {{ $currentType === 'video' ? 'rgba(245,158,11,0.08)' : 'rgba(167,139,250,0.08)' }}; border: 1px solid {{ $currentType === 'video' ? 'rgba(245,158,11,0.15)' : 'rgba(167,139,250,0.15)' }}; border-radius: 10px;">
            <i class="fas {{ $currentType === 'video' ? 'fa-video' : 'fa-camera' }}" style="color: {{ $currentType === 'video' ? '#f59e0b' : '#a78bfa' }};"></i>
            <span style="font-size: 13px; color: #a1a1aa;">
                Kategori ini untuk <strong style="color: #fafafa;">{{ $currentType === 'video' ? 'Video' : 'Foto' }}</strong>
            </span>
        </div>

        <div class="form-group">
            <label for="name">Nama Kategori</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required placeholder="{{ $currentType === 'video' ? 'Contoh: Wedding, Cinematic, Event' : 'Contoh: Landscape, Portrait, Street' }}">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> {{ isset($category) ? 'Simpan Perubahan' : 'Tambah Kategori' }}
        </button>
    </form>
</div>
@endsection
