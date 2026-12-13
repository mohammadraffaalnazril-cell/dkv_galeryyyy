@extends('layouts.app', ['title' => 'Kelola Kategori (Admin) - DKV Gallery'])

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
    <div class="dkv-surface p-4 mb-4">
        <h2 class="fw-bold text-dark mb-0">Kelola Kategori</h2>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- Form Tambah Kategori -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-4">
                <h5 class="fw-bold text-dark mb-3">Tambah Kategori Baru</h5>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_category" class="form-control rounded-3" placeholder="Contoh: Tipografi" required>
                    </div>
                    <button type="submit" class="btn btn-purple w-100">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Kategori -->
        <div class="col-12 col-lg-8">
            <div class="dkv-table-card">
                <div class="dkv-table-title">Daftar Kategori <span>({{ $categories->count() }})</span></div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0" data-datatable data-empty-text="Belum ada kategori.">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Karya</th>
                                <th class="text-end no-sort">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $cat)
                                <tr>
                                    <td data-search="{{ $cat->nama_category }}" data-order="{{ $cat->nama_category }}">
                                        <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="nama_category" value="{{ $cat->nama_category }}" class="dkv-inline-input" required>
                                            <button type="submit" class="dkv-icon-btn dkv-icon-btn-edit" title="Simpan perubahan">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-muted small text-nowrap">{{ $cat->slug }}</td>
                                    <td data-order="{{ $cat->works_count }}" class="text-nowrap">
                                        <a href="{{ route('admin.categories.show', $cat->id) }}" class="dkv-chip dkv-chip-indigo" title="Lihat daftar karya">
                                            {{ $cat->works_count }} Karya
                                        </a>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('admin.categories.show', $cat->id) }}" class="dkv-icon-btn dkv-icon-btn-view" title="Detail Daftar Karya">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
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
    </div>
</div>
@endsection

@push('scripts')
    @include('admin.partials.datatables-scripts')
@endpush
