# Use Case Specification — Lost & Found Kampus

## Diagram Use Case

```mermaid
flowchart LR
    Guest([Pengunjung]) --> UC0[Melihat Landing Page & Katalog Terverifikasi]
    Guest --> UC1[Registrasi Akun User]

    User([User / Mahasiswa]) --> UC2[Login, Profil & Ubah Password]
    User --> UC3[Lapor Barang Hilang & Temuan]
    User --> UC4[Edit / Batalkan / Selesaikan Mandiri Laporan]
    User --> UC5[Ajukan Klaim & Unggah Bukti Privat]
    User --> UC6[Konfirmasi Penerimaan / Lapor Kendala]
    User --> UC7[Lihat Notifikasi]

    Satpam([Satpam]) --> UC8[Verifikasi Laporan Hilang & Temuan]
    Satpam --> UC9[Catat Penerimaan Fisik & Kode Inventaris]
    Satpam --> UC10[Catat Barang Temuan Langsung]
    Satpam --> UC11[Periksa Klaim & Unduh Bukti Privat]
    Satpam --> UC12[Setujui / Tolak Klaim]
    Satpam --> UC13[Catat Serah Terima Barang]

    Admin([Administrator]) --> UC14[Verifikasi Pendaftaran User Baru]
    Admin --> UC15[Kelola Akun User & Buat Akun Satpam]
    Admin --> UC16[CRUD Kategori, Lokasi Kampus & Pos Penyimpanan]
    Admin --> UC17[Monitoring, Audit Log & Ekspor Rekap CSV]
```

## Matriks Hak Akses Ringkas

| Fitur | Guest | User (`active`) | Satpam (`active`) | Admin (`active`) |
|---|---|---|---|---|
| Landing & Katalog Publik | Ya | Ya | Ya | Ya |
| Registrasi Akun (`pending`) | Ya | - | - | - |
| Lapor Hilang & Temuan | - | Ya | Hanya Temuan Langsung | - |
| Ajukan Klaim & Konfirmasi | - | Ya (Bukan Milik Sendiri) | - | - |
| Verifikasi Laporan & Klaim | - | - | Ya | - |
| Terima Fisik & Serah Terima | - | - | Ya | - |
| Verifikasi Akun & Kelola Satpam | - | - | - | Ya |
| CRUD Master Data & Ekspor CSV | - | - | - | Ya |
