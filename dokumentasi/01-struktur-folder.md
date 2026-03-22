# 01 - Struktur Folder

Dokumen ini menjelaskan struktur folder yang ada saat ini dan fungsi tiap bagian.

## Root Project

Struktur ringkas:

```text
cms-saas/
├─ backend/                 # Laravel 11 API + Filament Admin
├─ frontend/                # Next.js App Router (website publik)
├─ nginx/                   # Reverse proxy + wildcard server_name untuk subdomain lokal
├─ docker-compose.yml        # Orkestrasi layanan (app, frontend, db, nginx)
├─ README.md                # Cara menjalankan + ringkasan
├─ SPEC.md                  # Dokumen spesifikasi (sebagian perlu diselaraskan dengan kode)
└─ dokumentasi/             # Dokumentasi pengembangan lanjutan (folder ini)
```

## Backend (`backend/`)

Tujuan: melayani API publik (untuk website) dan API admin (untuk CMS), serta panel admin Filament.

Folder kunci:

```text
backend/
├─ app/
│  ├─ Http/
│  │  ├─ Controllers/Api/        # Controller API (public/auth/admin)
│  │  └─ Middleware/             # Multi-tenant + proteksi tenant
│  ├─ Models/                    # Eloquent models per tabel
│  └─ Services/                  # Business logic (Tenant/Content/Gemini)
├─ bootstrap/app.php             # Registrasi routing + prepend middleware multi-tenant untuk group api
├─ config/                       # Konfigurasi laravel (auth, cors, sanctum, database, dll)
├─ database/
│  ├─ migrations/                # Skema DB (tenants, users, konten, tokens, cache, dll)
│  └─ seeders/                   # Seed data awal
├─ public/index.php              # Entry HTTP
└─ routes/api.php                # Definisi endpoint API
```

File yang sering dibuka:
- `routes/api.php` untuk melihat endpoint.
- `app/Http/Middleware/MultiTenantMiddleware.php` untuk cara resolve tenant.
- `app/Services/*` untuk logic bisnis & integrasi AI.

## Frontend (`frontend/`)

Tujuan: menampilkan halaman landing serta halaman tenant (profil organisasi) dan komponen UI.

Struktur ringkas:

```text
frontend/
├─ src/
│  ├─ app/
│  │  ├─ (public)/
│  │  │  └─ [subdomain]/page.tsx  # Halaman tenant berbasis segment URL (contoh: /demo)
│  │  ├─ api/ai/chat/route.ts     # Route API Next (proxy ke backend) (perlu dicek konflik rewrite)
│  │  ├─ layout.tsx               # Root layout
│  │  └─ page.tsx                 # Landing page
│  ├─ components/                 # Komponen UI (Hero, Globe, FAQ, dll)
│  ├─ lib/api.ts                  # Client fetch ke backend API
│  └─ types/                      # TypeScript types
├─ next.config.js                 # Konfigurasi Next (images + rewrites /api/*)
├─ package.json                   # Scripts + dependency versi aktual
└─ .env.example                   # Template env
```

File yang sering dibuka:
- `src/lib/api.ts` untuk kontrak data yang dipakai UI.
- `src/app/(public)/[subdomain]/page.tsx` untuk alur render tenant.
- `next.config.js` untuk rewrite/proxy API.

## Nginx (`nginx/`)

Tujuan: reverse proxy untuk mengarahkan:
- request web ke Next.js
- request `/api/*` ke Laravel API
- mendukung host wildcard subdomain untuk dev lokal (`*.cms-saas.local`)

Struktur ringkas:

```text
nginx/
├─ nginx.conf                 # Konfigurasi utama
└─ conf.d/
   ├─ frontend.conf           # vhost cms-saas.local + wildcard subdomain
   └─ api.conf                # vhost api.cms-saas.local
```

