# Entity Relationship Diagram (ERD) — Lost & Found Kampus

```mermaid
erDiagram
    USERS ||--o{ ITEMS : "melaporkan"
    USERS ||--o{ CLAIMS : "mengajukan"
    USERS ||--o{ HANDOVERS : "menyerahkan (officer)"
    USERS ||--o{ HANDOVERS : "menerima (recipient)"
    USERS ||--o{ ACTIVITY_LOGS : "melakukan"

    CATEGORIES ||--o{ ITEMS : "mengelompokkan"
    LOCATIONS ||--o{ ITEMS : "lokasi kejadian"
    LOCATIONS ||--o{ STORAGE_LOCATIONS : "berada di"
    STORAGE_LOCATIONS ||--o{ ITEMS : "menyimpan"
    STORAGE_LOCATIONS ||--o{ HANDOVERS : "lokasi serah terima"

    ITEMS ||--o{ ITEM_IMAGES : "memiliki foto"
    ITEMS ||--o{ CLAIMS : "diklaim pada"
    ITEMS ||--o| HANDOVERS : "diserahterimakan"

    CLAIMS ||--o{ CLAIM_EVIDENCES : "bukti privat"
    CLAIMS ||--o| HANDOVERS : "menghasilkan"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string student_number UK
        string role "user|satpam|admin"
        string status "pending|active|rejected|inactive"
        string profile_photo
        timestamp verified_at
        bigint verified_by FK
        text rejection_reason
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        text description
    }

    LOCATIONS {
        bigint id PK
        string name UK
        text description
        boolean is_active
    }

    STORAGE_LOCATIONS {
        bigint id PK
        string name
        bigint location_id FK
        text description
        boolean is_active
    }

    ITEMS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        bigint location_id FK
        decimal latitude "DECIMAL(9,6) nullable"
        decimal longitude "DECIMAL(9,6) nullable"
        string location_detail
        bigint storage_location_id FK
        string inventory_code UK
        string type "lost|found"
        string name
        text description
        text secret_details
        date event_date
        string verification_status "pending|approved|rejected"
        string lifecycle_status
        bigint verified_by FK
        bigint received_by FK
    }

    ITEM_IMAGES {
        bigint id PK
        bigint item_id FK
        string image_path
    }

    CLAIMS {
        bigint id PK
        bigint item_id FK
        bigint user_id FK
        bigint lost_item_id FK
        text ownership_description
        string status "pending|approved|rejected|cancelled|completed"
        bigint reviewed_by FK
        text rejection_reason
        text pickup_information
    }

    CLAIM_EVIDENCES {
        bigint id PK
        bigint claim_id FK
        string file_path
        string original_name
    }

    HANDOVERS {
        bigint id PK
        bigint item_id FK
        bigint claim_id UK
        bigint officer_id FK
        bigint recipient_id FK
        bigint storage_location_id FK
        timestamp handed_over_at
        timestamp recipient_confirmed_at
        timestamp disputed_at
        text dispute_reason
        timestamp dispute_resolved_at
        bigint dispute_resolved_by FK
        text dispute_resolution_notes
        text notes
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string subject_type
        bigint subject_id
        text description
        json metadata
    }
```

## Catatan Integritas Data
- Relasi transaksi utama (`items`, `claims`, `handovers`) menggunakan `restrictOnDelete()` terhadap `users`, `categories`, dan `locations` agar riwayat operasional tidak terhapus secara tidak sengaja.
- Lampiran (`item_images`, `claim_evidences`) menggunakan `cascadeOnDelete()` terhadap induknya.
- `handovers.claim_id` bersifat `UNIQUE` untuk menjamin satu klaim hanya memiliki maksimal satu catatan serah terima.
- Partial unique index pada tabel `claims` (`claims_one_active_approved_per_item` dan `claims_one_active_approved_per_lost_item`) menjamin satu barang temuan maupun satu laporan kehilangan tertaut hanya dapat memiliki maksimal satu klaim berstatus `approved` atau `completed`.
- Penanganan kendala serah terima dipisah eksplisit antara `disputed_at`/`dispute_reason` (dilaporkan penerima), `dispute_resolved_*` (tindak lanjut Satpam), dan `recipient_confirmed_at` (tetap hanya diisi oleh penerima).
