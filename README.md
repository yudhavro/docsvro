# Docsvro WordPress Theme

Tema dokumentasi SaaS berbahasa Indonesia yang ringan, mobile-first, dan siap SEO. Dirancang untuk memanfaatkan struktur standar WordPress (post, category) tanpa ketergantungan plugin tambahan.

## Fitur Utama

- **Struktur dokumentasi**: Navigasi kategori, breadcrumb, dan table of contents otomatis untuk artikel.
- **SEO dasar**: Meta description, canonical URL, Open Graph, dan schema Article + Breadcrumb.
- **Responsif & aksesibel**: Layout fleksibel dengan dukungan keyboard/ARIA.
- **Performa**: Aset minimal, emoji disable, dan sticky header ringan.
- **UX penulisan**: Heading otomatis diberi anchor, tombol salin kode, dan sidebar konten.

## Persyaratan

- WordPress 6.0 atau lebih baru
- PHP 7.4 atau lebih baru

## Instalasi

1. Salin folder tema ini ke `wp-content/themes/docsvrotheme` pada instalasi WordPress Anda.
2. Masuk ke dashboard WordPress, buka **Appearance → Themes**.
3. Aktifkan tema "Docsvro".

## Pengembangan

- CSS utama berada di `style.css` dengan variabel dan breakpoint mobile.
- Fungsionalitas tema berada di `functions.php`.
- JavaScript tambahan berada di `assets/js/main.js`.

### Menjalankan Style Lint (opsional)

Tidak ada tooling build yang wajib. Jika ingin menambahkan linting / build step, gunakan Node.js atau tooling favorit, lalu perbarui README sesuai kebutuhan.

## Struktur Direktori

```
├── 404.php
├── archive.php
├── assets/
│   └── js/
│       └── main.js
├── category.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── single.php
├── style.css
└── README.md
```

## Keamanan & SEO

- Semua file PHP dilindungi dengan `defined( 'ABSPATH' )` guard.
- Output data memanfaatkan fungsi esc_* WordPress.
- Breadcrumb & JSON-LD mengikuti rekomendasi Google.

## Kontribusi

1. Fork repository ini.
2. Buat branch fitur: `git checkout -b feature/nama-fitur`.
3. Commit perubahan dan kirim pull request.
4. Sertakan deskripsi jelas serta, jika perlu, langkah uji.

## Lisensi

Tema dirilis di bawah lisensi [GPL v2](LICENSE) sesuai ketentuan WordPress.
