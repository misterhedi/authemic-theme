# Authemic Theme

Tema WordPress khusus untuk **jualan tema & plugin**. Modern, bersih, kompatibel dengan plugin Authemic (Duitku, WhatsApp, SEO, Mobile).

- **Pemilik:** Mas Hedi  
- **Website:** https://authemic.com  
- **Lisensi:** GPL v2+. Hak cipta & atribusi pencipta (Mas Hedi) tetap berlaku.

## Fitur

- **Custom Post Type "Produk"** — Kelola tema & plugin dengan meta: tipe (tema/plugin), harga, URL demo, URL beli.
- **Beranda:** Hero, section Tema & Plugin (grid produk), Keunggulan, CTA.
- **Theme Customizer:** Hero, CTA, Footer, Info Kontak, Lisensi & Kredit, Warna (preset Indigo/Violet, Emerald, Slate Blue, Rose, Kustom).
- **Template:** Halaman Kontak, Halaman Lisensi.
- **Layout artikel:** Sticky menu kiri + konten + sidebar kanan (slot iklan + artikel terkait).
- **Header:** Warna mengikuti tema (preset Indigo, Emerald, Slate, Rose, Kustom).
- **Shortcode `[authemic_promo]`** untuk blok promo di sidebar artikel.
- **Responsif:** Mobile-first, menu hamburger.
- **Reveal on scroll:** Elemen fade-in saat masuk viewport.
- **Plugin compatibility:** Bekerja dengan ISPConnect Duitku, WhatsApp, ISP SEO, ISP Mobile (authemic.com).

## Instalasi

1. Upload folder `authemic-theme` ke `wp-content/themes/`.
2. Aktifkan tema di **Tampilan → Tema**.
3. Atur **Tampilan → Kustomisasi** (Hero, CTA, Footer, Kontak, Lisensi, Warna).
4. Tambah produk di **Tema & Plugin** (post type Produk).
5. Set halaman statis: **Pengaturan → Membaca** → Halaman beranda pilih halaman beranda; pos untuk halaman blog (opsional).

## Shortcode `[authemic_promo]` (Sidebar Artikel)

Shortcode untuk menampilkan **blok promo tema/plugin** di sidebar halaman artikel. Bisa dipakai di **Tampilan → Kustomisasi → Sidebar Artikel (Single Post)** pada field "Slot Iklan / Promo (HTML)".

### Cara pakai

1. Buka **Tampilan → Kustomisasi → Sidebar Artikel (Single Post)**.
2. Di "Slot Iklan / Promo (HTML)", isi salah satu:
   - **Shortcode:** `[authemic_promo]` atau dengan atribut (lihat di bawah).
   - **HTML bebas:** teks, link, gambar sesuai kebutuhan.

### Atribut shortcode

| Atribut | Deskripsi | Contoh |
|--------|-----------|--------|
| `title` | Judul blok promo | `title="Authemic Theme"` |
| `desc` | Deskripsi singkat | `desc="Tema WordPress untuk jualan tema & plugin."` |
| `url` | Link tujuan (halaman produk / beli) | `url="https://authemic.com"` |
| `button` | Teks tombol | `button="Beli Sekarang"` |
| `image` | URL gambar (opsional) | `image="https://..../screenshot.png"` |

### Contoh

**Minimal (pakai default):**
```
[authemic_promo]
```

**Lengkap:**
```
[authemic_promo title="Authemic Theme" desc="Tema WordPress profesional untuk jualan tema & plugin. Update gratis, dokumentasi lengkap." url="https://authemic.com" button="Lihat Produk"]
```

**Dengan gambar:**
```
[authemic_promo title="Tema Bisnis" url="https://authemic.com/produk/tema-bisnis" button="Detail" image="https://yoursite.com/wp-content/uploads/screenshot.png"]
```

Blok promo hanya tampil di **halaman artikel (single post)**; beranda dan halaman lain tidak menampilkan sidebar ini.

## Halaman yang Disarankan

- **Beranda** — Gunakan sebagai front page.
- **Kontak** — Pilih template "Halaman Kontak".
- **Lisensi** — Pilih template "Halaman Lisensi", slug bisa `license` agar URL seperti authemic.com/license.

## Screenshot

Tambahkan `screenshot.png` (1200×900 px) di folder tema untuk tampil di pemilih tema.

## Lisensi

GPL v2 atau lebih baru. Hak cipta (c) Mas Hedi. Authemic Theme by Mas Hedi. https://authemic.com
