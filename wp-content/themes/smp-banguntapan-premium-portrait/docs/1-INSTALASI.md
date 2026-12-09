# Instalasi – SMP Muhammadiyah Banguntapan (Hello Elementor + Elementor Free)

Kebutuhan: **WordPress 6.4+**, **PHP 8.1+**, HTTPS. Theme induk: **Hello Elementor**. Theme ini: **smp-banguntapan-premium-portrait** (SMP Banguntapan Premium Portrait).

## Cara kerja singkat
- **Header, footer, Beranda, Profil, Galeri, Berita, Isi Berita, Kontak** sudah jadi (template PHP) dan mengambil isi dari menu **Pengaturan Sekolah**, post type **Guru & Karyawan**, dan **Tulisan**.
- Elementor Free tidak punya Theme Builder, jadi header/footer sengaja dibuat di PHP (stabil, ringan).
- **Mau mendesain ulang sebuah halaman dengan Elementor?** Buka halaman → *Edit dengan Elementor*, lalu susun dari widget. Begitu halaman pernah disimpan dengan Elementor, isi Elementor itulah yang tampil (menggantikan bagian bawaan). Untuk memakai kembali bagian bawaan, tambahkan widget **Shortcode** berisi salah satu kode di bawah. Header & footer tetap otomatis.
- Pada pengaturan halaman Elementor, pilih tata letak **Elementor Lebar Penuh** (bukan Canvas) supaya header dan footer tetap tampil.

| Shortcode | Isi |
|---|---|
| `[smp_hero]` | Hero beranda |
| `[smp_sambutan]` | Kata sambutan |
| `[smp_stats]` | 4 kotak statistik |
| `[smp_keunggulan]` | Grid Keunggulan |
| `[smp_berita_terkini]` | Mozaik Berita Terkini |
| `[smp_sejarah]` `[smp_timeline]` `[smp_visi_misi]` `[smp_guru]` | Bagian halaman Profil |
| `[smp_galeri]` | Galeri masonry + lightbox |
| `[smp_kontak]` | Info kontak + formulir Saran |
| `[smp_agenda]` | Agenda 4 kegiatan terdekat (butuh The Events Calendar; kosong bila tidak ada acara) |

## A. Uji di komputer (LocalWP)
1. Pasang **Local** → *Create a new site* (PHP 8.1+).
2. **Appearance → Themes → Add New → hello-elementor → Install**. (Jangan diaktifkan.)
3. **Plugins → Add New → Elementor Website Builder → Install & Activate**.
4. **Appearance → Themes → Add New → Upload Theme** → `smp-banguntapan-premium-portrait.zip` → **Activate**.
5. Saat diaktifkan otomatis dibuat: halaman Beranda/Profil/Galeri/Berita/Kontak, Menu Utama, kategori (Kegiatan, Prestasi, Pengumuman, SPMB), 7 berita, 1 kepala sekolah + 9 guru, 12 foto galeri, logo & foto placeholder.
6. **Settings → Permalinks → Save Changes** sekali.
7. Pasang plugin lain (bagian C).

## B. Di hosting
1. Buat database, pasang WordPress terbaru, aktifkan SSL, ubah alamat ke `https://`.
2. Ikuti langkah A.2–A.6.
3. Tambahkan di `wp-config.php` (sebelum "That's all"):
   ```php
   define( 'DISALLOW_FILE_EDIT', true );
   define( 'WP_POST_REVISIONS', 5 );
   define( 'WP_AUTO_UPDATE_CORE', 'minor' );
   ```
4. Pastikan email keluar berfungsi (disarankan **WP Mail SMTP** dengan akun email sekolah).

## C. Plugin Anda dan pengaturannya
| Plugin | Pengaturan |
|---|---|
| **Elementor** (Free) | Settings → *Disable Default Colors/Fonts* aktifkan agar warna & font sekolah tidak ditimpa. |
| **LiteSpeed Cache** | Aktifkan cache, minify CSS/JS, *Lazy Load Images*, konversi WebP (QUIC.cloud) bila tersedia. Formulir bawaan tanpa nonce sehingga aman dengan cache halaman. |
| **Rank Math SEO** | Jalankan wizard. Meta, Open Graph, dan schema bawaan theme otomatis mati; Rank Math yang mengatur. Pilih tipe situs *Organisasi → Sekolah*. |
| **WPForms Lite** | Opsional. Buat formulir *Saran* (Nama, Email, Subjek, Pesan), lalu isi **ID formulir** di *Pengaturan Sekolah → Kontak & Footer*. Kosongkan untuk tetap memakai formulir bawaan yang menyimpan ke menu **Pesan Masuk**. Catatan: WPForms Lite tidak menyimpan entri di dashboard; pantau lewat email notifikasi. |
| **The Events Calendar** | Tidak ada di mockup, jadi tidak tampil otomatis. Untuk menampilkan agenda, tambahkan `[smp_agenda]` pada Beranda (lewat Elementor). |
| **UpdraftPlus** | Jadwal harian, simpan ke Google Drive; uji satu kali *restore*. |
| **Wordfence** | Pembatasan login bawaan theme otomatis dimatikan bila Wordfence aktif. Aktifkan 2FA untuk administrator dan Rate Limiting. |

## D. Isi data asli
Lihat `2-PANDUAN-ADMIN.md`. Ringkas: *Pengaturan Sekolah* (logo, hero, sambutan, statistik, kontak, sosial, galeri) → *Guru & Karyawan* → *Tulisan* (ganti berita contoh).

## E. Menu & logo
Menu: **Appearance → Menus** (lokasi *Menu Utama*; dipakai di navbar dan kolom JELAJAHI). Logo: *Pengaturan Sekolah → Tampilan Umum*. Nama & tagline: **Settings → General**.

## F. Font
Poppins & Open Sans dimuat dari Google Fonts (`display=swap`, preconnect). Untuk self-host, ganti `smp_fonts_url()` di `inc/setup.php`.

## G. Struktur
```
smp-banguntapan-premium-portrait/
├─ style.css · functions.php · header.php · footer.php
├─ front-page · page-profil · page-galeri · page-kontak · home · archive · single · page · 404 · index (.php)
├─ inc/ setup settings cpt blocks layout contact seo seed
├─ assets/ css/main.css  js/main.js  img/
└─ docs/
```
**Jangan ubah slug** halaman: beranda, profil, galeri, berita, kontak.
