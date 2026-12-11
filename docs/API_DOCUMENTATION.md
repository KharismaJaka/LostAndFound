# Dokumentasi REST API — Lost & Found Kampus

Base URL: `http://localhost:8000/api`  
Autentikasi: **Bearer Token (Laravel Sanctum)** pada header `Authorization: Bearer <token>` dan `Accept: application/json`.

---

## 1. Authentication

### `POST /api/login`
Login menggunakan email dan password akun berstatus `active`.
- **Rate limit**: `10/menit`
- **Body**:
  ```json
  {
    "email": "user@lostfound.test",
    "password": "User12345!"
  }
  ```
- **Response `200 OK`**:
  ```json
  {
    "message": "Login berhasil.",
    "token": "1|...",
    "token_type": "Bearer",
    "user": { "id": 4, "name": "Andi Pratama", "email": "user@lostfound.test", "role": "user", "status": "active" }
  }
  ```
- **Error**: `401` kredensial salah, `403` akun `pending`/`rejected`/`inactive`.

### `POST /api/logout` *(Auth + Active)*
Mencabut token akses yang sedang digunakan (`200 OK`).

### `GET /api/me` *(Auth + Active)*
Mengembalikan data profil user yang terautentikasi (`200 OK`).

---

## 2. Items

### `GET /api/items` *(Publik)*
Katalog barang terverifikasi dengan pagination dan filter query (`q`, `type`, `category_id`, `location_id`, `date_from`, `date_to`, serta filter radius opsional `lat`, `lng`, `radius` dalam `{25,50,100,250,500,1000}` meter). Mengembalikan `latitude`, `longitude`, dan `location_detail` dalam `ItemResource`.

### `GET /api/items/{id}` *(Publik / Opsional Auth)*
Detail barang. Field `secret_details` dan `rejection_reason` disembunyikan dari publik dan hanya dikirim untuk pemilik laporan, Satpam, atau Admin.

### `POST /api/items` *(Role: `user`, `satpam`)*
Membuat laporan barang hilang (`lost`) atau temuan (`found`). Wajib menyertakan pasangan koordinat eksplisit:
- `latitude` (`numeric`, `-90..90`)
- `longitude` (`numeric`, `-180..180`)
- `location_detail` (`nullable|string|max:500`)

### `PATCH /api/items/{id}` *(Role: `user` — Pemilik)*
Mengubah laporan sendiri selama masih diizinkan oleh status laporan. Mendukung pembaruan `latitude`, `longitude`, dan `location_detail` (perubahan pada laporan yang sudah disetujui memicu verifikasi ulang Satpam; laporan lama tanpa koordinat tetap kompatibel).

### `GET /api/my-items` *(Role: `user`)*
Daftar laporan milik pengguna yang sedang login.

---

## 3. Claims

### `POST /api/items/{id}/claims` *(Role: `user`, Throttle: `15/menit`)*
Mengajukan klaim kepemilikan pada barang temuan berstatus `stored`. Mendukung `ownership_description`, `lost_item_id`, dan `evidences[]`.

### `GET /api/my-claims` *(Role: `user`)*
Daftar pengajuan klaim milik pengguna.

### `GET /api/my-claims/{id}` *(Role: `user` — Pemilik)*
Detail klaim beserta informasi pengambilan dan serah terima.

### `POST /api/my-claims/{id}/confirm-receipt` *(Role: `user` — Pemilik)*
Mengonfirmasi barang sudah diterima setelah serah terima dicatat oleh Satpam (`200 OK`).

---

## 4. Satpam Operational

### `GET /api/satpam/items/pending` *(Role: `satpam`)*
Daftar laporan barang menunggu verifikasi.

### `PATCH /api/satpam/items/{id}/verify` *(Role: `satpam`)*
Menyetujui atau menolak laporan (`decision`: `approve` | `reject`, `rejection_reason` wajib jika `reject`).

### `POST /api/satpam/items/{id}/receive` *(Role: `satpam`)*
Mencatat penerimaan fisik barang temuan (`storage_location_id`, opsional `inventory_code`).

### `GET /api/satpam/claims` *(Role: `satpam`)*
Daftar klaim (opsional filter `status`).

### `PATCH /api/satpam/claims/{id}/review` *(Role: `satpam`)*
Menyetujui (`pickup_information` wajib) atau menolak (`rejection_reason` wajib) klaim menggunakan *database lock*.

### `POST /api/satpam/claims/{id}/handover` *(Role: `satpam`)*
Mencatat serah terima barang untuk klaim yang sudah disetujui (`201 Created`).

### `POST /api/satpam/handovers/{id}/resolve-dispute` *(Role: `satpam`)*
Menindaklanjuti laporan kendala serah terima dari penerima (`dispute_resolution_notes` wajib) tanpa memalsukan `recipient_confirmed_at`, sekaligus mengirim notifikasi permintaan konfirmasi ulang kepada penerima (`200 OK`).

---

## 5. Admin Management

### `GET /api/admin/users` *(Role: `admin`)*
Daftar akun pengguna (opsional filter `role`, `status`).

### `PATCH /api/admin/users/{id}/verify` *(Role: `admin`)*
Menyetujui atau menolak pendaftaran User (`decision`: `approve` | `reject`, `rejection_reason` wajib jika `reject`).

### `PATCH /api/admin/users/{id}/status` *(Role: `admin`)*
Mengubah status akun (`active`, `inactive`, `rejected`). Melindungi Admin aktif terakhir dan langsung mencabut token saat akun dinonaktifkan.

### `GET /api/admin/statistics` *(Role: `admin`)*
Mengembalikan statistik aktual sistem dengan metrik penyelesaian terpisah tanpa *double counting*: `total_users`, `total_satpam`, `pending_users`, `total_items`, `lost_items`, `found_items`, `active_claims`, `completed_claims`, `returned_found_items`, `resolved_lost_items`, `self_resolved_lost_items`, `matched_resolved_lost_items`, `disputed_handovers`, `found_return_rate`.

---

## 6. WebGIS & Spatial GeoJSON API

### `GET /api/map/items` *(Publik / Opsional Auth Sanctum)*
Mengembalikan daftar laporan berkoordinat dalam format standar RFC 7946 **GeoJSON `FeatureCollection`**, dengan urutan koordinat **`[longitude, latitude]`**.

- **Query Filter**: `q`, `type` (`lost`|`found`), `category_id`, `location_id`, `status` (`lifecycle_status`), `date_from`, `date_to`, serta pencarian radius Haversine (`lat`, `lng`, `radius` dalam `25|50|100|250|500|1000` meter).
- **Pembatasan Akses & Privasi**: Secara default (`scope=public`) hanya mengembalikan laporan publik yang sudah disetujui/dipublikasikan dan **tidak pernah** menyertakan `secret_details`, `rejection_reason`, laporan `pending`, `rejected`, `cancelled`, maupun temuan `awaiting_deposit`. Parameter `scope=monitoring` hanya diizinkan bagi pengguna aktif ber-role `satpam` atau `admin` (`403` untuk lainnya).
- **Contoh Response `200 OK`**:
  ```json
  {
    "type": "FeatureCollection",
    "features": [
      {
        "type": "Feature",
        "geometry": {
          "type": "Point",
          "coordinates": [105.24318, -5.36492]
        },
        "properties": {
          "id": 1,
          "name": "Laptop ASUS Vivobook 14",
          "type": "lost",
          "type_label": "Barang Hilang",
          "category": "Elektronik",
          "location": "Perpustakaan",
          "location_detail": "Ruang baca lantai 2 UPT Perpustakaan Unila",
          "lifecycle_status": "searching",
          "lifecycle_status_label": "Sedang Dicari",
          "event_date": "2026-12-08",
          "photo_url": null,
          "detail_url": "http://localhost:8000/items/1",
          "distance_meters": 42.5
        }
      }
    ],
    "meta": { "count": 1 }
  }
  ```
