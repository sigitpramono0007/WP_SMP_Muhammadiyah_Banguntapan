# Fitur Baru v2.2

Setelah mengunggah theme baru (atau menimpa yang lama) dan mengaktifkannya, buka **Dasbor** sekali sebagai Administrator.
Halaman Profil beserta 4 submenu, menu, peran, dan contoh data dibuat otomatis (tidak menimpa data Anda).
Setelah itu: **LiteSpeed Cache → Toolbox → Purge All** agar CSS/JS baru terbaca.

## 1. Menu Profil + submenu
Profil → Sejarah & Visi Misi · Guru & Karyawan · Program Unggulan · Ekstrakurikuler.
- Urutan/nama menu: **Tampilan → Menu**. Submenu = item yang menjorok ke kanan di bawah "Profil".
- Isi **Sejarah & Visi Misi**: *Pengaturan Sekolah → Profil Sekolah, Visi & Misi, Timeline*.
- **Guru & Karyawan**: menu *Guru & Karyawan*.
- **Program Unggulan** dan **Ekstrakurikuler**: menu masing-masing di sebelah kiri
  (judul = nama, **Kutipan** = deskripsi, **Gambar Unggulan** = foto, **Atribut → Urutan** = urutan tampil).
  Ekskul punya kotak tambahan *Pembina* dan *Jadwal*.
- Kalimat pengantar tiap halaman: *Pengaturan Sekolah → Program Unggulan & Ekstrakurikuler*.
- Isi contoh program/ekskul hanya contoh — ganti dengan data sekolah.

## 2. Galeri foto slider
*Pengaturan Sekolah → Galeri Sekolah → Pilih foto*. Tampil sebagai slider (panah, titik/thumbnail, geser di ponsel,
otomatis berganti tiap 5 detik, ada tombol jeda). Keterangan foto diambil dari *Keterangan* (caption) atau *Teks Alternatif* di Pustaka Media.
Slider juga bisa dipasang di halaman Elementor dengan widget **Shortcode**: `[smp_galeri]`.

## 3. Halaman Kontak
Sudah ada: alamat, telepon, email, jam layanan, media sosial, tombol WhatsApp (bila nomor diisi), peta Google Maps, dan formulir Saran
(tersimpan di *Pesan Masuk* + dikirim ke email). Bisa diganti WPForms: isi *ID formulir WPForms* di *Kontak & Footer*.

## 4. Pop-up informasi
*Pengaturan Sekolah → Pop-up Informasi*: judul, isi, gambar, tombol, tautan, frekuensi tampil, dan tanggal mulai/selesai.
Untuk mematikan, hapus centang **Pop-up** lalu simpan. Mengubah isi pop-up otomatis membuat pop-up tampil lagi bagi pengunjung lama.

## 5. Sidebar
Tampil di halaman Berita, isi berita, hasil pencarian, dan halaman umum (bukan halaman Elementor).
Isi bawaan: cari, berita terbaru, kategori, agenda (The Events Calendar), kontak + tombol WhatsApp.
Ingin isi sendiri? **Tampilan → Widget → Sidebar Sekolah**. Posisi kiri/kanan atau mematikan: *Pengaturan Sekolah → Sidebar*.

## 6. Login & panel admin
- (Sejak v3.0 tautan Login/Panel Admin/Keluar **tidak lagi tampil di footer publik**. Administrator masuk lewat alamat `/wp-login.php` atau `/wp-admin` seperti biasa.)
- Halaman login bermerek (logo & warna sekolah). Setelah login, staf diarahkan ke **Panel Sekolah** (tombol pintas: tambah berita, pop-up, WhatsApp, galeri, guru, program, ekskul, pesan, halaman Elementor, agenda, media).
- Peran baru **Pengelola Konten** (*Pengguna → Tambah Baru → Peran*): bisa mengelola berita, halaman, media, dan Pengaturan Sekolah,
  tetapi tidak bisa mengubah plugin, tema, atau pengguna lain. Berikan peran ini untuk guru/staf, bukan Administrator.
- Pengguna biasa (Subscriber) yang membuka `/wp-admin` dikembalikan ke beranda.
- Keamanan login ditangani **Wordfence** (batas percobaan, 2FA). Aktifkan *Two-Factor Authentication* untuk semua Administrator.
  Batas percobaan bawaan theme otomatis mati bila Wordfence aktif.

## 7. Chat WhatsApp
*Pengaturan Sekolah → Chat WhatsApp*: isi **Nomor** (boleh `0812…` atau `62812…`), teks tombol, pesan pembuka, dan posisi.
Tombol baru tampil setelah nomor diisi.

## Catatan plugin
- **LiteSpeed Cache**: semua fitur memakai HTML statis + JavaScript, aman di-cache. Purge cache setelah mengubah pop-up/WhatsApp.
- **Rank Math**: SEO bawaan theme otomatis mati; atur judul/deskripsi di Rank Math.
- **The Events Calendar**: agenda tampil di sidebar; shortcode `[smp_agenda]` untuk halaman lain.
- **WPForms Lite**: lihat bagian 3.
- **UpdraftPlus**: buat backup sebelum memasang versi ini.
