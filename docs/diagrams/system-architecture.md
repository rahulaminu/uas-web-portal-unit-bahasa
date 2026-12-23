# System Architecture

```mermaid
flowchart TB
    Visitor["Pengunjung / Admin / Editor"]
    Browser["Web Browser<br/>Desktop & Mobile"]
    Vercel["Vercel Deployment<br/>Laravel 13 Application"]

    subgraph Laravel["Laravel 13"]
      Routes["Web Routes"]
      Middleware["Middleware<br/>guest / auth / role:admin"]
      Controllers["Controllers"]
      Models["Eloquent Models"]
      Validation["Server-side Validation"]
      Blade["Blade Templates"]
    end

    subgraph Frontend["Frontend"]
      Tailwind["Tailwind CSS"]
      Alpine["Alpine.js"]
      Vite["Vite Build Assets"]
    end

    subgraph Supabase["Supabase Production Services"]
      PostgreSQL[("PostgreSQL Database<br/>Data API disabled")]
      Storage[("Supabase Storage<br/>Image uploads")]
    end

    Local["Local Development<br/>PHP + Laravel + MySQL"]

    Visitor --> Browser
    Browser <-->|"HTTP / HTTPS"| Vercel
    Vercel --> Routes --> Middleware --> Controllers
    Controllers --> Validation
    Controllers --> Models
    Models <-->|"Eloquent / DB connection"| PostgreSQL
    Controllers -->|"Upload / retrieve images via Laravel Storage"| Storage
    Controllers --> Blade
    Blade --> Tailwind
    Blade --> Alpine
    Vite --> Browser
    Local -. "Development database" .-> MySQL[("MySQL")]
    Local -. "Same Laravel codebase" .-> Vercel
```

## Keterangan
- Pengguna mengakses aplikasi melalui browser.
- Vercel menjalankan aplikasi Laravel 13.
- Route meneruskan request ke middleware, controller, validasi, model, dan Blade.
- Eloquent mengakses PostgreSQL Supabase melalui koneksi database Laravel.
- Laravel Storage menangani unggahan gambar ke Supabase Storage.
- MySQL digunakan untuk pengembangan lokal, sedangkan PostgreSQL digunakan di production.
- Tailwind CSS dan Alpine.js mendukung tampilan serta interaksi frontend.
