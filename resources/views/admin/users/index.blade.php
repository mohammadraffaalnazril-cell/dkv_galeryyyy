@extends('layouts.app', ['title' => 'Kelola Pengguna (Admin) - DKV Gallery'])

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
        <h2 class="fw-bold text-dark mb-0">Kelola Pengguna</h2>
        <a href="{{ route('admin.users.export', request()->only(['search', 'role'])) }}" class="btn btn-success btn-sm px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
    </div>

    <!-- Filter Form -->
    <form action="{{ route('admin.users.index') }}" method="GET" class="card border-0 rounded-4 shadow-sm bg-white p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3" placeholder="Cari nama, username, atau email...">
            </div>
            <div class="col-8 col-md-4">
                <select name="role" class="form-select rounded-3">
                    <option value="">Semua Role</option>
                    <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-4 col-md-2 d-grid">
                <button type="submit" class="btn btn-purple">Filter</button>
            </div>
        </div>
    </form>

    <!-- Users Table -->
    <div class="dkv-table-card">
        <div class="dkv-table-title">{{ request('role') === 'siswa' ? 'Data Siswa' : 'Daftar Pengguna' }} <span>({{ $users->count() }})</span></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" data-datatable data-empty-text="Tidak ada pengguna ditemukan.">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Karya</th>
                        <th>Role</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td data-search="{{ $u->nama_lengkap }} {{ $u->username }}" data-order="{{ $u->nama_lengkap }}">
                                <div class="dkv-row-media">
                                    <img src="{{ $u->foto_profil ? media_url($u->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($u->nama_lengkap) . '&background=eef2ff&color=4f46e5' }}" alt="" class="dkv-avatar-sm" loading="lazy" decoding="async">
                                    <div class="overflow-hidden">
                                        <a href="{{ route('profile.public', $u->username) }}" class="dkv-cell-title text-truncate">
                                            {{ $u->nama_lengkap }}
                                        </a>
                                        <div class="dkv-cell-sub">{{ '@' . $u->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary small text-nowrap">{{ $u->email }}</td>
                            <td data-order="{{ $u->works_count }}" class="text-nowrap">
                                <span class="dkv-chip dkv-chip-indigo">{{ $u->works_count }} Karya</span>
                            </td>
                            <td data-order="{{ $u->role }}" data-search="{{ $u->role }}" class="text-nowrap">
                                @if ($u->id === Auth::id())
                                    <span class="dkv-chip dkv-chip-green">Admin (Anda)</span>
                                @else
                                    <form action="{{ route('admin.users.update-role', $u->id) }}" method="POST" class="d-inline-flex gap-2 align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-select form-select-sm rounded-3" style="width: auto; border-color: #e2e8f0; background-color: #f8fafc;">
                                            <option value="siswa" {{ $u->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                        <button type="submit" class="dkv-icon-btn dkv-icon-btn-edit" title="Simpan perubahan role">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($u->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->nama_lengkap }} beserta seluruh karyanya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dkv-icon-btn dkv-icon-btn-delete" title="Hapus Pengguna">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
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
