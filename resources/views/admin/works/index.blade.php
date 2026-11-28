@extends('layouts.app', ['title' => 'Kelola Karya (Admin) - DKV Gallery'])

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-2">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard Admin
            </a>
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
    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul Karya</th>
                        <th>Kreator</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Karya Pilihan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($works as $work)
                        <tr>
                            <td>
                                <a href="{{ route('works.show', $work->id) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $work->judul }}
                                </a>
                                <div class="text-muted small">
                                    <i class="bi bi-eye me-1"></i>{{ $work->views_count }} ·
                                    <i class="bi bi-heart me-1"></i>{{ $work->likes_count }}
                                </div>
                            </td>
                            <td class="small text-secondary">{{ $work->user->nama_lengkap ?? '-' }}</td>
                            <td><span class="category-tag-badge">{{ $work->category->nama_category ?? '-' }}</span></td>
                            <td>
                                <form action="{{ route('admin.works.toggle-status', $work->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $work->status === 'published' ? 'btn-success' : 'btn-warning text-dark' }} rounded-pill px-3">
                                        {{ ucfirst($work->status) }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.works.toggle-featured', $work->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $work->is_featured ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
                                        <i class="bi {{ $work->is_featured ? 'bi-star-fill' : 'bi-star' }} me-1"></i>
                                        {{ $work->is_featured ? 'Pilihan' : 'Jadikan Pilihan' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('works.show', $work->id) }}" class="btn btn-sm btn-light border" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('works.edit', $work->id) }}" class="btn btn-sm btn-light border text-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('works.destroy', $work->id) }}" method="POST" onsubmit="return confirm('Hapus karya ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada karya ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $works->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
