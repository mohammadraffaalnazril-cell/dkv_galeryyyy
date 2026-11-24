@extends('layouts.app', ['title' => 'Edit Karya - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="mb-4">
        <a href="{{ route('works.my') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center mb-2">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Karya Saya
        </a>
        <h2 class="fw-bold text-dark mb-1">Edit Karya</h2>
        <p class="text-secondary small">Perbarui detail karya atau ganti file gambar karya Anda.</p>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger py-2 small rounded-3 mb-4">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('works.update', $work->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <!-- Left Form Section -->
            <div class="col-12 col-lg-8">
                <!-- Upload Box -->
                <div class="p-4 border-2 border-dashed rounded-4 text-center mb-4 bg-white position-relative" 
                     style="border: 2px dashed #818cf8; cursor: pointer;">
                    <input type="file" name="file_karya" id="file-input" accept="image/png, image/jpeg, image/jpg" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor: pointer;">
                    <div>
                        <div class="rounded-circle d-inline-flex p-3 mb-2" style="background: #e0e7ff; color: #4f46e5;">
                            <i class="bi bi-cloud-arrow-up fs-3"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Klik atau seret untuk mengganti gambar karya (opsional)</h6>
                        <p class="text-secondary small mb-0">Biarkan kosong jika tidak ingin mengubah gambar</p>
                    </div>
                    <div id="file-preview-name" class="mt-2 fw-semibold text-primary d-none"></div>
                </div>

                <!-- Judul Karya -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Judul Karya</label>
                    <input type="text" name="judul" value="{{ old('judul', $work->judul) }}" minlength="4" maxlength="150" required class="form-control form-control-lg fs-6 rounded-3">
                </div>

                <!-- Deskripsi Karya -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Deskripsi Karya</label>
                    <textarea name="deskripsi" rows="5" minlength="15" required class="form-control rounded-3">{{ old('deskripsi', $work->deskripsi) }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <!-- Kategori -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Kategori</label>
                        <select name="category_id" required class="form-select rounded-3 py-2">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $work->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama_category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tags -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Tag (Pisahkan dengan koma)</label>
                        <input type="text" name="tags" value="{{ old('tags', $work->tags->pluck('nama_tag')->implode(', ')) }}" class="form-control rounded-3 py-2">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" name="draft" value="1" class="btn btn-light border px-4 py-2 fw-semibold">
                        Simpan sebagai Draf
                    </button>
                    <button type="submit" class="btn btn-purple px-4 py-2">
                        Perbarui Karya
                    </button>
                </div>
            </div>

            <!-- Current Thumbnail Preview -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
                    <h6 class="fw-bold text-dark mb-3">Gambar Saat Ini</h6>
                    <div class="work-card-img-wrapper rounded-3 mb-3">
                        @if ($work->thumbnail && !str_starts_with($work->thumbnail, 'sample_'))
                            <img src="{{ asset('storage/' . $work->thumbnail) }}" alt="{{ $work->judul }}" class="work-card-img">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-white p-3 text-center">
                                <span class="small">{{ $work->judul }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="badge {{ $work->status === 'published' ? 'bg-success' : 'bg-secondary' }} p-2">
                        Status: {{ ucfirst($work->status) }}
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
