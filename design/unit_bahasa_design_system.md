---
name: "Unit Bahasa — Portal Akademik"
description: "Sistem desain institusional modern untuk Portal Resmi Unit Bahasa Perguruan Tinggi dengan fokus pada kejelasan jadwal tes, transparansi tarif, dan keterbacaan akademik."
---

## Overview

Portal Resmi Unit Bahasa Perguruan Tinggi dirancang dengan gaya **Corporate / Modern Institutional Education** yang bersih, terstruktur, dan berwibawa. Antarmuka menggunakan Bahasa Indonesia formal-akademik yang ramah pengguna, melayani mahasiswa, dosen, masyarakat umum, serta pengelola administrasi Unit Bahasa.

Hierarki visual bertumpu pada ruang bernapas yang lega, tipografi tegas untuk judul, angka tabular yang presisi untuk nominal Rupiah dan kuota, serta pemisahan konten yang jelas melalui kartu putih di atas latar lembut.

## Colors

Palet warna berakar pada **Academic Deep Navy** (`#0F294A`) sebagai warna institusional utama, dipadukan dengan **Teal** (`#0D9488`) untuk penanda status aktif/buka dan layanan bahasa, serta **Warm Amber** (`#D97706`) untuk sorotan unggulan dan ajakan bertindak penting. Seluruh teks menggunakan kontras tinggi di atas permukaan putih dan slate lembut.

- **Primary (`#0F294A`):** Warna identitas utama untuk header, tombol primer, sidebar admin, dan tautan navigasi aktif.
- **Secondary / Teal (`#0D9488`):** Aksen layanan bahasa dan penanda status "Buka". Untuk teks putih di atas latar teal penuh, gunakan `secondary-dark` (`#006A61`). Untuk badge lembut, gunakan `teal-container` dengan `on-teal-container`.
- **Highlight / Amber (`#D97706`):** Penanda khusus untuk program unggulan, info penting, dan CTA sekunder berprioritas tinggi.
- **Surface & Text:** Latar halaman `#F8FAFC` (`surface`), kartu `#FFFFFF` (`surface-card`), garis tepi halus `#E2E8F0` (`outline`), teks utama `#0F172A` (`on-surface`), dan teks metadata `#475569` (`on-surface-muted`).

```yaml
colors:
  primary: "#0F294A"
  on-primary: "#FFFFFF"
  primary-container: "#EBF1FF"
  on-primary-container: "#001B3B"
  primary-hover: "#183152"
  teal: "#0D9488"
  on-teal: "#00201D"
  secondary-dark: "#006A61"
  on-secondary-dark: "#FFFFFF"
  teal-container: "#E6FAF7"
  on-teal-container: "#003732"
  amber: "#D97706"
  on-amber: "#0F172A"
  amber-container: "#FFEDE3"
  on-amber-container: "#4D2600"
  surface: "#F8FAFC"
  surface-card: "#FFFFFF"
  surface-subtle: "#F1F5F9"
  on-surface: "#0F172A"
  on-surface-muted: "#475569"
  outline: "#E2E8F0"
  outline-strong: "#CBD5E1"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
  success: "#006A61"
  on-success: "#FFFFFF"
  warning: "#B56100"
  on-warning: "#060606"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** untuk seluruh judul dan penekanan struktural dengan **Inter** untuk teks isi, label tabel, dan nominal tarif. Seluruh angka harga (Rupiah), tanggal, jam, dan sisa kuota wajib menggunakan `tabular-nums` agar kolom tabel dan perbandingan tarif sejajar sempurna.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.4px
```

## Layout & Spacing

Pada layar **Desktop (1366px)**, tata letak menggunakan container utama `max-w-[1240px]` yang terpusat dengan grid 12 kolom, jarak antar kolom `24px` (`gutter-lg`), dan margin halaman `32px`. Pada layar **Mobile (360px)**, seluruh tata letak menyusut menjadi 1 kolom penuh dengan margin `16px` (`gutter-md`), navigasi beralih ke menu hamburger, dan tabel jadwal tes berubah menjadi daftar kartu bertumpuk tanpa scroll horizontal.

Skala spasi mengikuti kelipatan 4px dan 8px secara ketat untuk menjaga ritme vertikal antar seksi dan keselarasan komponen.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-mobile: 40px
  page-margin: 32px
```

## Elevation & Depth

Hierarki kedalaman menggunakan pendekatan **Low-Contrast Outlines & Subtle Ambient Elevation**:
- Permukaan kartu putih (`#FFFFFF`) dipisahkan dari latar `#F8FAFC` menggunakan garis tepi halus `1px solid #E2E8F0` (`border-outline`) dan bayangan sangat tipis (`shadow-sm`).
- Elemen interaktif seperti kartu jadwal saat di-hover naik tipis dengan transisi halus dan perubahan warna border menjadi `#CBD5E1`.
- Tidak menggunakan efek glassmorphism atau blur berlebihan; header sticky menggunakan latar putih solid dengan garis tepi bawah yang bersih.

## Shapes

Sudut membulat dirancang moderat dan profesional—cukup ramah untuk portal kampus modern namun tetap tegas secara institusional. Kartu konten menggunakan radius `12px` (`md`), tombol dan input menggunakan radius `8px` (`DEFAULT`), dan badge status menggunakan bentuk kapsul penuh (`full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, tenang, dan fungsional. Perubahan status tombol dan hover kartu merespons dalam `150ms`, sementara panel drawer atau modal masuk dalam `250ms` dengan kurva deselerasi. Hormati `prefers-reduced-motion` dan hindari animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Formal-akademik, informatif, transparan, dan mudah dipahami oleh sivitas akademika maupun pendaftar umum.
- **Kapitalisasi:** Sentence case untuk isi dan keterangan; Title Case untuk judul halaman, nama program, dan menu navigasi.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas dan spesifik hasil, seperti *"Lihat Jadwal Tes & Tarif"*, *"Daftar Sekarang"*, *"Lihat Detail"*, *"Tambah Jadwal Tes"*.
- **Format Angka & Tanggal:** Nominal tarif selalu diawali `Rp ` dengan pemisah ribuan titik (contoh: `Rp 75.000`, `Rp 150.000`). Format tanggal menggunakan gaya Indonesia lengkap (contoh: `Senin, 12 Januari 2027` atau `12 Jan 2027`) dan waktu dalam `WIB` (contoh: `08.30 – 11.00 WIB`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
