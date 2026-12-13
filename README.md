# DKV Gallery - Ruang Apresiasi Karya Kreatif Siswa

Proyek web berbasis **Laravel** untuk platform portofolio dan apresiasi karya desain digital siswa Desain Komunikasi Visual (DKV).

Dibuat berdasarkan spesifikasi dokumen:
- **Nama Pengembang**: Mohammad RAFFA AL NAZRIL (12511085 / Cia 2 / PPLG XI-2)
- **Institusi**: SMK Wikrama Bogor

---

##  Fitur Utama

1. **Autentikasi Pengguna**:
   - Register akun siswa/admin dengan validasi (Nama Lengkap, Email unik, Username 4-8 karakter unik, Password 8-15 karakter, Peran).
   - Login dengan fleksibilitas menggunakan **Email** maupun **Username**.
2. **Beranda / Dashboard**:
   - Statistik real-time: **Total Karya**, **Apresiasi Suka**, dan **Total Kunjungan**.
   - Filter cepat kategori populer: **Poster**, **Logo Design**, **Ilustrasi**, **Fotografi**, **Branding**, **UI/UX Design**.
   - Galeri karya pilihan dari rekan DKV dengan urutan terbaru.
3. **Daftar Karya (Koleksi & Pencarian)**:
   - Pencarian karya berdasarkan kata kunci / judul.
   - Filter berdasarkan kategori rumpun keahlian DKV.
   - Paginasi rapi.
4. **Detail Karya**:
   - Tampilan visual karya resolusi penuh.
   - Informasi kreator dan tanggal rilis.
   - Tombol interaktif **Suka Karya Ini (AJAX Like toggle)**, **Unduh Resolusi Tinggi**, dan **Bagikan**.
   - Daftar tags karya.
5. **Unggah & Kelola Karya**:
   - Form upload dengan area visual drag & drop.
   - Live Preview interaktif (judul, kategori, dan gambar langsung tampil saat dipilih).
   - Opsi simpan sebagai **Draf** atau langsung **Publikasikan**.
   - Manajemen "Karya Saya" (Edit & Hapus karya milik sendiri).
6. **Profil & Pengaturan Akun**:
   - Tampilan profil publik portofolio desainer.
   - Edit profil: Foto profil (maks. 2MB), nama, username, bio (maks. 160 karakter), institusi/sekolah, media sosial (Instagram, GitHub, LinkedIn).
   - Pengaturan keamanan akun: Ganti password dengan verifikasi password saat ini.

