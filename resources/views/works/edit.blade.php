@extends('layouts.app', ['title' => 'Edit Karya - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="mb-3">
        <a href="{{ route('works.my') }}" class="dkv-back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Karya Saya
        </a>
    </div>
    <div class="dkv-surface p-4 mb-4">
        <h2 class="fw-bold text-dark mb-1">Edit Karya</h2>
        <p class="text-secondary small mb-0">Perbarui detail karya atau ganti file gambar karya Anda.</p>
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
                <div class="dkv-surface p-4 p-md-5">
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

                <!-- Gambar Tambahan -->
                @if ($work->images->count() > 0)
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Gambar Tambahan Saat Ini</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($work->images as $image)
                                <label class="text-center small text-secondary">
                                    <img src="{{ media_thumb_url($image->image_path, 300) }}" alt="Gambar tambahan" class="rounded-3 border d-block mb-1" style="width: 110px; height: 80px; object-fit: cover;">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="form-check-input me-1"> Hapus
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-dark">Tambah Gambar Tambahan (opsional)</label>
                    <input type="file" name="images[]" accept="image/png, image/jpeg, image/jpg" multiple class="form-control rounded-3">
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
            </div>

            <!-- Current Thumbnail Preview -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
                    <h6 class="fw-bold text-dark mb-3">Gambar Saat Ini</h6>
                    <div class="work-card-img-wrapper rounded-3 mb-3">
                        @if ($work->thumbnail && !str_starts_with($work->thumbnail, 'sample_'))
                            <img src="{{ media_url($work->thumbnail) }}" alt="{{ $work->judul }}" id="preview-image" class="work-card-img">
                        @else
                            <div id="preview-placeholder" class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-white p-3 text-center">
                                <span class="small">{{ $work->judul }}</span>
                            </div>
                            <img src="" alt="{{ $work->judul }}" id="preview-image" class="work-card-img d-none">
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

@push('scripts')
<script>
    const fileInput = document.getElementById('file-input');
    const previewImage = document.getElementById('preview-image');
    const previewPlaceholder = document.getElementById('preview-placeholder');
    const filePreviewName = document.getElementById('file-preview-name');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            filePreviewName.classList.remove('d-none');
            filePreviewName.innerText = 'File dipilih: ' + file.name;
            const reader = new FileReader();
            reader.onload = function(evt) {
                previewImage.src = evt.target.result;
                previewImage.classList.remove('d-none');
                if (previewPlaceholder) {
                    previewPlaceholder.classList.add('d-none');
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection
