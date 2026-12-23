# Diagram Sistem Portal Unit Bahasa

Folder ini berisi diagram rancangan Portal Resmi Unit Bahasa.

## Daftar diagram

| Diagram | File |
| --- | --- |
| Use Case Diagram | [use-case.md](use-case.md) |
| Flowchart | [flowchart.md](flowchart.md) |
| Entity Relationship Diagram | [erd.md](erd.md) |
| System Architecture | [system-architecture.md](system-architecture.md) |

Setiap diagram menggunakan Mermaid dan dapat dirender langsung oleh GitHub.

## Dasar penyusunan

Diagram disusun dengan mengacu pada `docs/PRD.md`, `routes/web.php`, dan migration di `database/migrations/`.

## Catatan ERD

Relasi foreign key yang benar-benar didefinisikan oleh migration:
- `language_tests.user_id` ke `users.id`, nullable dengan `nullOnDelete`.
- `posts.user_id` ke `users.id`, nullable dengan `nullOnDelete`.

Tabel `programs`, `facilities`, dan `site_settings` tidak memiliki foreign key pada migration saat ini.
