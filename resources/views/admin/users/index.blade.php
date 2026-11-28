@extends('layouts.app', ['title' => 'Kelola Pengguna (Admin) - DKV Gallery'])

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-2">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard Admin
        </a>
        <h2 class="fw-bold text-dark mb-0">Kelola Pengguna</h2>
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
    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Karya</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <a href="{{ route('profile.public', $u->username) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $u->nama_lengkap }}
                                </a>
                                <div class="text-muted small">{{ '@' . $u->username }}</div>
                            </td>
                            <td class="small text-secondary">{{ $u->email }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $u->works_count }} Karya</span></td>
                            <td>
                                @if ($u->id === Auth::id())
                                    <span class="badge bg-primary">Admin (Anda)</span>
                                @else
                                    <form action="{{ route('admin.users.update-role', $u->id) }}" method="POST" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-select form-select-sm rounded-3" style="width: auto;">
                                            <option value="siswa" {{ $u->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-purple-outline">Ubah</button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($u->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->nama_lengkap }} beserta seluruh karyanya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Pengguna">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
