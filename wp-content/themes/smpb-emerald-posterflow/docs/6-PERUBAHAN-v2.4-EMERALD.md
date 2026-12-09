# Perubahan v2.4 — SMP Banguntapan Emerald

Tema ini adalah revisi dari `smp-hello-child` v2.3. Folder baru: `smp-banguntapan-emerald` (Theme Name: **SMP Banguntapan Emerald**, parent tetap `hello-elementor`).

## Pop-up sambutan
- Layout dua kolom (gambar + konten) di desktop; di HP gambar di atas, konten di bawah, isi pop-up bisa digulir di dalam kotaknya.
- Tombol tutup berupa ikon X di kanan atas. Tulisan "Tutup" dihapus.
- Tombol utama selalu ada. Bila "Teks tombol" di Pengaturan Sekolah → Pop-up Informasi dikosongkan, tombol berubah menjadi "Jelajahi Website" dan menutup pop-up.
- Gambar: memakai **Gambar (opsional)** di Pop-up Informasi; bila kosong memakai **Foto gedung sekolah** (pengaturan yang sudah ada). Tanpa keduanya, pop-up tampil tanpa gambar. Rasio yang disarankan 4:3 (mis. 1200×900 px, WebP/JPG).
- Judul, isi, tautan, frekuensi, dan tanggal tampil tetap diatur dari menu yang sama seperti sebelumnya.

## Widget WhatsApp
- Kartu sapaan baru (judul, pesan ramah, tombol "Chat melalui WhatsApp", catatan "Respon cepat dan ramah") di atas tombol mengambang.
- Nomor, pesan pembuka, label tombol, dan posisi tetap dari Pengaturan Sekolah → Chat WhatsApp. Tanpa JavaScript, tombol tetap membuka WhatsApp langsung.

## File yang berubah
| File | Perubahan |
|---|---|
| `style.css` | Theme Name & versi 2.4.0 |
| `functions.php` | konstanta versi 2.4.0 |
| `inc/features.php` | markup pop-up dan widget WhatsApp (hanya sisi pengunjung) |
| `assets/css/main.css` | gaya pop-up dan WhatsApp diganti |
| `assets/js/main.js` | animasi tutup, tombol "Jelajahi" menutup pop-up, hapus tombol "Tutup" |
| `README.txt`, `docs/1-INSTALASI.md` | nama tema baru |

Tidak ada perubahan pada admin, pengaturan, custom post type, atau database.
