# Panduan websitemu.co (Laravel)

Website websitemu.co sekarang memakai **Laravel** dan punya **panel admin** untuk mengelola portofolio.
Upload, edit, sembunyikan, dan hapus portofolio langsung dari browser. Tidak perlu mengubah kode.

## Alamat penting

| Halaman | Alamat |
|---|---|
| Website | `https://websitemu.co/` |
| Login admin | `https://websitemu.co/admin/login` |
| Kelola portofolio | `https://websitemu.co/admin/portofolio` |
| Ganti email / password | `https://websitemu.co/admin/akun` |

> Ganti password awal segera setelah login pertama, lewat menu **Akun**.

## Cara menambah portofolio

1. Buka `/admin/login`, lalu masuk dengan email dan password admin.
2. Klik **+ Tambah portofolio**.
3. Isi **Judul**, **Kategori** (pilih dari daftar atau ketik kategori baru), **Paket**, dan **Deskripsi singkat**.
4. Unggah **gambar** (JPG/PNG/WebP, maks. 8 MB, idealnya rasio 16:9 seperti 1600×900).
   Gambar besar otomatis diperkecil dan dikonversi ke WebP supaya website tetap cepat.
5. Opsional: isi **Link website** kalau proyeknya sudah online. Tombol di kartunya akan berubah menjadi "Lihat website".
6. Klik **Simpan & tampilkan**. Portofolio langsung muncul di website.

Lainnya:
- **Urutan**: angka kecil tampil lebih dulu.
- **Sembunyikan / Tampilkan**: menyembunyikan portofolio tanpa menghapusnya.
- **Filter kategori** di website terbentuk otomatis dari kategori yang dipakai.

---

## Upload ke hosting (cPanel)

### Syarat hosting
- PHP **8.3 atau lebih baru**
- Ekstensi PHP: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd` (biasanya sudah aktif)
- Database: **SQLite** sudah disiapkan (file `database/database.sqlite`), jadi tidak perlu membuat database MySQL.

### Langkah
1. Di **File Manager** cPanel, upload `websitemu-laravel-siap-upload.zip` ke folder **di luar** `public_html`
   (contoh: `/home/namaakun/websitemu`), lalu **Extract**.
2. Arahkan domain ke folder `public`:
   - **Cara A (disarankan):** di cPanel → *Domains*, ubah **Document Root** domain menjadi `/home/namaakun/websitemu/public`.
   - **Cara B (jika Document Root tidak bisa diubah):** pindahkan **isi** folder `websitemu/public` ke `public_html`,
     lalu edit `public_html/index.php` dan ganti `__DIR__.'/../` menjadi `__DIR__.'/../websitemu/` (ada 3 tempat).
3. Pastikan folder ini bisa ditulisi (permission **775**):
   `storage/`, `bootstrap/cache/`, `database/`, dan `public/uploads/` (atau `public_html/uploads/` jika memakai Cara B).
4. Buka file `.env` lalu pastikan `APP_URL` sama dengan domain Anda (contoh `https://websitemu.co`).
5. Buka `https://websitemu.co/admin/login` dan coba login.

Kalau muncul error 500, biasanya penyebabnya permission folder (langkah 3) atau versi PHP. Ubah versi PHP lewat *Select PHP Version* / *MultiPHP Manager* di cPanel.

### Lupa password admin
Jika hosting menyediakan **Terminal** di cPanel:
```bash
cd ~/websitemu
php artisan tinker --execute "App\Models\User::first()->update(['password' => bcrypt('PasswordBaru123')]);"
```

---

## Untuk developer
```bash
composer install
cp .env.example .env && php artisan key:generate
# isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env
php artisan migrate --seed
php artisan serve
php artisan test   # menjalankan pengujian otomatis
```
Struktur utama:
- `resources/views/home.blade.php` — halaman website
- `resources/views/admin/*` — panel admin
- `app/Http/Controllers/Admin/PortfolioController.php` — kelola portofolio
- `app/Support/ImageUploader.php` — optimasi gambar upload
- Gambar upload tersimpan di `public/uploads/portfolio/`
