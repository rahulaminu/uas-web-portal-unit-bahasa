# Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        varchar role
        timestamp created_at
        timestamp updated_at
    }

    LANGUAGE_TESTS {
        bigint id PK
        varchar title
        varchar slug UK
        varchar test_type
        date schedule_date
        time start_time
        time end_time
        varchar mode
        varchar location
        int quota
        int registered_count
        int fee_internal
        int fee_external
        text requirements
        text description
        varchar registration_link
        varchar thumbnail
        varchar status
        boolean is_published
        bigint user_id FK
        timestamp created_at
        timestamp updated_at
    }

    POSTS {
        bigint id PK
        varchar title
        varchar slug UK
        varchar type
        text excerpt
        text content
        varchar thumbnail
        boolean is_published
        timestamp published_at
        bigint user_id FK
        timestamp created_at
        timestamp updated_at
    }

    PROGRAMS {
        bigint id PK
        varchar name
        varchar slug UK
        varchar category
        varchar target_audience
        text summary
        text description
        varchar thumbnail
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    FACILITIES {
        bigint id PK
        varchar name
        varchar slug UK
        varchar location
        int capacity
        text description
        varchar image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    SITE_SETTINGS {
        bigint id PK
        varchar key UK
        text value
        timestamp created_at
        timestamp updated_at
    }

    USERS o|--o{ LANGUAGE_TESTS : creates
    USERS o|--o{ POSTS : authors
```

## Keterangan
- users menyimpan akun dan role Admin/Editor.
- language_tests menyimpan jadwal tes, kuota, status, dan tarif.
- posts menyimpan berita dan pengumuman.
- programs menyimpan program layanan bahasa.
- facilities menyimpan fasilitas Unit Bahasa.
- site_settings menyimpan konfigurasi konten portal.
- Relasi users ke language_tests dan posts bersifat opsional karena user_id nullable dan menggunakan nullOnDelete.
- ERD mengikuti migration saat ini. programs, facilities, dan site_settings belum memiliki foreign key.
