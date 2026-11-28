@extends('layouts.app', ['title' => 'Kelola Kategori (Admin) - DKV Gallery'])

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-2">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard Admin
        </a>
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
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Karya</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $cat)
                                <tr>
                                    <td>
                                        <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="nama_category" value="{{ $cat->nama_category }}" class="form-control form-control-sm rounded-3" required>
                                            <button type="submit" class="btn btn-sm btn-purple-outline">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="text-muted small">{{ $cat->slug }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $cat->works_count }} Karya</span></td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
