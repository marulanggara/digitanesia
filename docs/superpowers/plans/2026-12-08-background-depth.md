# Rencana: Kedalaman Background

**Goal:** Latar halaman tidak lagi terasa datar, tanpa menurunkan keterbacaan teks.

**Architecture:** Hanya CSS di `preview.html`. Tidak ada gambar, library, atau JavaScript baru.

**Spec:** permintaan pengguna 2026-12-08 dan `DESIGN.md` (warna teal lagoon).

## Global Constraints

- Dasar tetap putih; warna hanya teal `#00BFA6` dan turunannya, serta `#0F2A2A`.
- Kontras teks minimal 4.5:1 di titik latar paling gelap/paling berwarna.
- Tidak ada animasi latar yang berjalan terus.

## Review Focus

- Layar 375px: cahaya latar tidak menimbulkan scroll horizontal.
- Teks abu `#4C5F5F` di atas cahaya teal tetap 4.5:1.
- Pergantian antar section tidak menampilkan garis sambungan.

### Task 1: Cahaya teal dan grid titik di hero

- [ ] Ganti latar `.hero`: dua `radial-gradient` teal (opasitas maksimal 22%) di kiri atas dan kanan tengah, di atas pola titik 24px berwarna `#0F2A2A` opasitas 8% yang memudar ke bawah.
- [ ] Screenshot 1440px dan 375px; pastikan tidak ada scroll horizontal.

### Task 2: Ritme terang dan gelap

- [ ] Jadikan section `#process` berlatar `#0F2A2A` dengan teks putih, kartu timeline `#FFFFFF0F`, garis `#FFFFFF26`.
- [ ] Section `.quote` tetap `--soft`, diberi satu `radial-gradient` teal opasitas 14%.
- [ ] Screenshot kedua section; periksa warna fokus dan nomor timeline di latar gelap.

### Task 3: Kaca pada kartu yang melayang

- [ ] `.layer` dan navbar `header.float nav`: latar putih opasitas 75% dengan `backdrop-filter: blur(14px)`.
- [ ] Periksa teks navbar tetap terbaca saat melintas di atas section gelap.

### Task 4: Samakan FigCraft v3

- [ ] Terapkan latar yang disetujui dan footer baru ke `Landing / Desktop-1440 v3`, lalu simpan.
