# Perubahan v3.0 — Premium Redesign

Revisi dari `smp-banguntapan-emerald` v2.4. Arsitektur tema, opsi `smp_settings`, custom post type, formulir Kontak, dan seluruh menu dashboard **tidak diubah**. Ada dua varian yang **identik** kecuali pop-up:

| Varian | Folder / ZIP | Pop-up |
|---|---|---|
| Standard | `smp-banguntapan-premium-standard` | pop-up lama yang disempurnakan (judul, isi, gambar, tombol, tautan) |
| Portrait | `smp-banguntapan-premium-portrait` | hanya gambar portrait + tombol X |

Berkas kode yang berbeda antar varian hanya: `style.css` (nama tema), `inc/popup.php`, dan `assets/css/popup.css`. Selain itu hanya teks dokumentasi (`README.txt`, `docs/1-INSTALASI.md`, `docs/8-POPUP-*.md`).

## Yang berubah (sisi pengunjung)
- **Footer**: desain ulang. Desktop mempertahankan 3 kolom; tablet 2 kolom; HP jauh lebih ringkas (deskripsi maks. 3 baris, ikon media sosial satu baris, navigasi grid 2 kolom, alamat/telepon/email ringkas, peta footer disembunyikan di HP). Telepon dan email kini bisa diketuk (`tel:` / `mailto:`).
- **Tautan Panel Admin / Login / Keluar dihapus dari footer publik.** Sistem login WordPress, peran, dan dashboard tidak disentuh.
- **Menu HP**: ikon hamburger di kiri, tulisan MENU di kanan, sejajar, area sentuh ≥ 52 px; animasi hamburger → X; Escape, tutup otomatis setelah memilih halaman, submenu, dan reset saat layar melebar tetap berfungsi.
- **Halaman Kontak**: Google Maps dihapus dari halaman ini; diganti kartu alamat/telepon/email/jam layanan, tombol WhatsApp, tautan media sosial, mini galeri foto dengan lightbox (tombol tutup, sebelumnya/berikutnya, keyboard, geser jari), dan formulir yang sama seperti sebelumnya.
- **Animasi**: hero masuk halus, reveal saat scroll (IntersectionObserver), lift kartu, hover tombol, zoom foto halus, micro-interaction ikon sosial dan kartu kontak. Semua mengikuti `prefers-reduced-motion`.
- Palet: Emerald, Deep Green, Gold, netral putih; gradien lembut, bayangan lembut, sudut membulat, hiasan latar.

## Mengelola foto mini galeri Kontak (tanpa edit kode)
**Pengaturan Sekolah → Kontak & Footer → Foto mini galeri halaman Kontak** → *Pilih foto* (sampai 6 foto, urutan mengikuti pilihan; bisa tambah, ganti, hapus) → **Simpan Perubahan**.
Bila dikosongkan, dipakai foto dari **Galeri Sekolah**; bila itu kosong juga, dipakai foto sekolah bawaan theme.

## Peta Google Maps
Tidak lagi tampil di halaman Kontak. Peta di footer (desktop & tablet) tetap memakai kolom *Alamat embed Google Maps*; kosongkan kolom itu bila peta footer juga tidak diinginkan.

## Berkas
| Berkas | Perubahan |
|---|---|
| `inc/blocks.php` | markup footer, tombol menu HP, halaman Kontak (`smp_render_kontak`, `smp_kontak_gallery_items`, `smp_line_icon`) |
| `inc/features.php` | kode pop-up dipindah ke `inc/popup.php`; `smp_login_links()` tetap ada tetapi tidak dipanggil |
| `inc/popup.php` (BARU) | pop-up + pemuatan CSS/JS-nya hanya saat pop-up tampil (berbeda antar varian) |
| `inc/settings.php` | satu field baru `kontak_galeri_ids`, filter `smp_fields`, bantuan peta; kunci opsi lain tidak berubah |
| `functions.php` | versi 3.0.0, memuat `inc/popup.php` |
| `assets/css/main.css` | footer, Kontak, lightbox, animasi, header; gaya pop-up dipindah ke `popup.css` |
| `assets/css/popup.css` (BARU) | gaya pop-up (berbeda antar varian) |
| `assets/js/main.js` | lightbox, reveal; kode pop-up dipindah ke `popup.js` |
| `assets/js/popup.js` (BARU) | perilaku pop-up (identik di kedua varian) |

## Perlindungan dashboard
CSS dan JS tema dimuat hanya lewat `wp_enqueue_scripts` (frontend). Tidak ada CSS tema yang diterapkan ke `/wp-admin` atau Elementor Editor; menu, kapabilitas, dan opsi administrator tidak diubah.

Setelah memasang: **kosongkan cache** (LiteSpeed/WP Rocket/dll.) lalu muat ulang browser dengan Ctrl+F5.
