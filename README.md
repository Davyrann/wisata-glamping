# Atara Glamping: Aplikasi Wisata Glamping (Kelas B)

Aplikasi web fullstack penyedia wisata Glamping (Glamour Camping) untuk Project UAS Pemrograman Web (Kelas B). Pengguna dapat menelusuri katalog kamar glamping, melakukan reservasi multi-unit dengan validasi stok real-time, mensimulasikan pembayaran QRIS sandbox, memeriksa status booking & kartu digital QR tanpa login, hingga mengajukan pembatalan berasuransi. Staff dan Admin mengelola operasional check-in/check-out, persetujuan pembatalan, inventori kamar, artikel edukasi, akun pengguna, serta audit trail.

- **URL Live Deployment (Railway):** `https://wisata-glamping-production.up.railway.app/`
- **Spesifikasi Utama:** [PRD.md](PRD.md)
- **Pembagian Kerja & RACI Matrix:** [docs/pembagian_kerja_kelompok.md](docs/pembagian_kerja_kelompok.md)
- **Diagram State Machine (Obsidian Canvas):** [docs/state_machine.canvas](docs/state_machine.canvas)

---

## Anggota Kelompok & Pembagian Kerja

| No | Nama | NIM | Akun GitHub | Peran & Fokus Utama |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Muhammad Dava Syahputra** | `K3524058` | `@Davyrann` | Project Lead, Skema DB, Core Booking Engine, Landing Page, Deployment Railway & QA |
| 2 | **Fatih Nur Faiq** | `K3524052` | `@fatih-faiq` | Guest Experience & Frontend Dashboard Tamu (Riwayat Booking, Kartu Digital QR, Sandbox Bayar, Profil) |
| 3 | **Ghali Shiddiq Fatullah** | `K3524054` | `@ghaliishiddiq12` | Backend & Operations Specialist (Dashboard Staff, Check-in/Out, Pembatalan, CRUD Kamar & Artikel) |
| 4 | **Muhammad Raihan Faza** | `K3524060` | `@raihan-23-git` | Admin Module & Content (Manajemen Akun RBAC, Audit Trail Activity Logs, Checklist Persiapan, UI Login) |

Rincian jobdesk per anggota dan matriks tanggung jawab (RACI) tersedia lengkap di [docs/pembagian_kerja_kelompok.md](docs/pembagian_kerja_kelompok.md).

---

## Akun Demo Wajib

Seluruh akun demo dibuat otomatis melalui `DatabaseSeeder`:

| Peran | Email | Password | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@demo.test` | `Admin#2026` | Panel Admin, Manajemen Akun RBAC, Audit Trail, dan Supervisi Penuh Operasional Staff |
| **Staff** | `staff@demo.test` | `Staff#2026` | Dashboard Operasional, Check-in/Check-out (Reguler & Demo Instan), Pembatalan, CRUD Kamar & Artikel |
| **User** | `user@demo.test` | `User#2026` | Katalog Kamar, Reservasi Multi-unit, Sandbox QRIS, Kartu Digital QR, Pengajuan Batal, Profil |

> **Mode Demo Presentasi:**
> - **Pembayaran Sandbox:** Klik **"Simulasikan Bayar Berhasil"** atau **"Batalkan Pesanan"** pada menu Pembayaran User.
> - **Verifikasi Check-in/Check-out Instan:** Pada menu **Check-in / Check-out** di panel Staff, tersedia tombol **"Demo Check-in Instan"** (melewati batas tanggal & pukul 14.00 WIB) dan **"Demo Check-out Instan"** (otomatis menandai seluruh 3 checklist serah terima lengkap) selain tombol reguler.

---

## Fitur Utama & Aturan Bisnis

1. **Katalog & Reservasi Multi-unit (User):**
   - Pilihan tipe kamar glamping sinkron langsung dari database (`rooms`) dengan jumlah unit (`quantity`) dan validasi stok real-time per rentang tanggal (`check_in_date` s/d `check_out_date`) menggunakan `DB::transaction()` dan `lockForUpdate()`.
   - Durasi sewa dihitung per malam (Check-in 14.00 WIB, Check-out 12.00 WIB).
   - Formula biaya: `Total Bayar = (Tarif Kamar x Jumlah Malam x Jumlah Unit) + Premi Asuransi (Rp 25.000 opsional)`.
2. **Asuransi & Refund Pembatalan (Sebelum Check-in):**
   - **Dengan Asuransi (> 3 hari sebelum check-in):** Refund **100%** biaya sewa kamar (premi Rp 25.000 hangus).
   - **Dengan Asuransi (<= 3 hari sebelum check-in):** Refund **50%** biaya sewa kamar (premi Rp 25.000 hangus).
   - **Tanpa Asuransi:** Refund **0%** biaya sewa.
3. **Halaman Publik Cek Reservasi & Kartu Digital:**
   - Cek status booking tanpa login di `/cek-reservasi` menggunakan Kode Booking + Email atau Nomor Telepon, menampilkan kartu digital QR dummy dan ringkasan serah terima.
4. **Operasional Staff & Supervisi Admin:**
   - Dashboard metrik & performa 6 bulan (tren sewa, rasio pembatalan, okupansi unit), persetujuan/penolakan pembatalan dengan `admin_note`, verifikasi check-in/out dengan 3 checklist kondisi kamar, CRUD inventori kamar & artikel edukasi, manajemen akun RBAC, serta pencatatan otomatis `activity_logs`.

---

## Alur Proses Bisnis (State Machine Reservasi)

```mermaid
stateDiagram-v2
    [*] --> unpaid : User Buat Reservasi

    unpaid --> cancelled : Batalkan di Sandbox
    unpaid --> confirmed : Simulasikan Bayar Berhasil

    confirmed --> cancellation_requested : User Ajukan Batal (Sebelum Check-in)

    cancellation_requested --> confirmed : Staff Reject (Booking Aktif)
    cancellation_requested --> cancelled : Staff Approve (Stok Rilis, Catat Refund)

    confirmed --> checked_in : Staff Check-in (Reguler / Demo Instan)
    checked_in --> completed : Staff Check-out + Checklist (Reguler / Demo Instan)

    cancelled --> [*]
    completed --> [*]
```

---

## Desain Database (ERD 6 Tabel Inti)

```mermaid
erDiagram
    users ||--o{ bookings : "memiliki"
    users ||--o{ cancellation_requests : "mengajukan"
    users ||--o{ cancellation_requests : "meninjau (reviewed_by)"
    users ||--o{ articles : "menulis (author_id)"
    users ||--o{ activity_logs : "melakukan"
    rooms ||--o{ bookings : "dipesan_pada"
    bookings ||--o{ cancellation_requests : "memiliki"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string phone
        string role
        timestamp created_at
        timestamp updated_at
    }

    rooms {
        bigint id PK
        string name
        string category
        text description
        decimal price_per_night
        int total_stock
        string image_path
        timestamp created_at
        timestamp updated_at
    }

    bookings {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint room_id FK
        string guest_name
        string guest_email
        string guest_phone
        date check_in_date
        date check_out_date
        int duration_nights
        int quantity
        decimal room_price
        boolean has_insurance
        decimal insurance_fee
        decimal total_amount
        string status
        timestamp check_in_at
        timestamp check_out_at
        json handover_checklist
        timestamp created_at
        timestamp updated_at
    }

    cancellation_requests {
        bigint id PK
        bigint booking_id FK
        bigint user_id FK
        text reason
        tinyint refund_percentage
        decimal refund_amount
        string status
        text admin_note
        bigint reviewed_by FK
        timestamp reviewed_at
        timestamp created_at
        timestamp updated_at
    }

    articles {
        bigint id PK
        string title
        string slug UK
        text content
        string thumbnail_path
        bigint author_id FK
        timestamp created_at
        timestamp updated_at
    }

    activity_logs {
        bigint id PK
        bigint user_id FK
        string action
        text description
        string ip_address
        timestamp created_at
    }
```

---

## Penerapan Teknologi & Pemanfaatan AI

### Stack Teknologi
- **Backend:** PHP 8.4, Laravel 13 (`laravel/framework ^13.17`)
- **Frontend:** Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 8 (Mobile-First, Clean UI)
- **Database:** SQLite (pengembangan lokal & pengujian otomatis) / PostgreSQL (produksi Railway via `pdo_pgsql`)
- **Testing & Code Quality:** Pest 5 (`pestphp/pest`), Laravel Pint (`laravel/pint`), Strict Types + PHPDoc
- **Deployment:** Railway dengan Nixpacks ([railway.json](railway.json) dan [nixpacks.toml](nixpacks.toml))

### Pemanfaatan AI dalam Workflow Pengembangan
Pengembangan memanfaatkan AI coding assistant yang terintegrasi dengan **Laravel Boost MCP** secara terkendali:
- **Eksplorasi & Review Arsitektur:** Memastikan konsistensi rute, skema migrasi 6 tabel, dan isolasi RBAC antar peran (`user`, `staff`, `admin`).
- **Pencegahan Bug & Concurrency:** Membantu memverifikasi logika validasi stok bertumpukan (`lockForUpdate`), kalkulasi refund asuransi, dan penulisan skenario Pest Feature Test untuk seluruh jalur krusial.
- **Standar UI & Aksesibilitas:** Menerapkan panduan mobile-first, kontras warna WCAG AA, navigasi keyboard, dan menghilangkan pola antarmuka generik (*anti-slop*).
- **Verifikasi Wajib:** Setiap perubahan kode tetap diverifikasi melalui `php artisan test --compact`, `vendor/bin/pint`, dan `npm run build`.

---

## Instalasi & Menjalankan Lokal

```bash
# 1. Clone repository dan masuk ke direktori proyek
git clone <url-repository>
cd wisata-glamping

# 2. Instal dependensi, buat .env, generate key, migrasi, dan build aset
composer run setup

# 3. Seed akun demo wajib, katalog kamar, dan artikel edukasi
php artisan db:seed

# 4. Buat symlink storage untuk upload foto kamar & thumbnail artikel
php artisan storage:link

# 5. Jalankan server lokal (Laravel + Queue + Vite)
composer run dev
```

### Pengujian & Formatter

```bash
# Menjalankan seluruh automated test suite (Pest)
php artisan test --compact

# Memformat kode PHP sesuai standar Laravel Pint
vendor/bin/pint --dirty --format agent

# Build aset frontend produksi
npm run build
```

---

## Deployment ke Railway

Konfigurasi produksi telah disiapkan pada [railway.json](railway.json) dan [nixpacks.toml](nixpacks.toml) untuk PHP 8.4 + Node.js 22:
1. Hubungkan repository GitHub ke proyek Railway dan tambahkan layanan PostgreSQL.
2. Atur environment variables (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, serta kredensial `DB_*` dari PostgreSQL Railway).
3. Saat deploy berjalan, `startCommand` otomatis mengeksekusi `storage:link`, `migrate --force --seed`, cache config/route/view, serta menjalankan server dengan healthcheck pada `/up`.
