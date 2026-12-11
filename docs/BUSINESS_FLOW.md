# Alur Bisnis & Siklus Status — Lost & Found Kampus

## 1. Alur Registrasi & Verifikasi Akun

```mermaid
flowchart TD
    A[User Isi Form Registrasi] --> B[Role=user, Status=pending]
    B --> C[Admin Memeriksa Pendaftaran]
    C -->|Setujui| D[Status=active, Dapat Mengakses Sistem]
    C -->|Tolak + Alasan| E[Status=rejected, Tampil Alasan Penolakan]
    D -->|Admin Nonaktifkan| F[Status=inactive, Session & Token Dicabut]
```

## 2. Alur Barang Temuan, Klaim & Serah Terima

```mermaid
stateDiagram-v2
    [*] --> PendingVerification : User lapor temuan
    PendingVerification --> Rejected : Satpam tolak + alasan
    PendingVerification --> AwaitingDeposit : Satpam setujui (instruksi serah ke Pos)
    AwaitingDeposit --> Stored : Satpam terima fisik + kode inventaris
    Stored --> AwaitingPickup : Satpam setujui 1 klaim (lockForUpdate)
    AwaitingPickup --> Stored : Persetujuan klaim dibatalkan
    AwaitingPickup --> HandedOver : Satpam catat serah terima
    HandedOver --> Returned : Pemilik konfirmasi penerimaan
    AwaitingDeposit --> Cancelled : Pelapor batalkan
```

## 3. Alur Barang Hilang

```mermaid
stateDiagram-v2
    [*] --> PendingVerification : User lapor kehilangan
    PendingVerification --> Rejected : Satpam tolak + alasan
    PendingVerification --> Searching : Satpam setujui (tampil di katalog)
    Searching --> Matched : Ditautkan ke klaim yang disetujui
    Matched --> Resolved : Serah terima dikonfirmasi
    Searching --> Resolved : Pemilik tandai ditemukan mandiri
    Searching --> Cancelled : Pemilik batalkan
```

## 4. Alur Sistem Informasi Geografis (SIG / WebGIS)

```mermaid
flowchart TD
    A[User / Satpam Buka Form Lapor] --> B[Peta Leaflet Terpusat di Unila -5.3645, 105.2434]
    B --> C{Pilih Titik Koordinat Bebas}
    C -->|Klik Peta / Geser Marker| D[Update latitude & longitude DECIMAL 9,6]
    C -->|Tombol Gunakan Lokasi Saya| D
    D --> E[Simpan ke PostgreSQL + Validasi Pasangan & Rentang]
    E --> F[Peta Sebaran /map & API GeoJSON /api/map/items]
    F --> G[Filter Kategori, Lokasi, Status, Tanggal & Radius Haversine]
    E --> H[Admin WebGIS /admin/map + Layer Heatmap Hotspot]
```
