# DOKUMEN PEMBAGIAN KERJA & JOBDESK ANGGOTA KELOMPOK
## Proyek UAS Pemrograman Web: Aplikasi Wisata Glamping (Kelas B)

---

### Informasi Kelompok
- **Topik / Fokus**: Kelas B, Penyedia Wisata Glamping (Glamour Camping)
- **Teknologi**: Laravel 13 (PHP 8.4), Blade + Tailwind CSS v4, SQLite (lokal) / PostgreSQL (Railway), Pest 5
- **Jumlah Anggota**: 4 Orang

| No | Nama Lengkap | NIM | Akun GitHub | Peran Utama |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Muhammad Dava Syahputra** | `K3524058` | `@Davyrann` | Project Lead, Core Backend Engine, Landing Page & Deployment |
| **2** | **Fatih Nur Faiq** | `K3524052` | `@fatih-faiq` | Frontend Engineer & Guest Dashboard Specialist |
| **3** | **Ghali Shiddiq Fatullah** | `K3524054` | `@ghaliishiddiq12` | Backend & Operations Specialist (Panel Staff) |
| **4** | **Muhammad Raihan Faza** | `K3524060` | `@raihan-23-git` | Admin Module, Audit Trail & Content Specialist |

---

## 1. Ringkasan Peran & Tanggung Jawab Utama

| No | Anggota | Peran / Posisi | Fokus Utama | Deliverable Kunci |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Muhammad Dava Syahputra** (`K3524058`) | **Project Lead & Core Backend Engine** | Skema Database, Logika Reservasi, Landing Page, Deployment & QA | 6 tabel migrasi & seeder, engine reservasi multi-unit & stok transaksional, landing page & branding Atara, konfigurasi Railway, integrasi Pest test. |
| **2** | **Fatih Nur Faiq** (`K3524052`) | **Frontend Engineer & Guest Specialist** | Dashboard Tamu, Riwayat Booking, Kartu Digital & Pembayaran Sandbox | Shell dashboard responsif mobile-first, riwayat & filter booking, detail reservasi, kartu digital QR dummy, sandbox QRIS, pengajuan batal, profil user. |
| **3** | **Ghali Shiddiq Fatullah** (`K3524054`) | **Backend & Operations Specialist** | Panel Operasional Staff, Verifikasi Check-in/Out & Inventori | Dashboard operasional & performa 6 bulan, persetujuan/penolakan pembatalan, check-in/out + checklist serah terima, CRUD kamar & artikel. |
| **4** | **Muhammad Raihan Faza** (`K3524060`) | **Admin Module, Audit Trail & Content** | Panel Admin RBAC, Activity Logs, Checklist Persiapan & UI Login | CRUD manajemen akun (Admin/Staff/User), halaman audit trail `activity_logs` dengan filter, halaman publik persiapan glamping, penyempurnaan halaman login. |

---

## 2. Rincian Jobdesk Setiap Anggota

### Anggota 1: Muhammad Dava Syahputra (`K3524058` / `@Davyrann`)
* **Peran**: Project Lead, Core Backend Engine & DevOps
* **Tanggung Jawab Spesifik**:
  1. Merancang dan mengimplementasikan 6 tabel migrasi inti (`users`, `rooms`, `bookings`, `cancellation_requests`, `articles`, `activity_logs`) serta `DatabaseSeeder` (3 akun demo wajib, 3 kamar default, 3 artikel edukasi).
  2. Membangun logika reservasi multi-unit dengan validasi ketersediaan stok kamar per rentang tanggal (`check_in_date` s/d `check_out_date`) dan proteksi konkurensi `DB::transaction()` + `lockForUpdate()`.
  3. Membangun halaman utama (landing page publik), halaman cek reservasi publik, middleware RBAC (`EnsureUserHasRole`), serta sinkronisasi katalog kamar dari database.
  4. Menyiapkan konfigurasi deployment Railway (`railway.json`, `nixpacks.toml`) untuk PHP 8.4 + PostgreSQL serta mengintegrasikan seluruh branch anggota dan suite automated test (Pest).
* **Branch Git Utama**: `main` / `feat/booking-engine-core`

---

### Anggota 2: Fatih Nur Faiq (`K3524052` / `@fatih-faiq`)
* **Peran**: Frontend Engineer & Guest Dashboard Specialist
* **Tanggung Jawab Spesifik**:
  1. Membangun kerangka dashboard tamu (*mobile-first*, responsif di smartphone, tablet, dan desktop) menggunakan Blade dan Tailwind CSS v4.
  2. Mengembangkan halaman riwayat reservasi (`Pesanan Saya`) lengkap dengan tab status, pencarian kode booking, filter tanggal, dan kategori kamar.
  3. Membangun halaman detail reservasi, kartu menginap digital dengan QR dummy, dan simulasi pembayaran sandbox QRIS ("Simulasikan Bayar Berhasil" dan "Batalkan Pesanan").
  4. Membangun fitur pengajuan pembatalan berasuransi (perhitungan estimasi refund 100%/50%/0%) serta halaman pengaturan profil dan ganti kata sandi pengguna.
* **Branch Git Utama**: `feat/frontend-mobile-ui`

---

### Anggota 3: Ghali Shiddiq Fatullah (`K3524054` / `@ghaliishiddiq12`)
* **Peran**: Backend & Operations Specialist (Panel Staff)
* **Tanggung Jawab Spesifik**:
  1. Membangun Dashboard Operasional Staff: metrik check-in hari ini, reservasi aktif, pembatalan pending, pendapatan bersih (dikurangi refund disetujui), grafik tren penyewaan, rasio pembatalan, dan okupansi 6 bulan.
  2. Mengembangkan alur peninjauan pembatalan (`cancellation_requests`): aksi Approve (status menjadi `cancelled`, stok rilis, nominal refund & `admin_note` tercatat) dan Reject (booking kembali `confirmed`).
  3. Membangun panel verifikasi serah terima kamar (Check-in -> `checked_in`, Check-out + 3 checklist -> `completed`, termasuk mode demo instan) beserta pencatatan otomatis ke `activity_logs`.
  4. Mengembangkan modul CRUD Inventori Kamar Glamping (termasuk upload foto dan proteksi batas stok minimum terhadap booking aktif) serta CRUD Artikel Edukasi.
* **Branch Git Utama**: `feat/staff-admin-operations`

---

### Anggota 4: Muhammad Raihan Faza (`K3524060` / `@raihan-23-git`)
* **Peran**: Admin Module, Audit Trail & Content Specialist
* **Tanggung Jawab Spesifik**:
  1. Mengembangkan modul Manajemen Akun Pengguna di panel Admin (CRUD akun Admin, Staff, dan User dengan proteksi larangan hapus/turunkan peran akun sendiri dan akun ber-booking aktif).
  2. Membangun halaman Audit Trail (`activity_logs`) dengan pencarian kata kunci, filter jenis aksi, dan filter rentang tanggal.
  3. Membangun halaman publik panduan & checklist persiapan glamping (`/persiapan-glamping`) untuk melengkapi konten edukasi tamu.
  4. Menyempurnakan tampilan autentikasi (halaman login) dan mendukung dokumentasi serta QA antarmuka.
* **Branch Git Utama**: `feat/admin-content-ui`

---

## 3. Matriks Tanggung Jawab (RACI Matrix)

* **R (Responsible)**: Pelaksana tugas langsung
* **A (Accountable)**: Penanggung jawab hasil akhir
* **C (Consulted)**: Pihak yang diajak berdiskusi/koordinasi
* **I (Informed)**: Pihak yang menerima pembaruan informasi

| Modul / Komponen Sistem | Dava (`K3524058`) | Fatih (`K3524052`) | Ghali (`K3524054`) | Raihan (`K3524060`) |
| :--- | :---: | :---: | :---: | :---: |
| Perancangan Skema Database & ERD (6 Tabel) | **A / R** | C | C | I |
| Validasi Stok Multi-unit & Engine Reservasi | **A / R** | C | C | I |
| Landing Page, Cek Reservasi Publik & Branding | **A / R** | C | I | C |
| Dashboard Tamu, Riwayat Booking & Profil | C | **A / R** | I | I |
| Sandbox Pembayaran QRIS & Kartu Digital QR | C | **A / R** | I | I |
| Logika Pengajuan Batal & Kalkulasi Refund | A | **R** | C | I |
| Dashboard Operasional Staff & Grafik 6 Bulan | C | I | **A / R** | I |
| Verifikasi Check-in / Check-out & Checklist | C | I | **A / R** | I |
| Manajemen Pembatalan Staff (Approve / Reject) | C | I | **A / R** | I |
| CRUD Inventori Kamar & Artikel Wisata | C | I | **A / R** | C |
| Manajemen Akun Pengguna (RBAC Admin) | C | I | I | **A / R** |
| Audit Trail / Activity Logs & Halaman Persiapan | C | I | C | **A / R** |
| Pengujian Otomatis (Pest) & Deployment Railway | **A / R** | C | C | C |

---

## 4. Standar Alur Kerja Tim (Git & Kolaborasi)

Untuk memastikan penilaian **Kerapian Kode & Pengelolaan DB (15%)** dan **Commit History Jelas** terpenuhi:
1. **Aturan Branching**:
   - Pekerjaan fitur dikembangkan melalui branch terpisah (`feat/...`) dan digabung ke `main` melalui Pull Request / Merge.
2. **Standar Pesan Commit (Conventional Commits)**:
   - `feat(...)`: Menambah fitur baru
   - `fix(...)`: Memperbaiki bug atau logika
   - `docs(...)`: Memperbarui dokumentasi
   - `refactor(...)` / `style(...)` / `test(...)`: Penyempurnaan kode, gaya, atau pengujian
3. **Pemeriksaan Sebelum Push**:
   - Jalankan `vendor/bin/pint --dirty --format agent` untuk menjaga format kode seragam.
   - Jalankan `php artisan test --compact` untuk memastikan seluruh fitur berjalan tanpa error.
