# Instalasi – Website SMP Muhammadiyah Banguntapan

Theme: **smp-banguntapan** (block theme / FSE). Kebutuhan: **WordPress 6.7+**, **PHP 8.1+**, MySQL 5.7+/MariaDB 10.4+, HTTPS.

## A. Uji coba di komputer (LocalWP)
1. Pasang **Local** (localwp.com) → *Create a new site* → nama `smp-banguntapan`, PHP 8.1+, web server Nginx/Apache bebas.
2. Buka WP Admin lokal → **Appearance → Themes → Add New → Upload Theme** → pilih `smp-banguntapan.zip` → *Install Now* → **Activate**.
3. Saat diaktifkan, theme otomatis membuat: 5 halaman (Beranda, Profil, Galeri, Berita, Kontak), Menu Utama, kategori (Kegiatan, Prestasi, Pengumuman, SPMB), 7 berita, 1 kepala sekolah + 9 guru, 12 foto galeri, logo & foto placeholder. Beranda dan halaman Berita otomatis diatur di Settings → Reading.
4. Buka **Settings → Permalinks** → klik *Save Changes* sekali (memastikan URL cantik `/profil/`, `/berita/`).
5. **Settings → General**: pastikan *Site Language* = Bahasa Indonesia, *Timezone* = Jakarta (sudah diisi otomatis; bila nama bulan masih bahasa Inggris, pilih bahasa Indonesia lalu simpan agar paket bahasa terunduh).

## B. Di hosting (cPanel/LiteSpeed/VPS)
1. Buat database MySQL + user, pasang WordPress terbaru (Softaculous / manual).
2. Aktifkan SSL (Let's Encrypt) lalu **Settings → General** → ubah alamat ke `https://…`.
3. Upload & aktifkan theme seperti langkah A.2. (Bisa juga upload folder `smp-banguntapan` ke `wp-content/themes/` via FTP.)
4. Tambahkan ke `wp-config.php` (sebelum baris "That's all"):
   ```php
   define( 'DISALLOW_FILE_EDIT', true );   // matikan editor kode di dashboard
   define( 'WP_POST_REVISIONS', 5 );
   define( 'WP_AUTO_UPDATE_CORE', 'minor' );
   ```
5. Pastikan email keluar berfungsi (formulir Kontak memakai `wp_mail`). Disarankan plugin **WP Mail SMTP** dengan akun email sekolah.

## C. Plugin yang disarankan (semua opsional)
| Kebutuhan | Plugin | Catatan |
|---|---|---|
| SEO tambahan | Yoast SEO **atau** Rank Math | Bila aktif, meta/OG/schema bawaan theme otomatis mengalah. Sitemap XML sudah ada bawaan WordPress (`/wp-sitemap.xml`). |
| Cache | LiteSpeed Cache (hosting LiteSpeed) **atau** WP Super Cache | Aktifkan minify CSS/JS. Formulir Kontak aman dengan cache (tanpa nonce). |
| Gambar | ShortPixel **atau** Smush | Konversi WebP + kompres. |
| Keamanan | Wordfence **atau** Solid Security | Theme sudah menyembunyikan versi WP, menonaktifkan XML-RPC, dan membatasi login (5 gagal = kunci 15 menit). |
| Backup | UpdraftPlus | Jadwal harian, simpan ke Google Drive. |
| Email | WP Mail SMTP | Agar pesan formulir tidak masuk spam. |

> **Tidak perlu** ACF, Contact Form 7, atau Flamingo: halaman *Pengaturan Sekolah*, post type *Guru & Karyawan*, dan *Pesan Masuk* sudah ada di dalam theme (lebih ringan, tanpa ketergantungan plugin). ACF Options Page hanya tersedia di versi PRO berbayar, karena itu diganti halaman bawaan.

## D. Isi data asli
1. **Pengaturan Sekolah** (menu kiri): ganti logo, foto hero, kata sambutan, statistik, kontak, tautan media sosial, foto galeri.
2. **Guru & Karyawan**: ubah nama/jabatan, unggah foto, atur urutan.
3. **Tulisan**: hapus berita contoh, tulis berita asli (lihat panduan admin).
4. **Appearance → Editor → Styles**: ubah warna/font global bila perlu.

## E. Menu navigasi & logo
- Menu: **Appearance → Menus** (Menu Utama sudah terpasang di lokasi "Menu Utama"). Menu yang sama dipakai di navbar dan kolom JELAJAHI footer.
- Logo: **Pengaturan Sekolah → Tampilan Umum → Logo sekolah**. Nama situs & tagline: **Settings → General**.
- Block theme tidak memiliki Customizer; pengaturan visual ada di **Appearance → Editor**.

## F. Font
Poppins & Open Sans dimuat dari Google Fonts (`display=swap`, preconnect). Untuk performa/privasi maksimal, unduh berkasnya (google-webfonts-helper), taruh di `assets/fonts/`, dan ganti fungsi `smp_fonts_url()` di `inc/setup.php` dengan `@font-face` lokal.

## G. Struktur theme
```
smp-banguntapan/
├─ style.css · theme.json · functions.php
├─ inc/ setup.php  settings.php  cpt.php  blocks.php  contact.php  seo.php  seed.php
├─ templates/ front-page  page-profil  page-galeri  home  archive  single  page-kontak  page  404  index
├─ parts/ header  footer
├─ assets/ css/main.css  js/main.js  img/ (placeholder)
└─ docs/
```
Template ↔ halaman: `front-page`=Beranda · `page-profil`=slug *profil* · `page-galeri`=slug *galeri* · `home`=halaman Berita · `single`=isi berita · `page-kontak`=slug *kontak*. **Jangan ubah slug** kelima halaman tersebut.
