# Aplikasi Mini Kredit (Laravel + MySQL)

Aplikasi sederhana untuk membuat kontrak kredit, auto-generate jadwal angsuran bulanan, melihat daftar kontrak, dan menandai pelunasan per angsuran. Perhitungan **bunga otomatis** mengikuti flowchart:

-   Tenor ≤ **12** bulan → **12%/thn**
-   **>12** & ≤ **24** bulan → **14%/thn**
-   **>24** bulan → **16,5%/thn**

Jadwal jatuh tempo berikutnya dibuat otomatis tiap bulan dari tanggal jatuh tempo pertama.

> Catatan: fitur **denda** (penalty) sengaja **ditahan** sesuai arahan—tidak aktif di aplikasi saat ini. Query analitik untuk denda tetap tersedia (lihat “Nomor 3” di bawah).

---

## 1) Prasyarat

-   PHP **8.1+**
-   Composer
-   MySQL/MariaDB
-   Ekstra: Node **tidak wajib** (Tailwind pakai CDN).

---

## 2) Instalasi Cepat

```bash
git clone <repo-kamu>
cd <folder-repo>

composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` untuk koneksi DB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_kredit
DB_USERNAME=root
DB_PASSWORD=secret

APP_TIMEZONE=Asia/Jakarta
```

Migrasi DB:

```bash
php artisan migrate
```

Jalankan:

```bash
php artisan serve
```

Buka: http://localhost:8000

---

## 3) Fitur Utama

-   **Buat Kontrak**: isi `No Kontrak`, `Nama Klien`, `OTR`, `DP%`, `Tenor`, `Tanggal Jatuh Tempo Pertama`.
    -   Bunga / tahun **ditentukan otomatis** dari tenor (lihat flowchart).
    -   Jadwal angsuran **dibuat otomatis** untuk seluruh tenor (pakai `addMonthsNoOverflow` agar konsisten di bulan 28–31).
-   **Daftar Kontrak** (`/`): tabel ringkas semua kontrak.
    -   Kolom _progress_ (X/Y) dan **status**:
        -   **Lunas** jika **semua** angsuran sudah ditandai lunas
        -   **Berjalan** jika masih ada angsuran belum lunas
-   **Detail Kontrak** (`/kontrak/{kontrak_no}`): ringkasan + tabel jadwal.
    -   Tombol **“Tandai Lunas / Batal Lunas”** per baris angsuran.

---

## 4) Skema Tabel (ringkas)

### `kontrak`

| kolom              | tipe            | keterangan                           |
| ------------------ | --------------- | ------------------------------------ |
| id                 | bigint          |                                      |
| kontrak_no         | string (unique) | nomor kontrak                        |
| client_name        | string          | nama klien                           |
| otr                | bigint          | harga OTR                            |
| dp_percent         | int             | persen DP                            |
| tenor_month        | int             | tenor (bulan)                        |
| flat_rate_year     | decimal(5,2)    | **ditentukan otomatis** (12/14/16.5) |
| down_payment       | bigint          | DP rupiah                            |
| pokok_pembiayaan   | bigint          | OTR − DP                             |
| angsuran_per_bulan | bigint          | (pokok + bunga) / tenor              |
| start_date         | date            | jatuh tempo pertama                  |
| timestamps         |                 |                                      |

### `jadwal_angsurans`

| kolom               | tipe               | keterangan                 |
| ------------------- | ------------------ | -------------------------- |
| id                  | bigint             |                            |
| kontrak_no          | string             | FK ke `kontrak.kontrak_no` |
| angsuran_ke         | int                | urutan                     |
| angsuran_per_bulan  | bigint             | nominal                    |
| tanggal_jatuh_tempo | date               | due date                   |
| is_paid             | boolean            | default false              |
| paid_at             | timestamp nullable | waktu pelunasan            |
| timestamps          |                    |                            |

---

## 5) Rute

```php
GET   /                         -> KontrakController@index    // daftar kontrak
GET   /kontrak/create           -> KontrakController@create   // form buat
POST  /kontrak                  -> KontrakController@store    // simpan + generate jadwal
GET   /kontrak/{kontrak_no}     -> KontrakController@show     // detail & jadwal
POST  /kontrak/{no}/angsuran/{id}/toggle -> KontrakController@toggleAngsuran // tandai lunas
```

---

## 6) UI/UX

-   **Tailwind CDN**, **Alpine.js** untuk preview kalkulasi real-time.
-   **Komponen Blade layout**:  
    `resources/views/components/layouts/app.blade.php`  
    (Gunakan `<x-layouts.app> ... </x-layouts.app>` di setiap halaman.)
-   **Sticky footer**: `body` pakai `min-h-screen flex flex-col`, `main` `flex-1`, `footer` `mt-auto`.
-   **Breadcrumb & Tombol Kembali** (fallback ke index jika previous sama dengan current).

---

## 7) Logika Perhitungan

-   **Bunga flat** (sesuai flowchart):
    ```php
    if (tenor <= 12)  rate = 12.0;
    elseif (tenor <= 24) rate = 14.0;
    else               rate = 16.5;
    ```
-   **DP** = `OTR × (dp_percent/100)`
-   **Pokok** = `OTR − DP`
-   **Total Bunga** = `Pokok × rate × (tenor/12)`
-   **Angsuran/Bulan** = `(Pokok + Total Bunga) / tenor`

---

## 8) Query Soal (untuk laporan)

### Nomor 2 — Total angsuran jatuh tempo s.d. 14-08-2024 (per kontrak)

```sql
SELECT
  k.kontrak_no,
  k.client_name,
  SUM(j.angsuran_per_bulan) AS total_angsuran_jatuh_tempo
FROM kontrak k
JOIN jadwal_angsurans j ON j.kontrak_no = k.kontrak_no
WHERE k.kontrak_no = 'AGR00001'
  AND j.tanggal_jatuh_tempo <= '2024-08-14'
GROUP BY k.kontrak_no, k.client_name;
```

### Nomor 3 — Keterlambatan & denda 0,1%/hari (Juni–Juli 2024)

(Output kolom: **KONTRAK NO, CLIENT NAME, INSTALLMENT NO, HARI KETERLAMBATAN, TOTAL DENDA**)

```sql
SELECT
  k.kontrak_no                                   AS `KONTRAK NO`,
  k.client_name                                  AS `CLIENT NAME`,
  j.angsuran_ke                                  AS `INSTALLMENT NO`,
  GREATEST(DATEDIFF('2024-08-14', j.tanggal_jatuh_tempo), 0)
                                                 AS `HARI KETERLAMBATAN`,
  ROUND(j.angsuran_per_bulan * 0.001 *
        GREATEST(DATEDIFF('2024-08-14', j.tanggal_jatuh_tempo), 0), 0)
                                                 AS `TOTAL DENDA`
FROM kontrak k
JOIN jadwal_angsurans j ON j.kontrak_no = k.kontrak_no
WHERE k.kontrak_no = 'AGR00001'
  AND j.tanggal_jatuh_tempo BETWEEN '2024-06-01' AND '2024-07-31'
ORDER BY j.angsuran_ke;
```

---

## 9) Troubleshooting

-   **Component `[layouts.app]` tidak ditemukan**  
    Pastikan file berada di: `resources/views/components/layouts/app.blade.php` dan dipanggil dengan `<x-layouts.app>...</x-layouts.app>`.  
    Bersihkan cache: `php artisan view:clear && php artisan cache:clear`.

-   **“Undefined constant dp_percent”**  
    Itu variabel **Alpine**, jangan dipanggil dengan `{{ }}` (Blade). Pakai `x-text="dp_percent"` atau `(<span x-text="dp_percent"></span>%)`.

-   **Footer naik kalau konten pendek**  
    Pastikan `<body class="min-h-screen flex flex-col">`, `<main class="flex-1">`, `<footer class="mt-auto">`.

-   **“Call to undefined method KontrakController::show()”**  
    Pastikan ada method `show()` & rute `Route::get('/kontrak/{kontrak_no}', [KontrakController::class,'show'])->name('kontrak.show');`.

---

## 10) Roadmap (opsional)

-   (Ditahan) Fitur **denda** terintegrasi UI.
-   Export CSV/PDF jadwal.
-   Mode perhitungan **efektif** (bukan flat).
-   Form pembayaran nominal (parsial) + bukti bayar.

---

## Lisensi

Free to use for internal/demo purposes. Kredit ke BASS Training Center & Consultant (Zaza) untuk study case.
