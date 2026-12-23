# Flowchart Aplikasi

```mermaid
flowchart TD
    Start([Mulai])
    Choose{"Pilih halaman"}
    Public["Akses halaman publik"]
    Detail{"Pilih konten?"}
    Search["Cari / filter / paginasi"]
    Show["Tampilkan detail informasi"]
    Login["Buka /login"]
    Credentials["Masukkan email dan password"]
    Valid{"Autentikasi valid?"}
    Denied["Tampilkan pesan gagal"]
    Dashboard["Buka dashboard admin"]
    Role{"Role pengguna"}
    Allowed["Akses modul yang diizinkan"]
    AdminOnly["Pengaturan portal / Manajemen pengguna"]
    IsAdmin{"Admin?"}
    Forbidden["403 Forbidden"]
    CRUD["Tambah / lihat / ubah / hapus data"]
    Validate{"Validasi server berhasil?"}
    Errors["Kembalikan pesan validasi"]
    Persist["Simpan perubahan ke database"]
    Finish([Selesai])

    Start --> Choose
    Choose -->|"Beranda, profil, jadwal, informasi, program, fasilitas"| Public
    Public --> Detail
    Detail -->|"Ya"| Search --> Show --> Finish
    Detail -->|"Tidak"| Finish
    Choose -->|"Panel admin"| Login --> Credentials --> Valid
    Valid -->|"Tidak"| Denied --> Login
    Valid -->|"Ya"| Dashboard --> Role
    Role -->|"Editor atau Admin"| Allowed --> CRUD
    Role -->|"Fitur khusus Admin"| AdminOnly --> IsAdmin
    IsAdmin -->|"Tidak"| Forbidden --> Finish
    IsAdmin -->|"Ya"| CRUD
    CRUD --> Validate
    Validate -->|"Tidak"| Errors --> CRUD
    Validate -->|"Ya"| Persist --> Finish
```

## Keterangan
Flowchart memperlihatkan proses akses halaman publik, autentikasi admin, pemeriksaan role, pembatasan akses, operasi CRUD, validasi server, dan penyimpanan data.
