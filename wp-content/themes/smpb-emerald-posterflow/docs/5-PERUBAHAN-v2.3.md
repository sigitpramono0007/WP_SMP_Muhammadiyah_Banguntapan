# Perubahan v2.3 — Slideshow, Background Login, Kartu Guru, Responsif

## Mengelola slideshow Beranda (tanpa edit kode)
**Pengaturan Sekolah → Slideshow Beranda**
1. Klik **Tambah foto dari Pustaka Media**, unggah atau pilih foto (boleh banyak sekaligus, tahan Ctrl/Cmd).
2. Atur urutan: seret baris (ikon ☰) atau tekan tombol panah naik/turun. Foto 1 tampil pertama.
3. **Ganti** memilih foto pengganti dari Pustaka Media (urutannya tetap). **Hapus** menghapus foto dari slideshow saja (file tetap ada di Pustaka Media).
4. Atur durasi (bawaan 7 detik, boleh 3–30) → **Simpan Perubahan**.
- Jumlah foto tidak dibatasi. Bila daftar kosong, Beranda memakai **foto hero bawaan** (Pengaturan Sekolah → Tampilan Umum). Bila hanya 1 foto, tampil tanpa panah/titik.
- Foto disarankan lanskap, lebar minimal 1600 px, ≤ 1 MB per foto.

## Mengelola background login
**Pengaturan Sekolah → Background Login** → **Pilih foto** → **Simpan Perubahan**. **Hapus foto** mengembalikan latar hijau bawaan. Hanya memengaruhi `wp-login.php`.

## File yang berubah
| File | Perubahan |
|---|---|
| `functions.php` | memuat `inc/media-settings.php` |
| `inc/media-settings.php` (BARU) | halaman admin Slideshow & Background Login, sanitasi, gaya login |
| `inc/blocks.php` | `smp_render_hero()` → slideshow (fallback ke hero lama) |
| `inc/features.php` | gaya login memakai foto; 2 kartu pintasan di Panel Sekolah |
| `inc/setup.php` | versi aset otomatis (`filemtime`) agar cache browser ter-refresh |
| `assets/css/main.css` | hero slider, kartu guru, penyempurnaan responsif |
| `assets/js/main.js` | logika slideshow, penyempurnaan menu HP |
| `assets/js/admin-media.js`, `assets/css/admin-media.css` (BARU) | hanya dimuat di 2 halaman admin di atas |

Tidak ada perubahan pada database saat pemasangan; opsi baru (`smp_hero_slides`, `smp_hero_interval`, `smp_login_bg`) baru tersimpan saat admin menekan Simpan. Dashboard WordPress, autentikasi, dan pengguna tidak diubah.
Bila memakai LiteSpeed Cache, cache otomatis dikosongkan saat pengaturan ini disimpan.

## Catatan revisi terbaru
- Kartu guru dikecilkan: lebar 260 px, foto rasio tetap (konsisten), jarak antarkartu 52–56 px. Desktop 3 kolom, tablet 2 kolom, HP 1 kolom.
- Fitur slideshow & background login dimuat terpisah (`inc/media-settings.php`, dibungkus try/catch di `functions.php`). Bila berkas itu gagal dimuat, situs tetap berjalan seperti versi 2.2.2 (hero 1 foto bawaan, login hijau bawaan).
- Tombol **Ganti** per foto pada Slideshow Beranda.
