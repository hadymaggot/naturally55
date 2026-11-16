# Laporan Hasil Uji Keamanan (Otomatis)

> Dibuat: 2026-11-16 14:30 · Dihasilkan oleh Security Audit Kit

## 1. Metodologi

Testing dijalankan otomatis dan non-destruktif ke target yang berwenang diuji. Acuannya OWASP Top 10 2021, OWASP ASVS, dan OWASP Risk Rating Methodology (severity = Likelihood x Impact). Tooling-nya OWASP ZAP, Trivy, dan testssl.sh, ditambah rangkaian regression test buat access control, upload, dan password policy.

## 2. Ringkasan Temuan

| Severity | Jumlah |
|---|---|
| 🔴 Critical | 0 |
| 🟠 High | 0 |
| 🟡 Medium | 0 |
| 🟢 Low | 0 |
| ⚪ Info | 0 |
| ✅ Lulus (kontrol OK) | 30 |

Total CVE terdeteksi: **0**.

## 3. Rincian Temuan & Rekomendasi

_Tidak ada temuan gagal — semua kontrol yang diuji lolos._
## 5. Batasan & Pertanggungjawaban

Laporan ini hasil automation, bukan pengganti pentest manual. Temuan scanner (misalnya ZAP) bisa false positive dan wajib diverifikasi sebelum severity final dikunci. Celah logika bisnis cuma ketangkep kalau test-nya ditulis khusus. Cakupannya sebatas target & endpoint yang di-config pas dijalanin.

---

## 4. Pemeriksaan manual kode dan perilaku

Bagian ini melengkapi scanner otomatis. Semua uji dijalankan ke instance lokal (`http://127.0.0.1:8000`) dan basis data uji, lalu data dikembalikan ke kondisi seed.

| Area | Hasil | Bukti |
|---|---|---|
| Kontrol akses admin | Lulus | Grup rute `/admin` memakai `auth` dan `role:Admin\|Super Admin`. Tamu diarahkan ke login, role User mendapat 403 (uji `crudtest`, `settingtest`). |
| CSRF | Lulus | Semua form memakai `@csrf`. Rute POST publik berada di grup `web`. |
| Pembatasan laju | Lulus | Kirim ulasan dan kirim pesan dibatasi 5 per menit. Login terkunci pada percobaan ke-6 (uji langsung). |
| Injeksi SQL | Lulus | Seluruh kueri lewat Eloquent dengan binding. Satu `orderByRaw` memakai parameter terikat. Kolom urut dibatasi daftar putih. |
| XSS | Lulus | Konten pengguna dirender dengan `{{ }}` (di-escape). Satu-satunya `{!! !!}` adalah JSON-LD dengan flag `JSON_HEX_TAG` dan `JSON_HEX_AMP`. Tidak ada skrip atau gaya inline. |
| Embed peta | Lulus | Tautan peta hanya diterima bila cocok dengan daftar putih `google.com/maps/embed` dan `maps?`. Atribut `src` diambil dari HTML tempelan, sisanya dibuang. |
| Skema URL | Diperbaiki | `tokopedia_url` sebelumnya menerima `ftp://`. Sekarang `url:http,https`. Instagram, Tokopedia, dan Shopee di pengaturan toko juga hanya `http`/`https`. `javascript:` dan `data:` ditolak (diuji). |
| Mass assignment | Diperbaiki | `id_kategori` dihapus dari `$fillable` pada model Category. |
| Unggah gambar produk dan logo | Lulus | Hanya JPG/PNG/WEBP, maksimal 2 MB, 300x300 sampai 4000x4000 piksel (logo 64x64 sampai 4000x4000). SVG, berkas PHP, dan berkas bukan gambar ditolak (uji `crudtest`, `brandtest`). Nama berkas diacak oleh Laravel. |
| Redirect terbuka | Lulus | Modul `open-redirect`: tidak ada parameter pengalih ke host luar. |
| CORS | Lulus | Modul `cors`: tidak ada origin yang dipantulkan. |
| Berkas sensitif | Lulus | 20 pemeriksaan (`.env`, `.git/`, backup, dump, `phpinfo`, dll.) semuanya 404. |
| Rahasia di repositori | Lulus | gitleaks: 0 temuan. |
| SAST | Lulus | semgrep: 45 aturan, 132 berkas, 0 temuan. |
| Cookie sesi | Lulus | `HttpOnly` dan `SameSite=Lax` aktif. Cookie `XSRF-TOKEN` memang tidak `HttpOnly` (perilaku standar Laravel). |
| Registrasi dan reset kata sandi | Lulus | Dimatikan di `Auth::routes`. |

### Perbaikan yang diterapkan pada sesi ini

| Temuan awal | Perbaikan |
|---|---|
| Header keamanan belum ada (HSTS, CSP, X-Content-Type-Options, X-Frame-Options, Referrer-Policy) | Middleware `SecurityHeaders` pada grup `web`: CSP ketat (`script-src 'self'`, `object-src 'none'`, `frame-ancestors 'self'`, `frame-src` hanya Google Maps), `nosniff`, `SAMEORIGIN`, `strict-origin-when-cross-origin`, `Permissions-Policy`, dan HSTS. Peta, ikon, dan tata letak tetap tampil normal di bawah CSP. |
| `X-Powered-By: PHP/8.3.24` membocorkan versi | Header dihapus oleh middleware. |
| Source map Bootstrap dapat diakses publik | Berkas `.map` dan komentar `sourceMappingURL` dihapus. |
| Pesan kesalahan login berbahasa Inggris | Ditambahkan `lang/id/auth.php`. |
| 5 CVE pada dependency (`laravel/framework` 12.70.2, `symfony/http-foundation`, `http-kernel`, `routing` 7.4.22) dan 1 advisori `symfony/yaml` | `composer update` ke Laravel 12.72.0 dan Symfony 7.4.23. `composer audit` bersih dan Trivy melaporkan 0 CVE. Seluruh uji regresi lulus setelah pembaruan. |
| Gaya kode tidak seragam (`pint --test` gagal di 22 berkas) | Dirapikan dengan Laravel Pint tanpa mengubah perilaku. `pint --test` lulus. |

### Risiko tersisa dan tindak lanjut

| Prioritas | Hal | Tindakan |
|---|---|---|
| Sedang | `APP_DEBUG=true` dan `APP_ENV=local` pada `.env` lokal. | Untuk produksi: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, dan konfigurasi `TrustProxies` bila di belakang proxy. |
| Sedang | Akun seeder memakai kata sandi bawaan (`password`). | Seeder sudah menolak berjalan di produksi (`app()->isProduction()`). Pastikan akun admin produksi dibuat manual dengan kata sandi kuat. |
| Rendah | CSP memakai `https:` pada `img-src` dan mengizinkan `cdn.jsdelivr.net` untuk CSS dan font ikon. | Bila ingin lebih ketat, simpan Bootstrap Icons secara lokal lalu cabut izin CDN. |
| Rendah | Tidak ada kebijakan kekuatan kata sandi khusus selain bawaan Laravel UI. | Pertimbangkan `Password::min(10)->mixedCase()->numbers()` pada pembuatan akun admin. |

### Cakupan dan keterbatasan

- Modul kit yang dijalankan: `headers`, `clientleak`, `cors`, `open-redirect`, `deps` (Trivy, semgrep, gitleaks).
- Tidak dijalankan: `zap` (perlu mengunduh image ZAP), `tls` (instance lokal memakai HTTP), `authz` dan `upload` (konfigurasi peran belum dibuat; diganti uji manual di atas), `auth-policy`.
- Hasil scanner otomatis bukan pengganti pentest manual, dan celah logika bisnis hanya tertangkap bila ada uji khusus.

---

## 5. Pemeriksaan SEO

| Aspek | Kondisi sekarang |
|---|---|
| Judul dan deskripsi | Setiap halaman punya `<title>` dan `meta description` unik. Nama toko diambil dari Pengaturan Toko. |
| Heading | Satu `<h1>` per halaman (beranda, produk, detail produk, ulasan, kontak). Halaman produk memakai h1 tersembunyi untuk pembaca layar dan mesin pencari. |
| Canonical | Semua halaman toko punya `rel="canonical"`. Parameter `per_page`, `q`, dan filter tidak ikut. Halaman paginasi memakai `?page=N`. |
| Meta robots | Hasil pencarian dan filter `noindex,follow`. Admin dan login `noindex,nofollow`. |
| `robots.txt` | Dinamis (`/robots.txt`): menutup `/admin`, `/login`, `/logout`, `/*?q=`, dan mencantumkan lokasi sitemap. |
| Sitemap | `/sitemap.xml` memuat beranda, produk, ulasan, kontak, dan setiap detail produk dengan `lastmod`. |
| Open Graph dan Twitter | `og:type` (`product` untuk detail produk), `og:locale=id_ID`, `og:image` absolut, `twitter:card=summary_large_image`, `theme-color`. |
| Data terstruktur | Beranda: `Organization` (dengan `sameAs` Instagram, Tokopedia, Shopee) dan `WebSite` dengan `SearchAction`. Detail produk: `Product` dengan `sku`, `brand`, `Offer`, dan `AggregateRating` bila ada ulasan. |
| Aksesibilitas dan gambar | `lang="id"`, atribut `alt` pada gambar produk, tautan lewati ke konten. |

### Catatan SEO yang belum dikerjakan

- URL detail produk masih memakai ID (`/produk/12`), bukan slug nama produk. Mengubahnya butuh migrasi kolom `slug` dan pengalihan 301 dari URL lama.
- `og:image` untuk halaman non-produk memakai logo. Gambar bersama berukuran 1200x630 akan tampil lebih baik saat tautan dibagikan.
- Sitemap dan `robots.txt` memakai host dari permintaan; pastikan `APP_URL` benar di produksi.
