# Dea's Board — Panduan Desain

Dokumen ini mengikat. Setiap perubahan antarmuka harus selaras dengan aturan di bawah.

## Identitas

**Dea's Board** adalah papan tugas internal untuk **Iwan** dan sesi-sesi **Hermes**, dalam konteks kerja kantor. Aplikasi dibuka sering dari **ponsel**; layout dan target sentuh harus nyaman di layar kecil.

## Dial

| Dimensi | Nilai | Alasan |
|---------|-------|--------|
| **ENERGY** | 1 | Antarmuka tenang agar fokus pada daftar tugas, bukan dekorasi. |
| **RHYTHM** | 1 | Pola visual seragam (kartu, tabel, form) mengurangi beban kognitif saat beralih layar. |
| **MOTION** | 1 | Hampir tanpa animasi; respons instan lebih penting di jaringan dan perangkat kantor. |

## Palet

Warna diambil dari craft **Plant Budget Tracker** (charcoal + garis rambut), dengan **aksen teal dipertahankan**. Semua nilai didefinisikan sebagai token di `resources/css/app.css` (`@theme`); kelas warna Tailwind mentah (`zinc-*`, `teal-*`) tidak dipakai lagi di Blade.

| Token | Kelas | Nilai | Alasan |
|-------|-------|-------|--------|
| Latar | `bg-surface-base` | `#0e1011` | Charcoal gelap; tidak memantulkan cahaya berlebihan di layar HP. |
| Permukaan | `bg-surface-card` | `#16191b` | Kartu dan panel terpisah dari latar tanpa kontras keras. |
| Permukaan naik | `bg-surface-raised` | `#1b1f22` | Elemen mengambang (menu, popover) sedikit lebih terang dari kartu. |
| Garis | `border-hairline` | `rgba(255,255,255,.14)` | Pemisah utama; menggantikan bayangan. |
| Garis halus | `border-hairline-soft` | `rgba(255,255,255,.075)` | Garis dalam tabel dan antar baris daftar. |
| Teks utama | `text-primary` | `#e9edf0` | Baca nyaman di permukaan gelap. |
| Teks kedua | `text-secondary` | `#a9b3ba` | Metadata dan label sekunder; **tidak boleh lebih redup** dari ini (kontras **8,28:1** terhadap permukaan). |
| Teks ketiga | `text-tertiary` | `#9ba5ac` | Hanya untuk judul kolom tabel huruf besar (kontras **7,04:1**). Nilai PMB `#8b959c` (5,78:1) **ditolak**. |
| Aksen | `text-accent` / `bg-accent` | `#14b8a6` | Satu-satunya warna aksi (tombol utama, fokus, tautan penting). Aksen tidak diganti biru. |
| Aksen terang | `text-accent-strong` | `#2dd4bf` | Tautan dalam teks dan penanda aktif (kontras 9,49:1). |
| Sukses | `text-success` | `#37d391` | Status selesai. |
| Peringatan | `text-warning` | `#ffa24d` | Status menunggu atau terlambat. |
| Bahaya | `text-danger` | `#ff5d5d` | Galat dan penolakan. |

### Kontras terukur (jangan diturunkan)

| Pasangan | Rasio |
|----------|-------|
| Teks kedua `#a9b3ba` di permukaan `#16191b` | **8,28:1** |
| Judul kolom `#9ba5ac` di permukaan `#16191b` | **7,04:1** |
| Teks utama `#e9edf0` di permukaan `#16191b` | **15,00:1** |
| Aksen `#14b8a6` di permukaan `#16191b` | **7,10:1** |
| Aksen terang `#2dd4bf` di permukaan `#16191b` | **9,49:1** |

Ambang minimum teks sekunder: **6,91:1** (nilai lama `zinc-400` di `zinc-900`). Palet charcoal menaikkannya ke 8,28:1.

## Tipografi

- **Keluarga:** **Inter** (400, 500, 600, 700) dimuat dari Google Fonts di layout; cadangan `system-ui`, `-apple-system`, `Segoe UI`, `Roboto`, `sans-serif`.
- **Angka:** semua angka dan metadata (kode `CLK-xx`, tanggal, umur, jumlah komentar, topic id, hitungan strip Done) memakai `font-variant-numeric: tabular-nums` agar kolom tidak bergoyang.
- **Ukuran isi tabel dan kartu:** **14 piksel** (`text-sm`); alasan: kepadatan informasi tugas tanpa mengorbankan keterbacaan di HP.
- **Judul kolom tabel:** **11,5 piksel**, huruf besar, bobot 600, `letter-spacing: .04em`, warna `text-tertiary`, latar transparan.

## Radius

- **Input, select, textarea:** **6 piksel** (`rounded-control`).
- **Tombol** (aksi utama, sekunder, tautan bergaya tombol): **10 piksel** (`rounded-card`).
- **Panel** (kartu, modal, blok besar): **10 piksel** (`rounded-card`).
- **Label status:** pil penuh (`border-radius: 999px`).

## Tombol dan kontrol

- **Tinggi kontrol desktop:** **36 piksel** (input dan tombol). Diukur di produksi pada `/`, `/tasks`, `/tasks/create`.
- **Tinggi kontrol ponsel (≤860px):** **44 piksel** minimum untuk tombol, tombol ikon, pagination, dan kontrol filter.
- **Bayangan:** **tidak ada**, kecuali tombol aksi utama (`shadow-sm`). Pemisah memakai garis rambut.
- **Fokus:** `focus-visible:ring-2 focus-visible:ring-teal-500/60` dengan `ring-offset-1` (bukan 2).

## Larangan mengikat

1. **Tidak ada gradien** pada latar, tombol, atau teks.
2. **Tidak ada emoji dekoratif** di label, judul, atau navigasi.
3. **Tidak ada karakter em dash (—)** di teks antarmuka; gunakan frasa bahasa Indonesia (mis. «Belum diisi», «Tanpa sesi»).
4. **Tidak ada bayangan berlebih** dan tidak ada animasi baru.
5. **Aksen tetap teal.** Usulan mengganti aksen diajukan ke Iwan, bukan diterapkan langsung.

## Aksesibilitas

- **Input, select, textarea,** dan target sentuh selain tombol desktop: minimal **44 piksel** tinggi (`min-h-11`) di layar kecil.
- **Tombol:** 44px di layar kecil (≤860px), 36px di desktop.
- **Cincin fokus** `teal-500` harus terlihat jelas (`focus-visible:ring-2` pada teal).
- **Kontras teks normal** minimal **4,5:1**; teks sekunder **6,91:1** sesuai tabel di atas.
