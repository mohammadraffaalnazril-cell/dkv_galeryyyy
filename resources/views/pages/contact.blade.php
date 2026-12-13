@extends('layouts.app', ['title' => 'Hubungi Kami - DKV Gallery'])

@section('content')
<div class="container py-4" style="max-width: 820px;">
    <div class="dkv-surface p-4 p-md-5">
        <h1 class="fw-bold text-dark mb-2" style="color: #1e1b4b;">Hubungi Kami</h1>
        <p class="text-secondary mb-4">Ada pertanyaan, laporan, atau masukan seputar DKV Gallery? Silakan hubungi kami melalui kanal berikut:</p>

        <div class="border-top pt-4">
            <p class="mb-2"><i class="bi bi-envelope me-2 text-primary"></i> <strong>Email:</strong> admin@dkvgallery.com</p>
            <p class="mb-2"><i class="bi bi-instagram me-2 text-danger"></i> <strong>Instagram:</strong> <a href="https://instagram.com" target="_blank" rel="noopener">@dkvgallery</a></p>
            <p class="mb-0"><i class="bi bi-youtube me-2 text-danger"></i> <strong>YouTube:</strong> <a href="https://youtube.com" target="_blank" rel="noopener">DKV Gallery</a></p>
        </div>
    </div>
</div>
@endsection
