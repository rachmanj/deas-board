---
version: 1.0.0
name: Dea's Board
description: Papan tugas internal untuk Iwan dan sesi-sesi Hermes. Karakter charcoal + garis rambut, satu aksen teal, tanpa bayangan. Padat informasi, dibuka sering dari ponsel. Sumber token tunggal adalah @theme di resources/css/app.css; dokumen ini mengikat setiap perubahan antarmuka.
mode: dark-only
tokens:
  color:
    surface-base: "#0e1011"
    surface-card: "#16191b"
    surface-raised: "#1b1f22"
    hairline: "rgba(255,255,255,0.14)"
    hairline-soft: "rgba(255,255,255,0.075)"
    primary: "#e9edf0"
    secondary: "#a9b3ba"
    tertiary: "#9ba5ac"
    accent: "#14b8a6"
    accent-strong: "#2dd4bf"
    on-accent: "#0e1011"
    success: "#37d391"
    warning: "#ffa24d"
    danger: "#ff5d5d"
  radius:
    control: 6px
    card: 10px
  control-height:
    desktop: 36px
    mobile: 44px
  shadow:
    none: "none"
    primary-button: "0 1px 2px rgba(0,0,0,0.2)"
typography:
  fontFamily: "Inter, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"
  weights: "400, 500, 600, 700"
  body:
    size: 14px
    class: text-sm
    lineHeight: 1.7142857
    numeric: tabular-nums
  table-head:
    size: 11.5px
    weight: 600
    letterSpacing: 0.04em
    transform: uppercase
    color: tertiary
  prose-h2:
    size: 18px
    weight: 600
  prose-h3:
    size: 16px
    weight: 600
  prose-code:
    size: "0.875em"
    background: "rgba(27,31,34,0.8)"
    radius: control
focus:
  ring: "2px accent/60"
  offset: 1px
  offsetColor: surface-card
breakpoints:
  mobile-max: 860px
  desktop-min: 861px
---

# Dea's Board — DESIGN.md

Dokumen ini mengikat. Setiap perubahan antarmuka harus selaras dengan aturan di bawah, dan tokennya
harus berasal dari `@theme` di `resources/css/app.css` — bukan kelas warna Tailwind mentah.

## Overview

Dea's Board adalah papan tugas internal untuk **Iwan** dan **sesi-sesi Hermes** dalam konteks kerja
kantor. Aplikasinya dibuka sering dari ponsel, jadi kepadatan informasi dan target sentuh sama-sama
penting.

Karakter visualnya berasal dari craft **Plant Budget Tracker**: kanvas charcoal gelap, pemisah berupa
**garis rambut** (bukan bayangan), dan **satu aksen teal** yang menjadi satu-satunya warna aksi.
Tidak ada gradien, tidak ada emoji dekoratif, tidak ada animasi baru.

Dial yang berlaku:

| Dimensi | Nilai | Alasan |
|---|---|---|
| ENERGY | 1 | Antarmuka tenang; fokus pada daftar tugas, bukan dekorasi. |
| RHYTHM | 1 | Pola seragam (kartu, tabel, form) mengurangi beban kognitif saat beralih layar. |
| MOTION | 1 | Hampir tanpa animasi; respons instan lebih penting di jaringan dan perangkat kantor. |

**Ciri kunci:**
- Latar charcoal `#0e1011` dengan tiga tingkat permukaan yang berbeda tanpa kontras keras.
- Pemisah selalu garis rambut `rgba(255,255,255,.14)` / `.075`; bayangan hanya pada tombol aksi utama.
- Satu aksen teal `#14b8a6` untuk tombol utama, fokus, dan tautan penting. Aksen tidak diganti biru.
- Angka dan metadata memakai `tabular-nums` agar kolom tidak bergoyang.

## Colors

Peran, bukan nama warna. Nilai harus sama dengan `@theme` di `resources/css/app.css`.

| Token | Kelas | Nilai | Peran |
|---|---|---|---|
| `surface-base` | `bg-surface-base` | `#0e1011` | Latar halaman |
| `surface-card` | `bg-surface-card` | `#16191b` | Kartu, panel, baris tabel |
| `surface-raised` | `bg-surface-raised` | `#1b1f22` | Menu, popover, chip netral |
| `hairline` | `border-hairline` | `rgba(255,255,255,.14)` | Pemisah utama |
| `hairline-soft` | `border-hairline-soft` | `rgba(255,255,255,.075)` | Garis dalam tabel dan antar baris |
| `primary` | `text-primary` | `#e9edf0` | Teks utama |
| `secondary` | `text-secondary` | `#a9b3ba` | Metadata, label sekunder (batas paling redup) |
| `tertiary` | `text-tertiary` | `#9ba5ac` | Judul kolom tabel huruf besar |
| `accent` | `text-accent` / `bg-accent` | `#14b8a6` | Satu-satunya warna aksi |
| `accent-strong` | `text-accent-strong` | `#2dd4bf` | Tautan dalam teks, penanda aktif |
| `on-accent` | `text-on-accent` | `#0e1011` | Teks di atas aksen |
| `success` | `text-success` | `#37d391` | Status selesai |
| `warning` | `text-warning` | `#ffa24d` | Menunggu atau terlambat |
| `danger` | `text-danger` | `#ff5d5d` | Galat dan penolakan |

### Kontras terukur (dihitung ulang 13 Des 2026, jangan diturunkan)

| Pasangan | Rasio |
|---|---|
| `primary` di `surface-card` | **15,00:1** |
| `secondary` di `surface-card` | **8,28:1** |
| `tertiary` di `surface-card` | **7,04:1** |
| `accent` di `surface-card` | **7,10:1** |
| `accent-strong` di `surface-card` | **9,49:1** |
| `secondary` di `surface-base` | **8,94:1** |
| `danger` di `surface-card` | **5,87:1** |
| `warning` di `surface-card` | **8,85:1** |
| `success` di `surface-card` | **9,16:1** |
| `on-accent` di `accent` | **7,66:1** |

Ambang minimum teks sekunder: **6,91:1** (nilai lama `zinc-400` di `zinc-900`). Nilai PMB `#8b959c`
(5,78:1) **ditolak** dan tidak boleh dipakai kembali.

## Typography

- **Keluarga:** Inter 400/500/600/700 dari Google Fonts (`layouts/app.blade.php`), cadangan `system-ui`.
- **Isi tabel dan kartu:** 14 px (`text-sm`), line-height 1,7142857.
- **Judul kolom tabel:** 11,5 px, bobot 600, `letter-spacing: .04em`, huruf besar, warna `tertiary`,
  latar transparan, garis bawah `hairline-soft`.
- **Prosa komentar** (`.prose-board`): isi 14 px, line-height 1,75; `h2` 18 px; `h3` 16 px; `code`
  0,875 em dengan latar `rgba(27,31,34,.8)` dan radius kontrol; `pre` bergaris rambut dan bisa
  digulir mendatar; `blockquote` garis kiri 4 px aksen.
- **Angka:** `font-variant-numeric: tabular-nums` di `body` dan pada `.tabular-nums`, `time`,
  `[data-numeric]`. Kode `CLK-xx`, tanggal, umur, jumlah komentar, dan topic id ikut aturan ini.

## Layout

- Lebar isi mengikuti kontainer halaman; tidak ada grid khusus yang mengikat.
- Pemisah antar seksi memakai garis rambut, bukan jarak besar.
- Tabel: judul kolom huruf besar 11,5 px, baris dipisah `hairline-soft`, angka rata kanan dengan
  `tabular-nums`, kolom aksi memakai tombol kecil (`text-xs`) dengan `min-h-11 sm:min-h-9`.
- Form: label di atas input, galat di bawah input, satu tombol utama per form.

## Elevation & Depth

- **Tidak ada bayangan** pada permukaan, kartu, modal, atau tabel. Kedalaman dibangun dengan tiga
  tingkat warna permukaan (`base` → `card` → `raised`) dan garis rambut.
- Satu-satunya bayangan: tombol aksi utama `0 1px 2px rgba(0,0,0,.2)` (`shadow-sm`).
- Status badge: `border-radius: 999px`, `border: 1px solid hairline`, `box-shadow: none`.

## Shapes

| Elemen | Radius | Kelas |
|---|---|---|
| Input, select, textarea | **6 px** | `rounded-control` |
| Tombol (utama, sekunder, tautan bergaya tombol) | **10 px** | `rounded-card` |
| Panel (kartu, modal, blok besar) | **10 px** | `rounded-card` |
| Label status | pil penuh **999 px** (bukan token `@theme`) | `rounded-full` + `.status-badge` |

## Components

**Tombol utama** — `bg-accent/90 text-on-accent`, `hover:bg-accent`, `active:bg-accent/85`,
`disabled:opacity-60`, radius `rounded-card`, bayangan `shadow-sm`, tinggi 36 px desktop / 44 px ponsel.

**Tombol sekunder** — `border border-hairline/80 text-secondary`, `hover:bg-surface-raised/60 hover:text-primary`.
Tidak memakai aksen; aksen hanya untuk aksi utama.

**Fokus (semua kontrol)** — `focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/60
focus-visible:ring-offset-1 focus-visible:ring-offset-surface-card`. Offset 1 px, bukan 2.

**Label status** — `.status-badge`: pil penuh, garis rambut, tanpa bayangan. Warna teks membawa arti
dan **selalu disertai teks**, tidak boleh mengandalkan warna saja.

**Judul kolom tabel** — lihat Typography; latar transparan wajib.

**Prosa komentar** — `.prose-board`; tautan `--tw-prose-links: #2dd4bf` tanpa garis bawah sampai hover.

**Kontrol tinggi** — `min-height: 36px` untuk input/select/textarea/tombol di `min-width: 861px`;
`min-width: 44px; min-height: 44px` untuk tombol, `a[role=button]`, dan pagination di `max-width: 860px`.

## Do's and Don'ts

**Do**
- Ambil warna, radius, dan tinggi kontrol dari token di `@theme`; jangan tulis hex baru di Blade.
- Pertahankan `tabular-nums` pada setiap angka.
- Pakai garis rambut untuk memisah; pakai teks status, bukan hanya warna.
- Uji halaman di 1440 px dan 390 px sebelum menyerahkan.

**Don't**
- Jangan menambah gradien pada latar, tombol, atau teks.
- Jangan memakai emoji dekoratif di label, judul, atau navigasi.
- Jangan memakai em dash (—) di teks antarmuka; pakai frasa Indonesia («Belum diisi», «Tanpa sesi»).
- Jangan menambah bayangan atau animasi baru.
- Jangan mengganti aksen teal; usulan perubahan diajukan ke Iwan, bukan diterapkan langsung.
- Jangan memakai kelas warna Tailwind mentah (`zinc-*`, `teal-*`) di Blade; token yang berlaku.
- Jangan menurunkan kontras di bawah tabel terukur, terutama `secondary` (8,28:1).

## Responsive Behavior

| Rentang | Kontrol | Catatan |
|---|---|---|
| ≤ 860 px (ponsel) | tombol, tombol ikon, pagination, filter **≥ 44×44 px** | tabel bergulir mendatar, bukan dipaksa mengecil |
| ≥ 861 px (desktop) | input/tombol **36 px** tinggi | sel tabel `text-sm`, aksi `text-xs` |

Teks panjang (kode tiket, topik, memo) boleh membungkus; dilarang memotong dengan elipsis tanpa jalan
melihat nilai penuh.

## Agent Prompt Guide

Untuk agent yang membangun halaman baru di aplikasi ini:

```
Ikuti ~/deas-board/DESIGN.md. Token tunggal: @theme di resources/css/app.css.
Warna: pakai bg-surface-*, text-primary/secondary/tertiary, aksen teal #14b8a6 (bg-accent/90 + text-on-accent untuk tombol utama).
Radius: rounded-control (6px) input, rounded-card (10px) tombol+panel, rounded-full untuk badge status.
Fokus: ring-2 ring-accent/60 ring-offset-1 ring-offset-surface-card.
Tinggi: min-h-11 di ponsel, sm:min-h-9 di desktop. Semua angka: tabular-nums.
Dilarang: gradien, emoji dekoratif, em dash, bayangan tambahan, animasi baru, warna di luar token.
Bukti penyerahan: tangkapan 1440px dan 390px, tanpa overflow mendatar, kontras tidak turun.
```

## Penjaga token

```bash
python3 docs/check_design_tokens.py     # gagal bila DESIGN.md dan @theme tidak kembar
```

Skrip membandingkan 16 token (`--color-*`, `--radius-*`) antara front matter dokumen ini dan
`resources/css/app.css`. Radius pil 999 px bukan token: ia dipakai lewat kelas `rounded-full` dan
hanya dijelaskan di bagian Shapes.

Pratinjau visual: buka `docs/design-preview.html` di browser (mandiri, tanpa build).

## Riwayat format

Versi 0 dokumen ini (12 Des 2026) berupa prosa: identitas, dial, palet, tipografi, radius, tombol,
larangan, aksesibilitas. Versi 1.0.0 ini memakai format DESIGN.md (token YAML di depan + 8 bagian)
mengikuti pola `VoltAgent/awesome-design-md`, tanpa mengubah satu pun nilai visual. Pratinjau visual:
`docs/design-preview.html`.
