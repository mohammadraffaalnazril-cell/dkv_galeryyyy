@extends('layouts.app', ['title' => 'Kelola Karya (Admin) - DKV Gallery'])

@push('styles')
    @include('admin.partials.datatables-styles')
@endpush

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('admin.dashboard') }}" class="dkv-back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard Admin
        </a>
    </div>
    <div class="dkv-surface p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-0">Kelola Seluruh Karya</h2>
        </div>
        <a href="{{ route('works.create') }}" class="btn btn-purple btn-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i> Unggah Karya
        </a>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('admin.works.index') }}" method="GET" class="card border-0 rounded-4 shadow-sm bg-white p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3" placeholder="Cari judul karya...">
            </div>
            <div class="col-6 col-md-3">
                <select name="category" class="form-select rounded-3">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select rounded-3">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="featured" class="form-select rounded-3">
                    <option value="">Semua Tipe</option>
                    <option value="1" {{ request('featured') === '1' ? 'selected' : '' }}>Karya Pilihan</option>
                    <option value="0" {{ request('featured') === '0' ? 'selected' : '' }}>Reguler</option>
                </select>
            </div>
            <div class="col-6 col-md-1 d-grid">
                <button type="submit" class="btn btn-purple">Filter</button>
            </div>
        </div>
    </form>

    <!-- Works Table -->
    <div class="dkv-table-card">
        <div class="dkv-table-title">Daftar Karya <span>({{ $works->count() }})</span></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" data-datatable data-empty-text="Tidak ada karya ditemukan.">
                <thead>
                    <tr>
                        <th>Judul Karya</th>
                        <th>Kreator</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Karya Pilihan</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($works as $work)
                        <tr class="{{ $work->status === 'draft' ? 'dkv-row-draft' : '' }}">
                            <td data-search="{{ $work->judul }}" data-order="{{ $work->judul }}">
                                <div class="dkv-row-media">
                                    @if ($work->thumbnail && !str_starts_with($work->thumbnail, 'sample_'))
                                        <img src="{{ media_thumb_url($work->thumbnail, 120) }}" alt="" class="dkv-thumb-sm" loading="lazy" decoding="async">
                                    @else
                                        <span class="dkv-thumb-sm"><i class="bi bi-image"></i></span>
                                    @endif
                                    <div class="overflow-hidden">
                                        <a href="{{ route('works.show', $work->id) }}" class="dkv-cell-title text-truncate" style="max-width: 240px;">
                                            {{ $work->judul }}
                                        </a>
                                        <div class="dkv-cell-sub">
                                            {{ $work->views_count }} views · {{ $work->likes_count }} likes
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <img src="{{ $work->user && $work->user->foto_profil ? media_url($work->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($work->user->nama_lengkap ?? 'K') . '&background=eef2ff&color=4f46e5' }}" alt="" class="dkv-avatar-sm" loading="lazy" decoding="async">
                                    <span class="fw-medium text-dark">{{ $work->user->nama_lengkap ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <span class="dkv-chip dkv-chip-gray">{{ $work->category->nama_category ?? '-' }}</span>
                            </td>
                            <td data-order="{{ $work->status }}" class="text-nowrap">
                                <form action="{{ route('admin.works.toggle-status', $work->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="dkv-chip {{ $work->status === 'published' ? 'dkv-chip-green' : 'dkv-chip-rose' }}" title="Klik untuk ubah status">
                                        {{ ucfirst($work->status) }}
                                    </button>
                                </form>
                            </td>
                            <td data-order="{{ $work->is_featured ? 1 : 0 }}" class="text-nowrap">
                                <form action="{{ route('admin.works.toggle-featured', $work->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="dkv-chip {{ $work->is_featured ? 'dkv-chip-indigo' : 'dkv-chip-gray' }}" title="Klik untuk ubah Karya Pilihan">
                                        {{ $work->is_featured ? 'Pilihan' : 'Reguler' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('works.show', $work->id) }}" class="dkv-icon-btn dkv-icon-btn-view" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('works.edit', $work->id) }}" class="dkv-icon-btn dkv-icon-btn-edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('works.destroy', $work->id) }}" method="POST" onsubmit="return confirm('Hapus karya ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dkv-icon-btn dkv-icon-btn-delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('admin.partials.datatables-scripts')
@endpush
