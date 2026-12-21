# REST API & Laravel Sanctum — Katalog Komponen Komputer

Implementasi **REST API** dan autentikasi **Laravel Sanctum** menggunakan Laravel 13 untuk studi kasus **Katalog Komponen Komputer**.

- **Nama:** Fairuz Ad Dailamy Harits
- **No. Studi Kasus:** 13 — Katalog Komponen Komputer
- **Atribut Wajib:** `name`, `type`, `price`
- **Resource Endpoint:** `/api/computer-components`

---

## Struktur Database & Aturan Validasi

### Tabel `computer_components`

| Kolom | Tipe Data | Aturan Validasi |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `name` | `string(150)` | Wajib pada `POST`/`PUT`, opsional (`sometimes`) pada `PATCH`, minimal 2 karakter, maksimal 150 karakter |
| `type` | `string(50)` (indexed) | Wajib pada `POST`/`PUT`, opsional (`sometimes`) pada `PATCH`, kategori valid: `CPU`, `GPU`, `RAM`, `Motherboard`, `Storage`, `PSU`, `Case`, `Cooling` |
| `price` | `unsignedBigInteger` | Wajib pada `POST`/`PUT`, opsional (`sometimes`) pada `PATCH`, bilangan bulat (`integer`), minimal `0` (Rupiah) |
| `created_at`, `updated_at` | `timestamps` | Otomatis oleh Eloquent |

### Validasi Autentikasi (`POST /api/register`)

- `name`: wajib, string, minimal 2 karakter, maksimal 255 karakter
- `email`: wajib, format email valid, unik pada tabel `users`
- `password`: wajib, string, minimal 8 karakter

---

## Cara Instalasi & Menjalankan Project

```bash
# 1. Clone repository
git clone https://github.com/OrganicoconutSugar/Katalog-Komponen-Komputer.git
cd Katalog-Komponen-Komputer

# 2. Install dependency PHP
composer install

# 3. Salin file environment & generate APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Siapkan database SQLite (atau sesuaikan koneksi database di .env)
touch database/database.sqlite

# 5. Jalankan migration dan seeder (6 record awal)
php artisan migrate --seed

# 6. Jalankan server lokal
php artisan serve
```

Server berjalan di `http://127.0.0.1:8000`.

### Data Awal (`ComputerComponentSeeder`)

Seeder mengisi **6 record komponen komputer** secara idempoten (memenuhi ketentuan minimal 5 record):

| No | Nama Komponen (`name`) | Tipe (`type`) | Harga (`price`) |
|---|---|---|---|
| 1 | AMD Ryzen 7 7800X3D | `CPU` | `6250000` |
| 2 | NVIDIA GeForce RTX 4070 Super | `GPU` | `10450000` |
| 3 | Corsair Vengeance DDR5 32GB (2x16GB) 6000MHz | `RAM` | `1850000` |
| 4 | Samsung 990 PRO 1TB NVMe M.2 | `Storage` | `1750000` |
| 5 | ASUS ROG STRIX B650E-F Gaming WiFi | `Motherboard` | `4350000` |
| 6 | Seasonic Focus GX-750 80+ Gold | `PSU` | `1950000` |

---

## Daftar Endpoint API

Gunakan header `Accept: application/json` pada seluruh request. Untuk endpoint **Protected**, tambahkan header:

```http
Authorization: Bearer <YOUR_BEARER_TOKEN>
```

| Method | Endpoint | Hak Akses | Deskripsi | Status Code |
|---|---|---|---|---|
| `POST` | `/api/register` | Public | Registrasi akun baru dan terbitkan Bearer token | `201`, `422` |
| `POST` | `/api/login` | Public | Login dengan email & password, terbitkan Bearer token | `200`, `401`, `422` |
| `GET` | `/api/profile` | Protected (`auth:sanctum`) | Menampilkan profil user yang sedang login | `200`, `401` |
| `POST` | `/api/logout` | Protected (`auth:sanctum`) | Menghapus access token aktif saat ini | `200`, `401` |
| `GET` | `/api/computer-components` | Public | Menampilkan seluruh data (mendukung filter `?type=` dan `?search=`) | `200` |
| `GET` | `/api/computer-components/{id}` | Public | Menampilkan detail satu komponen berdasarkan ID | `200`, `404` |
| `POST` | `/api/computer-components` | Protected (`auth:sanctum`) | Menambahkan komponen baru | `201`, `401`, `422` |
| `PUT` | `/api/computer-components/{id}` | Protected (`auth:sanctum`) | Memperbarui seluruh data komponen (`name`, `type`, `price`) | `200`, `401`, `404`, `422` |
| `PATCH` | `/api/computer-components/{id}` | Protected (`auth:sanctum`) | Memperbarui sebagian data komponen | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/computer-components/{id}` | Protected (`auth:sanctum`) | Menghapus data komponen | `204`, `401`, `404` |

---

## Contoh Request & Response

### 1. Register (`POST /api/register`)

Request:
```json
{
  "name": "Fairuz Ad Dailamy Harits",
  "email": "mahasiswa.demo@example.com",
  "password": "password123"
}
```

Response (`201 Created`):
```json
{
  "message": "Registrasi berhasil.",
  "token_type": "Bearer",
  "access_token": "<YOUR_BEARER_TOKEN>",
  "user": {
    "id": 1,
    "name": "Fairuz Ad Dailamy Harits",
    "email": "mahasiswa.demo@example.com",
    "created_at": "2026-12-18T14:13:08.000000Z"
  }
}
```

### 2. Login (`POST /api/login`)

Request:
```json
{
  "email": "mahasiswa.demo@example.com",
  "password": "password123"
}
```

Response (`200 OK`):
```json
{
  "message": "Login berhasil.",
  "token_type": "Bearer",
  "access_token": "<YOUR_BEARER_TOKEN>",
  "user": {
    "id": 1,
    "name": "Fairuz Ad Dailamy Harits",
    "email": "mahasiswa.demo@example.com",
    "created_at": "2026-12-18T14:13:08.000000Z"
  }
}
```

Response jika password salah (`401 Unauthorized`):
```json
{
  "message": "Email atau password salah."
}
```

### 3. Tambah Komponen (`POST /api/computer-components`) — Protected

Request:
```json
{
  "name": "Noctua NH-D15 chromax.black",
  "type": "Cooling",
  "price": 1890000
}
```

Response (`201 Created`):
```json
{
  "data": {
    "id": 7,
    "name": "Noctua NH-D15 chromax.black",
    "type": "Cooling",
    "price": 1890000,
    "created_at": "2026-12-18T14:20:05.000000Z",
    "updated_at": "2026-12-18T14:20:05.000000Z"
  }
}
```

### 4. Perbarui Sebagian (`PATCH /api/computer-components/{id}`) — Protected

Request:
```json
{
  "price": 2190000
}
```

Response (`200 OK`):
```json
{
  "data": {
    "id": 7,
    "name": "Noctua NH-D15 G2",
    "type": "Cooling",
    "price": 2190000,
    "created_at": "2026-12-18T14:20:05.000000Z",
    "updated_at": "2026-12-18T14:39:21.000000Z"
  }
}
```

### 5. Hapus Komponen (`DELETE /api/computer-components/{id}`) — Protected

Response: `204 No Content` (body kosong).

---

## Pengujian API (Postman & PHPUnit)

- **Postman Collection:** [`postman/Katalog-Komponen-Komputer.postman_collection.json`](postman/Katalog-Komponen-Komputer.postman_collection.json)
- **Screenshot Pengujian Postman:** [`postman/screenshots/`](postman/screenshots/)
- **Pengujian Otomatis (PHPUnit):**
  ```bash
  php artisan test --compact tests/Feature/ComputerComponentApiTest.php
  ```

### Hasil 18 Skenario Pengujian Wajib

| No | Skenario Pengujian | Method & Endpoint | Expected Status | Bukti Screenshot |
|---|---|---|---|---|
| 1 | Registrasi berhasil | `POST /api/register` | `201` | [01-register-berhasil.png](postman/screenshots/01-register-berhasil.png) |
| 2 | Registrasi email duplikat | `POST /api/register` | `422` | [02-register-email-duplikat.png](postman/screenshots/02-register-email-duplikat.png) |
| 3 | Login berhasil | `POST /api/login` | `200` | [03-login-berhasil.png](postman/screenshots/03-login-berhasil.png) |
| 4 | Login dengan password salah | `POST /api/login` | `401` | [04-login-password-salah.png](postman/screenshots/04-login-password-salah.png) |
| 5 | Menampilkan seluruh data | `GET /api/computer-components` | `200` | [05-menampilkan-seluruh-data.png](postman/screenshots/05-menampilkan-seluruh-data.png) |
| 6 | Menampilkan detail data | `GET /api/computer-components/{id}` | `200` | [06-menampilkan-detail-data.png](postman/screenshots/06-menampilkan-detail-data.png) |
| 7 | Menambahkan data tanpa token | `POST /api/computer-components` | `401` | [07-tambah-data-tanpa-token.png](postman/screenshots/07-tambah-data-tanpa-token.png) |
| 8 | Menambahkan data dengan token | `POST /api/computer-components` | `201` | [08-tambah-data-dengan-token.png](postman/screenshots/08-tambah-data-dengan-token.png) |
| 9 | Menambahkan data tidak valid dengan token | `POST /api/computer-components` | `422` | [09-tambah-data-tidak-valid.png](postman/screenshots/09-tambah-data-tidak-valid.png) |
| 10 | Memperbarui seluruh data dengan token | `PUT /api/computer-components/{id}` | `200` | [10-update-put-dengan-token.png](postman/screenshots/10-update-put-dengan-token.png) |
| 11 | Memperbarui sebagian data dengan token | `PATCH /api/computer-components/{id}` | `200` | [11-update-patch-dengan-token.png](postman/screenshots/11-update-patch-dengan-token.png) |
| 12 | Mengakses ID yang tidak tersedia | `GET /api/computer-components/99999` | `404` | [12-akses-id-tidak-tersedia.png](postman/screenshots/12-akses-id-tidak-tersedia.png) |
| 13 | Menghapus data dengan token | `DELETE /api/computer-components/{id}` | `204` | [13-hapus-data-dengan-token.png](postman/screenshots/13-hapus-data-dengan-token.png) |
| 14 | Mengakses data yang telah dihapus | `GET /api/computer-components/{id}` | `404` | [14-akses-data-setelah-dihapus.png](postman/screenshots/14-akses-data-setelah-dihapus.png) |
| 15 | Mengakses profile dengan token valid | `GET /api/profile` | `200` | [15-profile-token-valid.png](postman/screenshots/15-profile-token-valid.png) |
| 16 | Mengakses profile dengan token palsu | `GET /api/profile` | `401` | [16-profile-token-palsu.png](postman/screenshots/16-profile-token-palsu.png) |
| 17 | Logout | `POST /api/logout` | `200` | [17-logout.png](postman/screenshots/17-logout.png) |
| 18 | Mengakses profile menggunakan token setelah logout | `GET /api/profile` | `401` | [18-profile-setelah-logout.png](postman/screenshots/18-profile-setelah-logout.png) |

> [!CAUTION]
> File `.env`, password akun asli, dan access token Sanctum asli tidak ikut dikumpulkan ke repository ini. Variabel `token` di Postman Collection dikosongkan (`""`).
