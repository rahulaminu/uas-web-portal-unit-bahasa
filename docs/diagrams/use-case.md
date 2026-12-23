# Use Case Diagram

```mermaid
flowchart LR
    Guest["Pengunjung / Guest"]
    Editor["Editor"]
    Admin["Admin"]

    subgraph Public["Portal Publik"]
      Home["Beranda"]
      Profile["Profil & Visi-Misi"]
      Schedule["Jadwal Tes & Tarif"]
      Info["Berita & Pengumuman"]
      Programs["Program Layanan"]
      Facilities["Fasilitas"]
    end

    subgraph AdminPanel["Panel Admin /admin"]
      Login["Login"]
      Dashboard["Dashboard"]
      Content["Kelola Berita & Pengumuman"]
      Tests["Kelola Jadwal Tes & Tarif"]
      ProgramCRUD["Kelola Program"]
      FacilityCRUD["Kelola Fasilitas"]
      Settings["Pengaturan Portal"]
      Users["Manajemen Pengguna"]
    end

    Guest --> Home
    Guest --> Profile
    Guest --> Schedule
    Guest --> Info
    Guest --> Programs
    Guest --> Facilities

    Editor --> Login
    Admin --> Login
    Login --> Dashboard
    Dashboard --> Content
    Dashboard --> Tests
    Dashboard --> ProgramCRUD
    Dashboard --> FacilityCRUD
    Dashboard --> Settings
    Dashboard --> Users

    Editor --> Content
    Editor --> Tests
    Editor --> ProgramCRUD
    Editor --> FacilityCRUD
    Admin --> Content
    Admin --> Tests
    Admin --> ProgramCRUD
    Admin --> FacilityCRUD
    Admin --> Settings
    Admin --> Users

    Editor -. "403 Forbidden" .-> Settings
    Editor -. "403 Forbidden" .-> Users
```

## Keterangan
- Guest dapat mengakses seluruh halaman publik tanpa login.
- Admin dan Editor login untuk membuka panel admin.
- Admin memiliki akses penuh.
- Editor dapat mengelola informasi, jadwal tes, program, dan fasilitas.
- Editor ditolak dengan HTTP 403 saat membuka pengaturan portal dan manajemen pengguna.
