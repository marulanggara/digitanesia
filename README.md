# Digitanesia — Company Profile

Landing page satu halaman untuk Digitanesia: HTML, CSS, dan JavaScript biasa. Tidak ada build step dan tidak ada dependency.

## Menjalankan

Buka `index.html` langsung di browser, atau jalankan server lokal:

```sh
python -m http.server 8000
# buka http://localhost:8000
```

## Struktur

| File / folder | Isi |
| :------------ | :-- |
| `index.html`  | Markup halaman: hero, about, services, projects, process, quotes, CTA, footer |
| `styles.css`  | Semua style, dikelompokkan per section halaman |
| `main.js`     | Efek scroll dan pointer, animasi mockup (menghormati `prefers-reduced-motion`) |
| `img/`        | Foto project dan logo (`img/logo/`: versi warna, hitam, dan latar gelap) |
| `DESIGN.md`   | Design system: warna, tipografi, komponen. Brief awal ada di `DESIGN.v1.md` |
| `docs/`       | Catatan rencana pengerjaan |

Font (Jost, Figtree) dimuat dari Google Fonts.

## Catatan

Teks, kontak, testimoni, dan foto masih placeholder (ditandai "Sample text"). Ganti dulu sebelum dirilis.

## Deploy

Cukup upload semua file ke hosting statis apa saja (GitHub Pages, Netlify, Vercel, dan sejenisnya).
