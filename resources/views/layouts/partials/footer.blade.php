<footer class="footer-dkv">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('images/dkv-logo.png') }}" alt="" class="logo-image">
                    <span class="text-white fw-bold fs-5">DKV <span style="color: #818cf8;">Gallery</span></span>
                </div>
                <p style="color: #cbd5e1; max-width: 420px; font-size: 0.9rem; line-height: 1.6;">
                    Platform apresiasi digital eksklusif untuk memamerkan dan melestarikan hasil karya orisinal siswa Desain Komunikasi Visual (DKV).
                </p>
            </div>
            <div class="col-6 col-lg-3 offset-lg-1">
                <h5 class="footer-title">Navigasi</h5>
                <a href="{{ route('home') }}" class="footer-link">Dashboard</a>
                <a href="{{ route('works.index') }}" class="footer-link">Daftar Karya</a>
                <a href="{{ route('categories.index') }}" class="footer-link">Kategori</a>
                <a href="{{ route('terms') }}" class="footer-link">Syarat & Ketentuan</a>
            </div>
            <div class="col-6 col-lg-3">
                <h5 class="footer-title">Kontak & Media</h5>
                <a href="{{ route('contact') }}" class="footer-link"><i class="bi bi-envelope me-1"></i> Hubungi Kami</a>
                <a href="https://instagram.com" target="_blank" rel="noopener" class="footer-link"><i class="bi bi-instagram me-1"></i> Instagram</a>
                <a href="https://youtube.com" target="_blank" rel="noopener" class="footer-link"><i class="bi bi-youtube me-1"></i> YouTube</a>
                <a href="https://www.vokasi.kemdikbud.go.id/" target="_blank" rel="noopener" class="footer-link"><i class="bi bi-building me-1"></i> Direktorat SMK</a>
            </div>
        </div>
        <div class="pt-4 border-top border-secondary border-opacity-25 text-center text-secondary small">
            © 2026 DKV Gallery. Hak Cipta Dilindungi. Ruang Apresiasi Karya Kreatif Siswa.
        </div>
    </div>
</footer>
