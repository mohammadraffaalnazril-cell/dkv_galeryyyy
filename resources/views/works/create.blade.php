@extends('layouts.app', ['title' => 'Unggah Karya Baru - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="dkv-surface p-4 mb-4">
        <h2 class="fw-bold text-dark mb-1">Unggah Karya Baru</h2>
        <p class="text-secondary small mb-0">Pamerkan karya terbaikmu dan dapatkan apresiasi dari sesama komunitas.</p>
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

    <form action="{{ route('works.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Left Form Section -->
            <div class="col-12 col-lg-8">
                <div class="dkv-surface p-4 p-md-5">
                <!-- Drag and Drop Upload Box -->
                <div class="p-5 border-2 border-dashed rounded-4 text-center mb-4 bg-white position-relative" 
                     id="drop-zone" style="border: 2px dashed #818cf8; cursor: pointer; transition: background-color 0.2s;">
                    <input type="file" name="file_karya" id="file-input" accept="image/png, image/jpeg, image/jpg" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor: pointer;" required>
                    <div id="drop-zone-prompt">
                        <div class="rounded-circle d-inline-flex p-3 mb-3" style="background: #e0e7ff; color: #4f46e5;">
                            <i class="bi bi-cloud-arrow-up fs-2"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Seret file ke sini atau klik untuk memilih</h6>
                        <p class="text-secondary small mb-0">Mendukung format : JPG, JPEG, PNG — Maksimal 5MB</p>
                    </div>
                    <div id="file-preview-name" class="mt-2 fw-semibold text-primary d-none"></div>
                </div>

                <!-- Gambar Tambahan -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-dark">Gambar Tambahan (opsional, maksimal 6)</label>
                    <input type="file" name="images[]" id="extra-images" accept="image/png, image/jpeg, image/jpg" multiple class="form-control rounded-3">
                    <div class="form-text">Untuk menampilkan galeri proses atau variasi karya di halaman detail.</div>
                </div>

                <!-- Judul Karya -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Judul Karya</label>
                    <input type="text" name="judul" id="input-judul" value="{{ old('judul') }}" minlength="4" maxlength="150" required class="form-control form-control-lg fs-6 rounded-3" placeholder="Beri judul karya terbaik Anda...">
                </div>

                <!-- Deskripsi Karya -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Deskripsi Karya</label>
                    <textarea name="deskripsi" id="input-deskripsi" rows="5" minlength="15" required class="form-control rounded-3" placeholder="Ceritakan konsep, filosofi, inspirasi, dan proses kreatif di balik karya Anda...">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <!-- Kategori -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Kategori</label>
                        <select name="category_id" id="input-kategori" required class="form-select rounded-3 py-2">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" data-name="{{ $cat->nama_category }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama_category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tags -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Tag (Pisahkan dengan koma)</label>
                        <input type="text" name="tags" id="input-tags" value="{{ old('tags') }}" class="form-control rounded-3 py-2" placeholder="Nusantara, Cyberpunk, 3D">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" name="draft" value="1" class="btn btn-light border px-4 py-2 fw-semibold">
                        Simpan sebagai Draf
                    </button>
                    <button type="submit" class="btn btn-purple px-4 py-2">
                        Publikasikan Karya
                    </button>
                </div>
                </div>
            </div>

            <!-- Right Preview Section -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 rounded-4 p-4 shadow-sm bg-white sticky-top" style="top: 90px;">
                    <h6 class="fw-bold text-dark mb-3">Pratinjau Karya</h6>
                    <div class="work-card shadow-xs">
                        <div class="work-card-img-wrapper" id="preview-img-container">
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-light text-muted" id="preview-placeholder">
                                <i class="bi bi-image fs-1 mb-1"></i>
                                <span class="small">Pratinjau Gambar</span>
                            </div>
                            <img src="" alt="Preview" id="preview-image" class="work-card-img d-none">
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="category-tag-badge" id="preview-badge-category">Kategori</span>
                                <span class="text-muted small fw-medium">{{ Auth::user()->nama_lengkap }}</span>
                            </div>
                            <h6 class="fw-bold text-dark text-truncate mb-2" id="preview-title">
                                Judul Karya Anda
                            </h6>
                            <div class="d-flex justify-content-between align-items-center text-muted small pt-2 border-top border-light-subtle">
                                <span><i class="bi bi-heart me-1"></i> 0</span>
                                <span><i class="bi bi-eye me-1"></i> 0</span>
                            </div>
                        </div>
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
                previewPlaceholder.classList.add('d-none');
            }
            reader.readAsDataURL(file);
        }
    });

    const inputJudul = document.getElementById('input-judul');
    const previewTitle = document.getElementById('preview-title');
    inputJudul.addEventListener('input', function() {
        previewTitle.innerText = this.value.trim() ? this.value : 'Judul Karya Anda';
    });

    const inputKategori = document.getElementById('input-kategori');
    const previewBadge = document.getElementById('preview-badge-category');
    inputKategori.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        previewBadge.innerText = selected.value ? selected.getAttribute('data-name') : 'Kategori';
    });
</script>
@endpush
@endsection
