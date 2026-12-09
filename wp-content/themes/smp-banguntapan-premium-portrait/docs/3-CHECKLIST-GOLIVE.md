# Checklist Sebelum Go-Live

## Konten & data
- [ ] Hapus/ganti 7 berita contoh, guru contoh, foto placeholder (logo, hero, galeri, gedung, kepala sekolah).
- [ ] Alamat, telepon, email, jam layanan, embed Google Maps = data asli.
- [ ] Handle & tautan media sosial sudah dicek (footer dan halaman Kontak memakai data yang sama).
- [ ] **Konfirmasi tahun berdiri**: teks Sejarah menulis 1977, sedangkan timeline 1986 dan statistik "40+ Tahun". Samakan.
- [ ] Angka statistik (guru, ekskul, siswa) sesuai data terbaru.
- [ ] Teks alternatif terisi pada foto penting.

## Responsif & browser
- [ ] Cek lebar 1440 / 1024 / 768 / 390 px (DevTools).
- [ ] Menu hamburger membuka/menutup; navbar tetap menempel saat scroll; penanda menu aktif benar (termasuk saat membuka artikel → "Berita" aktif).
- [ ] Chrome, Safari (iPhone), Firefox, Edge, Chrome Android.
- [ ] Galeri: lightbox terbuka, panah ◀ ▶ dan tombol keyboard ← → Esc bekerja.
- [ ] Paginasi Berita 1/2/3 (perlu ≥ 13 berita untuk 3 halaman) dan filter kategori.

## Formulir Kontak
- [ ] Kirim pesan uji → muncul pesan sukses, masuk ke **Pesan Masuk**, email diterima di alamat sekolah (cek folder spam).
- [ ] Kirim dengan email tidak valid / pesan < 10 karakter → pesan galat tampil.
- [ ] Kirim 6 pesan berturut-turut → pesan ke-6 ditolak (batas 5/jam/IP). Bila memakai WPForms: uji notifikasi email dan perlindungan spam WPForms (honeypot aktif bawaan).
- [ ] (Opsional) tambahkan reCAPTCHA v3/Cloudflare Turnstile bila spam tinggi.

## SEO & berbagi
- [ ] Judul & deskripsi tiap halaman wajar; `/wp-sitemap.xml` terbuka; kirim ke Google Search Console.
- [ ] Uji tautan berita di WhatsApp/Facebook (Facebook Sharing Debugger) → gambar & judul muncul.
- [ ] Schema: uji Beranda (School) dan satu berita (Article) di search.google.com/test/rich-results.
- [ ] Settings → Reading: **jangan** centang "Discourage search engines".

## Kecepatan
- [ ] Plugin cache aktif + minify CSS/JS; gambar dikonversi WebP (ShortPixel/Smush).
- [ ] Lighthouse mobile ≥ 85 (Beranda, Berita, satu artikel). Bila turun: kecilkan foto hero (<250 KB), self-host font.
- [ ] Gambar hero dimuat prioritas, gambar lain lazy-load (sudah otomatis).

## Keamanan & pemeliharaan
- [ ] HTTPS aktif, semua URL `https://`; redirect http → https.
- [ ] Akun admin kata sandi kuat; hapus user "admin" bawaan; 2FA (Wordfence/Solid) untuk administrator.
- [ ] `DISALLOW_FILE_EDIT` aktif; WordPress, theme, plugin versi terbaru.
- [ ] XML-RPC nonaktif & versi WP tersembunyi (bawaan theme) – cek tampilan sumber halaman.
- [ ] **Backup**: UpdraftPlus terjadwal harian; lakukan satu uji *restore*.
- [ ] Simpan kata sandi hosting/WP/domain di tempat aman; catat tanggal perpanjangan domain & hosting.

## Khusus Elementor / Hello
- [ ] Theme induk **Hello Elementor** dan Elementor terpasang & ter-update; child theme aktif.
- [ ] Halaman yang diedit dengan Elementor memakai tata letak *Elementor Lebar Penuh* (header & footer tampil).
- [ ] LiteSpeed Cache: kosongkan cache setelah mengedit halaman Elementor; uji tampilan tanpa login.
- [ ] Wordfence aktif → pastikan login normal tidak terkunci ganda.
