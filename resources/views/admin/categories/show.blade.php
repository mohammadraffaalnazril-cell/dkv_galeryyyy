@extends('layouts.app', ['title' => 'Detail Kategori: ' . $category->nama_category . ' (Admin) - DKV Gallery'])

@push('styles')
    @include('admin.partials.datatables-styles')
@endpush

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('admin.categories.index') }}" class="dkv-back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Kelola Kategori
        </a>
    </div>

    <div class="dkv-surface p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">{{ $category->nama_category }}</h2>
            <p class="text-secondary small mb-0">
                Slug: <code>{{ $category->slug }}</code> · Total {{ $category->works_count }} Karya
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-purple-outline btn-sm px-3 py-2">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
            </a>
            <a href="{{ route('works.create') }}" class="btn btn-purple btn-sm px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i> Unggah Karya
            </a>
        </div>
    </div>

    <div class="dkv-table-card">
        <div class="dkv-table-title">Karya Kategori {{ $category->nama_category }} <span>({{ $works->count() }})</span></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" data-datatable data-empty-text="Belum ada karya pada kategori ini.">
                <thead>
                    <tr>
                        <th>Judul Karya</th>
                        <th>Kreator</th>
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
