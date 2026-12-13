@extends('layouts.app', ['title' => 'Kategori - DKV Gallery'])

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="dkv-surface p-4 mb-4">
        <h1 class="fw-bold text-dark mb-1" style="font-size: 2.1rem; color: #1e1b4b;">Kategori</h1>
        <p class="text-secondary small mb-0">Eksplorasi mahakarya DKV berdasarkan rumpun kreativitas spesifik.</p>
    </div>

    <!-- 6 Large Category Cards -->
    <div class="row g-4 mb-5">
        @php
            $catIcons = [
                'poster' => ['icon' => 'bi-file-earmark-richtext', 'gradient' => 'linear-gradient(135deg, #1e1b4b 0%, #312e81 100%)'],
                'logo-design' => ['icon' => 'bi-vector-pen', 'gradient' => 'linear-gradient(135deg, #4338ca 0%, #3730a3 100%)'],
                'ilustrasi' => ['icon' => 'bi-brush', 'gradient' => 'linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)'],
                'fotografi' => ['icon' => 'bi-camera', 'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1e293b 100%)'],
                'branding' => ['icon' => 'bi-box-seam', 'gradient' => 'linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%)'],
                'ui-ux-design' => ['icon' => 'bi-phone', 'gradient' => 'linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%)'],
            ];
        @endphp

        @foreach ($categories as $cat)
            @php
                $style = $catIcons[$cat->slug] ?? ['icon' => 'bi-collection', 'gradient' => 'linear-gradient(135deg, #312e81 0%, #4338ca 100%)'];
            @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('categories.show', $cat->slug) }}" class="text-decoration-none">
                    <div class="card border-0 rounded-4 overflow-hidden shadow-sm p-4 text-white d-flex flex-column justify-content-between" 
                         style="background: {{ $style['gradient'] }}; min-height: 190px; transition: transform 0.2s;"
                         onmouseover="this.style.transform='translateY(-4px)'" 
                         onmouseout="this.style.transform='translateY(0)'">
                        <div>
                            <div class="d-inline-flex p-3 rounded-3 bg-white bg-opacity-10 mb-3">
                                <i class="bi {{ $style['icon'] }} fs-3 text-white"></i>
                            </div>
                            <h4 class="fw-bold mb-1">{{ $cat->nama_category }}</h4>
                        </div>
                        <div>
                            <span class="badge bg-white bg-opacity-20 px-3 py-2 rounded-pill fw-semibold small">
                                {{ $cat->works_count }} Karya
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Kategori Populer Minggu Ini -->
    <div class="mb-5">
        <div class="dkv-surface px-4 py-3 mb-3">
            <h4 class="fw-bold text-dark mb-0">Karya Populer Minggu Ini</h4>
        </div>
        <div class="row g-3">
            @forelse ($popularWorks as $pw)
                <div class="col-12 col-md-4">
                    <a href="{{ route('works.show', $pw->id) }}" class="text-decoration-none">
                        <div class="card border-0 rounded-4 p-3 shadow-xs bg-white d-flex flex-row align-items-center gap-3">
                            @if ($pw->thumbnail && !str_starts_with($pw->thumbnail, 'sample_'))
                                <img src="{{ media_thumb_url($pw->thumbnail, 200) }}" alt="{{ $pw->judul }}" class="rounded-3" style="width: 70px; height: 70px; object-fit: cover; flex-shrink: 0;" loading="lazy" decoding="async">
                            @else
                                <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center text-white"
                                     style="width: 70px; height: 70px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); flex-shrink: 0;">
                                    <i class="bi bi-star-fill fs-4"></i>
                                </div>
                            @endif
                            <div class="overflow-hidden">
                                <h6 class="fw-bold text-dark text-truncate mb-1">{{ $pw->judul }}</h6>
                                <span class="category-tag-badge">{{ $pw->category->nama_category ?? 'DKV' }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-3 bg-white rounded-3 border text-secondary small">
                        Karya populer akan ditampilkan seiring bertambahnya kunjungan mingguan.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
