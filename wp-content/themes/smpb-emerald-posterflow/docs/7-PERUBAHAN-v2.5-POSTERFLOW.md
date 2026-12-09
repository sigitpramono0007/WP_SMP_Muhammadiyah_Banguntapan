# Perubahan v2.5 – SMPB Emerald PosterFlow

- **Footer HP (≤600px)**: spasi, ukuran huruf, kolom sosial media/navigasi/kontak dipadatkan. Desktop & tablet tidak berubah.
- **Tautan Login / Panel Admin di footer dihapus.** Admin tetap masuk lewat `/wp-admin/` atau `/wp-login.php`.
- **Tombol menu HP**: ikon hamburger di kiri, tulisan MENU di kanan, area sentuh min. 48 px.
- **Animasi ringan**: hover tombol/kartu, kemunculan elemen saat di-scroll, transisi menu & pop-up. Mengikuti `prefers-reduced-motion`.
- **Pop-up = poster pengumuman**: hanya gambar portrait + tombol X.

## Mengganti poster
Dashboard → **Pengaturan Sekolah → Pop-up Informasi (Poster Pengumuman)**: aktifkan pop-up, **Pilih gambar** (Media Library), atau **Hapus** untuk meniadakan, lalu **Simpan Perubahan**.
Disarankan portrait 3:4 atau 4:5 (mis. 1080 × 1440 px). Tanpa poster, pop-up tidak tampil.
Kolom judul, isi, tombol, dan tautan pop-up lama dihapus dari pengaturan (nilainya tidak lagi dipakai). Opsi `popup_on`, `popup_gambar`, `popup_frek`, `popup_mulai`, `popup_selesai` tetap sama.

## Tahap 2 (v2.5): perapian responsive, peta, guru, animasi
- **Berita Terkini (HP ≤600px)**: satu kolom kartu bergambar, rasio tetap (4:3 untuk berita utama, 16:10 lainnya), overlay gradien, judul maksimal 3 baris. Desktop (mosaik) dan tablet tidak berubah.
- **Halaman Kontak**: peta Google dihapus dari isi halaman. Peta hanya ada di footer (pengaturan alamat embed tetap di Pengaturan Sekolah → Kontak & Footer). Alamat, telepon, email, dan formulir tidak berubah.
- **Guru & Karyawan**: foto rasio 3:4 (`aspect-ratio`, `object-fit: cover`, `object-position: center`); HP 2 kolom, tablet 3 kolom, desktop kartu 260px. Foto dan data guru tidak diubah.
- **Animasi**: scroll reveal bertahap (Intersection Observer) untuk judul, kartu, foto; hitung naik angka statistik (±1,8 detik, sekali saja, angka akhir persis sama dengan pengaturan); hover kartu/berita/guru dengan zoom foto ringan hanya di perangkat berkursor. Mengikuti `prefers-reduced-motion`; konten tetap tampil bila JavaScript mati.
- **Footer**: aturan CSS HP ganda digabung menjadi satu blok.
