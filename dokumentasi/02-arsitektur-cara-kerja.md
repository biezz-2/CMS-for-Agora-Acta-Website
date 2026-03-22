# 02 - Arsitektur & Cara Kerja

Dokumen ini menjelaskan cara sistem bekerja dari sisi request routing, multi-tenant, dan batasan komponen.

## Komponen Utama

- **Frontend (Next.js)**: menampilkan landing page + halaman tenant (profil organisasi) dan memanggil API backend untuk mengambil data.
- **Backend (Laravel)**: menyediakan API publik + API admin, serta panel admin Filament.
- **Database (MySQL)**: menyimpan data tenant, user, dan konten.
- **Reverse Proxy (Nginx)**: meneruskan request web ke frontend dan request `/api/*` ke backend.

```mermaid
flowchart LR
  subgraph Client
    U[Browser]
  end

  subgraph Infra
    N[Nginx]
  end

  subgraph App
    F[Next.js]
    B[Laravel API]
  end

  subgraph Data
    DB[(MySQL)]
  end

  U --> N
  N --> F
  N -->|/api/*| B
  B --> DB
```

## Multi-Tenant: Bagaimana Tenant Ditentukan

Di backend, tenant context ditentukan oleh middleware `MultiTenantMiddleware` yang otomatis dipasang ke group `api` (lihat `bootstrap/app.php`).

Sumber identitas tenant:
1. **Host header**: jika host seperti `demo.cms-saas.local`, maka subdomain dianggap `demo`.
2. **Header fallback**: `X-Tenant-Subdomain` (berguna untuk dev saat tidak pakai wildcard domain).

### Catatan Implementasi Penting

- Middleware backend *tidak membaca* parameter route `{subdomain}` untuk menentukan tenant; dia membaca host/header.
- Karena itu, untuk request ke endpoint seperti `GET /api/{subdomain}/hero`, pastikan host subdomain dan `{subdomain}` konsisten (atau gunakan `X-Tenant-Subdomain`).

## Batasan & Kontrak Antar Komponen

### Frontend → Backend (Public Content)

Frontend mengambil data tenant menggunakan API:
- satu call agregat: `GET /api/{subdomain}`
- atau per-section: `GET /api/{subdomain}/hero`, `.../programs`, dst.

Kontrak data utama biasanya mengikuti pola:
- `success: boolean`
- `data: object | array | null`

### Frontend → Backend (AI Chat)

AI chat dipanggil via backend:
- `POST /api/{subdomain}/ai/chat`

Backend memakai konfigurasi tenant:
- `ai_enabled`
- `gemini_api_key`
- `gemini_prompt`

## Autentikasi Admin (Sanctum)

Backend menggunakan **Laravel Sanctum Personal Access Token**:
- Login/register menghasilkan token string.
- Request admin memakai header:
  - `Authorization: Bearer <token>`

Selain auth, route admin juga melewati middleware `TenantAuthentication` untuk memastikan user memang milik tenant yang sedang diakses.

## Cara Route Dipetakan (Ringkas)

```mermaid
flowchart TD
  R[Request /api/*] --> M[MultiTenantMiddleware]
  M -->|tenant ditemukan| C[Controller]
  M -->|tenant null| E[EnsureTenantExists (untuk route tertentu)]
  C --> S[Services (TenantService/ContentService/GeminiService)]
  S --> DB[(Database)]
```

