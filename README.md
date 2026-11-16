# Naturally55

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-ff2d20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479a1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952b3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

Katalog produk untuk UMKM dengan halaman toko untuk pelanggan dan panel admin untuk mengelola produk. Pelanggan menelusuri produk, membaca ulasan, lalu memesan lewat WhatsApp atau Tokopedia. Tidak ada keranjang atau pembayaran di dalam aplikasi.

## Daftar isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Cara menjalankan](#cara-menjalankan)
  - [Dukungan platform](#dukungan-platform)
- [Konfigurasi](#konfigurasi)
- [Pengujian](#pengujian)
- [Struktur proyek](#struktur-proyek)
- [Daftar URL](#daftar-url)
- [Keamanan](#keamanan)
- [Kontribusi](#kontribusi)
- [Kontributor](#kontributor)
- [Lisensi](#lisensi)

## Fitur

**Toko (publik)**

- Beranda dengan banner, kategori, dan produk terbaru.
- Katalog produk dengan pencarian, filter kategori, ketersediaan, dan rentang harga, serta pengurutan.
- Detail produk: rating, ulasan, status stok, tombol WhatsApp yang otomatis memuat nama produk, dan tautan beli di Tokopedia.
- Ulasan pelanggan per produk dan keseluruhan, dengan ringkasan rating.
- Halaman kontak dengan formulir masukan, informasi toko, dan peta Google Maps.
- Tata letak menyesuaikan tinggi layar, sehingga halaman muat satu layar tanpa scroll di dalam kartu.
- SEO dasar: judul dan deskripsi per halaman, canonical, Open Graph, data terstruktur, `robots.txt`, dan `sitemap.xml`.

**Admin**

- Dashboard berisi kartu ringkasan, grafik, aktivitas terbaru, dan peringatan (stok habis, produk tanpa link).
- CRUD produk dan kategori, termasuk unggah foto dengan validasi tipe, ukuran, dan dimensi.
- Daftar feedback masuk.
- Pengaturan toko: nama, tagline, logo (otomatis menjadi favicon), WhatsApp, email, alamat, jam operasional, peta, tautan Instagram, Tokopedia, Shopee, dan teks footer.
- Akses dibatasi peran Admin dan Super Admin.

## Teknologi

| Bagian | Yang dipakai |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Laravel UI (autentikasi), Spatie Laravel Permission (peran) |
| Database | MySQL 8.4 lewat Docker Compose |
| Frontend | Blade, Bootstrap 5.3 (lokal), Bootstrap Icons, JavaScript tanpa bundler |
| Gambar | PHP GD untuk favicon dari logo, ilustrasi SVG untuk data contoh |

## Cara menjalankan

### Dukungan platform

| Sistem operasi | Status |
|---|---|
| Windows 10 dan 11 | Dikembangkan dan diuji langsung |
| macOS 12 atau lebih baru (Intel dan Apple Silicon) | Didukung, belum diuji langsung |
| Linux (Ubuntu, Debian, Fedora, Arch, dan sejenisnya) | Didukung, belum diuji langsung |

Proyek ini tidak memakai skrip khusus satu sistem operasi. Untuk macOS dan Linux, kompatibilitas sudah diperiksa secara statis: nama berkas dan view cocok persis dengan huruf besar/kecil (Linux membedakannya), autoload PSR-4 ketat lolos, akhir baris seragam LF lewat `.gitattributes`, dan image Docker MySQL 8.4 tersedia untuk arsitektur x86-64 maupun ARM64. Bila menemukan masalah di macOS atau Linux, mohon buka issue.

### Prasyarat

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`, `xml`, dan `curl`
- Composer 2
- Docker dengan Docker Compose v2 (untuk database MySQL)

Contoh pemasangan:

| Sistem operasi | Perintah |
|---|---|
| Windows | Pasang PHP dari [windows.php.net](https://windows.php.net/download/), Composer dari [getcomposer.org](https://getcomposer.org/download/), dan Docker Desktop. Aktifkan ekstensi `gd`, `pdo_mysql`, `mbstring`, `fileinfo`, `openssl` di `php.ini` |
| macOS (Homebrew) | `brew install php composer` dan pasang [Docker Desktop](https://www.docker.com/products/docker-desktop/) atau OrbStack |
| Ubuntu/Debian | `sudo apt install php-cli php-mysql php-gd php-mbstring php-xml php-curl unzip composer`, lalu pasang [Docker Engine](https://docs.docker.com/engine/install/) dan plugin Compose |
| Fedora | `sudo dnf install php-cli php-mysqlnd php-gd php-mbstring php-xml composer`, lalu pasang Docker Engine |

Alternatif di Windows: [Laragon](https://laragon.org/) sudah menyertakan PHP dan Composer.

### Langkah

Perintah yang sama berlaku di Windows (PowerShell atau CMD), macOS, dan Linux:

```bash
git clone https://github.com/hadymaggot/naturally55.git
cd naturally55
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
docker compose up -d --wait
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Perintah `php -r "copy(...)"` menggantikan `cp` atau `Copy-Item` supaya sama di semua sistem operasi.

Buka http://127.0.0.1:8000 untuk toko dan http://127.0.0.1:8000/login untuk masuk ke admin.

Catatan per sistem operasi:

- **Windows:** `php artisan storage:link` membuat symlink dan membutuhkan PowerShell/CMD yang dijalankan sebagai Administrator, atau Developer Mode diaktifkan (Settings, Privacy & security, For developers).
- **Linux:** pastikan `storage` dan `bootstrap/cache` bisa ditulis oleh pengguna yang menjalankan aplikasi: `chmod -R ug+rwX storage bootstrap/cache`. Agar bisa memakai Docker tanpa `sudo`, tambahkan pengguna ke grup docker: `sudo usermod -aG docker $USER`, lalu login ulang.
- **macOS dengan Apple Silicon:** tidak perlu pengaturan tambahan, image MySQL 8.4 punya versi ARM64.

`php artisan migrate --seed` membuat tabel, 3 akun contoh, 5 kategori, 25 produk dengan gambar ilustrasi, ulasan, feedback, dan pengaturan toko. Seeder aman dijalankan berulang dan melewati data contoh di production.

Akun contoh (hanya dibuat di luar production, kata sandi `password`):

| Peran | Email |
|---|---|
| Super Admin | superadmin@gmail.com |
| Admin | admin@gmail.com |
| User | user@gmail.com |

Hanya Admin dan Super Admin yang bisa membuka panel `/admin`.

### Perintah yang sering dipakai

| Keperluan | Perintah |
|---|---|
| Mengulang database dari nol | `php artisan migrate:fresh --seed` |
| Mengisi ulang data contoh saja | `php artisan db:seed` |
| Menghentikan database | `docker compose stop` |
| Menghapus database beserta datanya | `docker compose down -v` |
| Membersihkan cache tampilan dan konfigurasi | `php artisan view:clear && php artisan config:clear` |

### Jika bermasalah

- **`SQLSTATE[HY000] [2002]`**: database belum siap. Jalankan `docker compose up -d --wait`, lalu cek `docker compose ps`.
- **Port `3307` sudah dipakai**: ubah port di `docker-compose.yml` dan `DB_PORT` di `.env`.
- **Gambar produk tidak tampil**: jalankan `php artisan storage:link`. Di Windows, jalankan sebagai Administrator atau aktifkan Developer Mode.
- **`permission denied` pada `storage` (Linux dan macOS)**: jalankan `chmod -R ug+rwX storage bootstrap/cache`.
- **`docker: permission denied` (Linux)**: tambahkan pengguna ke grup `docker` atau jalankan dengan `sudo`.
- **Upload gambar gagal**: pastikan ekstensi PHP `gd` aktif, dan ukuran gambar 300x300 sampai 4000x4000 piksel, maksimal 2 MB.
- **Tampilan tidak berubah setelah edit**: jalankan `php artisan view:clear`, lalu muat ulang paksa browser.

## Konfigurasi

Konfigurasi ada di berkas `.env` (salin dari `.env.example`). Yang paling relevan:

| Variabel | Bawaan | Keterangan |
|---|---|---|
| `APP_URL` | `http://localhost` | Dipakai untuk canonical, sitemap, dan Open Graph. Isi dengan URL publik di produksi. |
| `APP_LOCALE` | `id` | Bahasa antarmuka, tanggal, dan pagination. |
| `DB_HOST`, `DB_PORT` | `127.0.0.1`, `3307` | Cocok dengan `docker-compose.yml`. |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | `shelly`, `shelly`, `secret` | Hanya untuk pengembangan lokal. Ganti di produksi. |
| `SESSION_DRIVER` | `database` | Sesi disimpan di tabel `sessions`. |

Identitas toko (nama, logo, kontak, peta, tautan, teks footer) tidak diatur lewat `.env`, tetapi dari admin pada menu **Pengaturan Toko**.

## Pengujian

```bash
php artisan test
```

Saat ini repositori baru memuat tes contoh bawaan Laravel. Cakupan tes otomatis untuk fitur toko dan admin belum ditulis, jadi kontribusi tes sangat diterima.

Gaya kode mengikuti preset Laravel Pint. Periksa dengan `./vendor/bin/pint --test`, dan rapikan otomatis dengan:

```bash
./vendor/bin/pint
```

## Struktur proyek

```
app/
  Http/
    Controllers/
      Admin/        Dashboard, Product, Category, Feedback, Setting
      Shop/         Home, Product, Review, Feedback, Contact, Seo
      Auth/         Login (Laravel UI)
    Middleware/     SecurityHeaders (CSP dan header keamanan)
    Requests/
      Admin/        ProductRequest, CategoryRequest, SettingRequest
      Shop/         FeedbackRequest, ReviewRequest
  Models/           Category, Product, Review, Feedback, Setting, User
  Support/          Branding (logo dan favicon)
routes/
  web.php           Autentikasi
  shop.php          Halaman publik, robots.txt, sitemap.xml
  admin.php         Panel admin (prefix /admin, middleware auth dan role)
resources/views/
  layouts/          admin, shop, auth
  components/       alerts, pagination, product-image, product-status
  admin/            dashboard, products, categories, feedback, settings
  shop/             home, products, reviews, feedback, contact
  auth/             login
database/
  factories/        Category, Product, Review, Feedback, User
  seeders/          satu seeder per model; data contoh dilewati di production
lang/id/            Terjemahan bahasa Indonesia
public/assets/
  css/              base.css (bersama), admin.css, shop.css
  js/               base.js, fit.js, admin.js
  img/              logo, favicon, placeholder produk
  vendor/bootstrap/ Bootstrap 5 (css dan js)
```

## Daftar URL

| Area | URL |
|---|---|
| Beranda | `/` |
| Produk | `/produk`, `/produk/{id}` |
| Ulasan dan kontak (termasuk formulir masukan) | `/ulasan`, `/produk/{id}/ulasan`, `/kontak` |
| SEO | `/robots.txt`, `/sitemap.xml` |
| Admin | `/admin`, `/admin/produk`, `/admin/kategori`, `/admin/feedback`, `/admin/pengaturan` |

Jumlah item per halaman pada daftar menyesuaikan tinggi layar (`public/assets/js/fit.js`) lewat parameter `per_page`.

## Keamanan

- Akses `/admin` dibatasi middleware `auth` dan `role`. Pendaftaran dan reset kata sandi dinonaktifkan.
- Semua form memakai CSRF. Kirim ulasan dan pesan dibatasi 5 permintaan per menit, dan login terkunci setelah 5 percobaan gagal.
- Header keamanan (CSP, HSTS, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`) dipasang oleh middleware `SecurityHeaders`.
- Unggahan gambar hanya menerima JPG, PNG, dan WEBP dengan batas ukuran dan dimensi. SVG tidak diterima.
- Hasil pemeriksaan keamanan dan SEO ada di [laporan-keamanan.md](laporan-keamanan.md).
- Workflow `.github/workflows/security.yml` menjalankan `composer audit`, Trivy (CVE), semgrep (analisis statis), dan gitleaks (rahasia) pada pull request, mingguan, dan secara manual. Pemindaian ini mendukung PHP, berbeda dengan CodeQL.

Sebelum men-deploy ke produksi:

- Atur `APP_ENV=production`, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`, serta layani lewat HTTPS.
- Jangan memakai akun contoh dari seeder. Buat akun admin sendiri dengan kata sandi kuat.
- Ganti kredensial database bawaan.
- Jalankan `composer audit` dan perbarui dependency secara berkala.

Temukan kerentanan? Laporkan secara privat lewat [GitHub Security Advisories](https://github.com/hadymaggot/naturally55/security/advisories/new), bukan issue publik.

## Kontribusi

Kontribusi sangat diterima.

1. Fork repositori, lalu buat cabang dari `main` (`feat/nama-fitur`, `fix/nama-bug`, atau `docs/topik`).
2. Jalankan aplikasi secara lokal dengan langkah di atas, lalu buat perubahan yang kecil dan fokus.
3. Pastikan `./vendor/bin/pint --test` dan `php artisan test` lulus.
4. Buka pull request ke `main`, jelaskan apa yang berubah dan mengapa. Sertakan screenshot untuk perubahan tampilan.

Pesan commit mengikuti [Conventional Commits](https://www.conventionalcommits.org/): `tipe(lingkup): deskripsi`. Tipe dan lingkup memakai bahasa Inggris, deskripsi memakai bahasa Indonesia, huruf kecil, tanpa titik di akhir.

```
feat(shop): tambah filter rentang harga pada daftar produk
fix(auth): perbaiki redirect setelah logout
docs: lengkapi cara menjalankan di README
```

Untuk perubahan besar, buka issue terlebih dahulu agar bisa didiskusikan.

## Kontributor

<table>
  <tr>
    <td align="center">
      <img src="docs/contributors/shelly-purnomo.png" width="80" height="80" alt="Shelly Purnomo"><br>
      <sub><b>Shelly Purnomo</b></sub>
    </td>
    <td align="center">
      <a href="https://github.com/rehansixseven67">
        <img src="https://github.com/rehansixseven67.png?size=160" width="80" height="80" alt="rehan hengker"><br>
        <sub><b>rehan hengker</b></sub>
      </a>
    </td>
  </tr>
</table>

## Lisensi

Dirilis di bawah lisensi MIT.
