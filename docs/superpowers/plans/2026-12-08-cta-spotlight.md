# CTA Menyatu dengan Panggung Sorot Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Blok "Tell us what you need built" terbaca sebagai lanjutan sorot lampu dari section kutipan, bukan blok terpisah.

**Architecture:** Kutipan dan CTA memakai latar `#061616` yang sama tanpa garis pemisah. Genangan cahaya pindah dari dasar kutipan ke belakang CTA, sehingga sorot "mendarat" di tombol. CSS saja; markup dan JS tidak berubah.

**Tech Stack:** HTML/CSS dalam satu file, FigCraft MCP.

**Spec:** Permintaan pengguna di sesi ini dan `DESIGN.md` bagian 5 dan 6.

## Global Constraints

- Warna: hanya `#061616`, teal `#00BFA6` dan turunannya, putih, `#CFE3E0`.
- Kontras teks minimal 4,5:1.
- Tidak ada animasi latar yang berulang. Perilaku nyala lampu pada kutipan tidak berubah.
- Teks CTA, tujuan tombol (`mailto:hello@company.example`) dan `id="contact"` tidak berubah.
- Folder bukan repositori git: tidak ada langkah commit.

## Review Focus

- Sambungan kutipan ke CTA tidak memperlihatkan garis atau perubahan terang mendadak, di 1440px dan 375px.
- Klik "Email us" di navbar melompat ke `#contact`: heading tidak tertutup navbar dan blok tetap terlihat utuh tanpa kutipan di atasnya.
- Di 375px heading CTA membungkus rapi di tengah, tanpa scroll horizontal.
- Fokus keyboard pada tombol CTA tetap terlihat (outline putih).

---

### Task 1: Satukan CTA dengan panggung di HTML

**Files:**
- Modify: `preview.html` (aturan `.quote`, `.quote::after`, `.cta`)

- [ ] **Step 1:** `.quote`: `padding-block:176px 48px`.
- [ ] **Step 2:** `.quote::after`: hapus `radial-gradient(38% 22% at 50% 88%, …)`; batang lampu dan pendar sumber tetap.
- [ ] **Step 3:** Gabungkan dua aturan `.cta` menjadi satu: `background:radial-gradient(42% 48% at 50% 52%,#00bfa638,transparent 100%),#061616`, `color:var(--bg)`, `display:grid`, `gap:32px`, `justify-items:center`, `text-align:center`, `padding-block:64px 144px`, tanpa `border-top`.
- [ ] **Step 4:** Verifikasi dengan screenshot Edge headless 1440px dan 375px (iframe): tidak ada sambungan terlihat, `scrollWidth <= 375`, tampilan lompatan `#contact` sesuai Review Focus, outline fokus terlihat.

### Task 2: Samakan FigCraft

**Files:**
- Modify: `C:\Users\marul\Documents\FigCraft\Landing.figcraft`

**Interfaces:**
- Consumes: nilai CSS dari Task 1.
- Desktop: kutipan id 452, CTA id 455. Mobile: kutipan id 742, CTA id 745.

- [ ] **Step 1:** Kutipan: fill `#061616`, berkas cahaya (segitiga atau elips bergradien) dan batang lampu di tepi atas, teks putih dan `#CFE3E0`.
- [ ] **Step 2:** CTA: fill `#061616`, genangan teal, isi rata tengah, jarak atas 64.
- [ ] **Step 3:** Screenshot kedua frame, lalu simpan.

### Task 3: Dokumentasi

**Files:**
- Modify: `DESIGN.md` (bagian 5)

- [ ] **Step 1:** Tambahkan bahwa kutipan dan CTA adalah satu panggung `#061616`, dengan genangan cahaya di belakang CTA.
