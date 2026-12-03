# Media Gear — Sistem Informasi Manajemen & Peminjaman Peralatan Media

Aplikasi manajemen inventaris dan peminjaman peralatan media berbasis **Laravel** dengan arsitektur *multi-company*, autentikasi berbasis sesi (Web) dan **Laravel Sanctum** (REST API), serta publikasi HTTPS menggunakan **Cloudflare Tunnel**.

---

## Link Publik & Repository

* **Repository GitHub:** https://github.com/Athareonz/media-gear
* **Public Application URL:** https://analog-presenting-cylinder-furniture.trycloudflare.com
* **Public REST API URL:** https://analog-presenting-cylinder-furniture.trycloudflare.com/api
* **Health Check Endpoint:** https://analog-presenting-cylinder-furniture.trycloudflare.com/up

---

## Fitur Utama

1. **Arsitektur Multi-Company:** Setiap instansi/perusahaan memiliki ruang data terisolasi (`company_id`) untuk pengguna, kategori, katalog peralatan, dan riwayat peminjaman.
2. **Role-Based Access Control (RBAC):**
   * **Admin:** Mendaftarkan perusahaan, mengelola akun peminjam, mengelola master kategori dan katalog alat (CRUD), serta menyetujui/menolak/menyelesaikan status peminjaman.
   * **Peminjam:** Melihat ketersediaan katalog alat, mengajukan peminjaman, serta mengubah atau membatalkan pengajuan yang masih berstatus `Menunggu`.
3. **Integritas Data & Validasi Stok Real-Time:** Menggunakan `DB::transaction` dengan `lockForUpdate()` untuk mencegah *race condition* stok, memvalidasi kondisi alat (`Baik`), serta mencegah penghapusan alat yang masih memiliki riwayat peminjaman.
4. **REST API dengan Laravel Sanctum:** Mendukung autentikasi berbasis Bearer Token untuk akses data katalog dan pengajuan peminjaman dari aplikasi eksternal/client API.
5. **Production-Ready & Health Monitoring:** Konfigurasi `trustProxies`, pemaksaan skema `HTTPS` pada mode production, mode `APP_DEBUG=false`, dan endpoint monitoring `/up`.

---

## Teknologi yang Digunakan

* **Backend:** Laravel (PHP 8.3+)
* **Frontend:** Laravel Blade, Vite, CSS/Tailwind
* **Database:** SQLite / MySQL
* **API Authentication:** Laravel Sanctum
* **Public Tunneling & HTTPS:** Cloudflare Tunnel (`cloudflared`)

---

## Akun Demo Pengujian

| Role | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin (Seeder)** | `admin_demo` | `password123` | Akun administrator bawaan `DatabaseSeeder` |
| **Peminjam (Seeder)** | `peminjam_demo` | `password123` | Akun peminjam bawaan `DatabaseSeeder` |
| **Admin (Testing)** | `adminmedia` | `MediaGear123` | Akun pengujian aktif |

---

## Panduan Instalasi & Publikasi Lokal

1. **Clone Repository & Install Dependency**
   ```bash
   git clone [https://github.com/Athareonz/media-gear.git](https://github.com/Athareonz/media-gear.git)
   cd media-gear
   composer install
   npm install
   ```

2. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi `.env` untuk mode publikasi:
   ```env
   APP_NAME="Media Gear"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=[https://analog-presenting-cylinder-furniture.trycloudflare.com](https://analog-presenting-cylinder-furniture.trycloudflare.com)
   ```

3. **Migrasi Database, Seeder & Build Aset Frontend**
   ```bash
   php artisan migrate --seed
   npm run build
   php artisan optimize:clear
   ```

4. **Jalankan Server & Cloudflare Tunnel**
   * **Terminal 1 (Server Laravel):**
     ```bash
     php artisan serve
     ```
   * **Terminal 2 (Cloudflare Tunnel):**
     ```bash
     cloudflared tunnel --url [http://127.0.0.1:8000](http://127.0.0.1:8000)
     ```

---

## Dokumentasi Endpoint REST API

Seluruh endpoint yang berada di dalam middleware `auth:sanctum` wajib menyertakan header berikut:

```http
Accept: application/json
Content-Type: application/json
Authorization: Bearer <SANCTUM_TOKEN>
```

### Daftar Endpoint

| Method | Endpoint | Autentikasi & Hak Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Public | Autentikasi pengguna dan menghasilkan Sanctum Bearer Token |
| `GET` | `/api/user` | Auth (Semua Role) | Mengambil profil pengguna yang sedang login |
| `GET` | `/api/katalog` | Auth (Semua Role) | Menampilkan seluruh daftar alat milik perusahaan |
| `POST` | `/api/katalog` | Auth (Khusus Admin) | Menambahkan peralatan baru ke katalog |
| `GET` | `/api/katalog/{id}` | Auth (Semua Role) | Menampilkan detail satu peralatan berdasarkan ID |
| `PUT` | `/api/katalog/{id}` | Auth (Khusus Admin) | Memperbarui data peralatan |
| `DELETE` | `/api/katalog/{id}` | Auth (Khusus Admin) | Menghapus peralatan (ditolak jika memiliki riwayat pinjam) |
| `POST` | `/api/peminjaman` | Auth (Semua Role) | Mengajukan permohonan peminjaman alat baru |

### Contoh Request & Response JSON

#### 1. Login API (`POST /api/login`)
**Request Body:**
```json
{
    "username": "adminmedia",
    "password": "MediaGear123"
}
```
**Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Login API berhasil.",
    "token": "18|G5lyeHl4JWMOH6HdToCIDwWItcs0H2wCCPVLFZVWca48575a",
    "user": {
        "id": 1,
        "name": "adminmedia",
        "username": "adminmedia",
        "role": "admin",
        "company_id": 2
    }
}
```

#### 2. Ambil Daftar Katalog (`GET /api/katalog`)
**Response (`200 OK`):**
```json
{
    "message": "Data katalog berhasil diambil.",
    "data": [
        {
            "id": 1,
            "company_id": 2,
            "category_id": 1,
            "nama_alat": "Kamera Pocket Canon Ixus 128",
            "deskripsi": "Kamera pocket digital",
            "jumlah": 3,
            "kondisi": "Baik"
        }
    ]
}
```

#### 3. Tambah Peralatan (`POST /api/katalog`) — Khusus Admin
**Request Body:**
```json
{
    "category_id": 1,
    "nama_alat": "Sony A7 III Body Only",
    "deskripsi": "Kamera mirrorless full-frame lengkap dengan 2 baterai",
    "jumlah": 3,
    "kondisi": "Baik"
}
```
**Response (`201 Created`):**
```json
{
    "message": "Alat berhasil ditambahkan.",
    "data": {
        "id": 8,
        "company_id": 2,
        "category_id": 1,
        "nama_alat": "Sony A7 III Body Only",
        "deskripsi": "Kamera mirrorless full-frame lengkap dengan 2 baterai",
        "jumlah": 3,
        "kondisi": "Baik"
    }
}
```

#### 4. Ajukan Peminjaman (`POST /api/peminjaman`)
**Request Body:**
```json
{
    "nama_peminjam": "Budi Santoso",
    "equipment_id": 1,
    "jumlah_pinjam": 1,
    "tanggal_pinjam": "2026-12-04",
    "tanggal_kembali": "2026-12-06"
}
```
**Response (`201 Created`):**
```json
{
    "message": "Pengajuan peminjaman berhasil disimpan.",
    "data": {
        "id": 7,
        "company_id": 2,
        "user_id": 1,
        "nama_peminjam": "Budi Santoso",
        "equipment_id": 1,
        "jumlah_pinjam": 1,
        "tanggal_pinjam": "2026-12-04",
        "tanggal_kembali": "2026-12-06",
        "status": "Menunggu"
    }
}
```

#### 5. Validasi Gagal (`POST /api/peminjaman` — Stok Tidak Mencukupi)
**Response (`422 Unprocessable Entity`):**
```json
{
    "message": "Jumlah alat yang tersedia tidak mencukupi.",
    "errors": {
        "jumlah_pinjam": [
            "Jumlah alat yang tersedia tidak mencukupi."
        ]
    }
}
```

---

## Testing Matrix (End-to-End Verification)

| No | Skenario Pengujian | Endpoint / Halaman | Expected Status | Hasil Aktual |
| :---: | :--- | :--- | :---: | :---: |
| 1 | Health check aplikasi publik | `GET /up` | `200 OK` | Pass |
| 2 | Akses web & dashboard dari perangkat mobile (data seluler) | `GET /`, `GET /dashboard` | `200 OK` | Pass |
| 3 | Login API dengan kredensial valid | `POST /api/login` | `200 OK` | Pass |
| 4 | Login API dengan kredensial salah | `POST /api/login` | `401 Unauthorized` | Pass |
| 5 | Ambil daftar katalog menggunakan Bearer Token | `GET /api/katalog` | `200 OK` | Pass |
| 6 | Tambah peralatan baru via API (Role Admin) | `POST /api/katalog` | `201 Created` | Pass |
| 7 | Tambah peralatan baru via API (Role Peminjam) | `POST /api/katalog` | `403 Forbidden` | Pass |
| 8 | Ajukan peminjaman dengan payload valid | `POST /api/peminjaman` | `201 Created` | Pass |
| 9 | Ajukan peminjaman dengan stok berlebih / field wajib kosong | `POST /api/peminjaman` | `422 Unprocessable Entity` | Pass |
| 10 | Akses ID peralatan yang tidak terdaftar | `GET /api/katalog/9999` | `404 Not Found` | Pass |
| 11 | Mengirim HTTP method yang tidak diizinkan | `GET /api/login` | `405 Method Not Allowed` | Pass |
| 12 | Sinkronisasi data API ke database dan tampilan web `/peminjaman` | Cek DB & `/peminjaman` | Record tersimpan & tampil | Pass |