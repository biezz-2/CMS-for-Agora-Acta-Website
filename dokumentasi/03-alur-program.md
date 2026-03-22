# 03 - Alur Program (Flow)

Dokumen ini merangkum alur utama yang umum dibutuhkan saat pengembangan.

## 1) Website Publik: Render Halaman Tenant

Saat user membuka halaman tenant (contoh: `/demo`), frontend akan:
1. membaca `subdomain` dari URL segment,
2. memanggil API backend untuk data tenant,
3. merender komponen (Hero, Vision/Mission, Program, dll) berdasarkan data yang tersedia.

```mermaid
sequenceDiagram
  autonumber
  participant U as User/Browser
  participant F as Next.js (Tenant Page)
  participant A as Laravel API
  participant DB as MySQL

  U->>F: GET /demo
  F->>A: GET /api/demo
  A->>DB: SELECT tenant + content by tenant_id
  DB-->>A: rows
  A-->>F: { success:true, data:{...} }
  F-->>U: HTML (SSR) + komponen berdasarkan data
```

Catatan:
- Jika API mengembalikan `success=false` atau HTTP non-200, frontend menampilkan 404 “Organization not found”.

## 2) Admin: Registrasi Tenant + Admin User

Registrasi dilakukan via endpoint `POST /api/auth/register`. Backend akan:
- membuat row tenant,
- membuat user admin untuk tenant tersebut,
- mengeluarkan token Sanctum.

```mermaid
sequenceDiagram
  autonumber
  participant C as Client
  participant A as Laravel API
  participant DB as MySQL

  C->>A: POST /api/auth/register (name, subdomain, admin_email, password)
  A->>DB: INSERT tenants
  A->>DB: INSERT users (tenant_id)
  A-->>C: 201 + token (Bearer)
```

## 3) Admin: Login

Login juga membutuhkan `subdomain` agar backend dapat menemukan tenant dan membatasi user pada tenant tersebut.

```mermaid
sequenceDiagram
  autonumber
  participant C as Client
  participant A as Laravel API
  participant DB as MySQL

  C->>A: POST /api/auth/login (subdomain, email, password)
  A->>DB: SELECT tenant by subdomain
  A->>DB: SELECT user by (tenant_id, email)
  A-->>C: 200 + token (Bearer)
```

## 4) Admin: Update Konten (CRUD)

Semua endpoint admin berada di bawah `/api/admin/*` dan membutuhkan:
- `Authorization: Bearer <token>`
- konteks tenant yang valid (ditentukan middleware multi-tenant + `TenantAuthentication`)

```mermaid
sequenceDiagram
  autonumber
  participant C as Client/Admin UI
  participant A as Laravel API
  participant DB as MySQL

  C->>A: POST /api/admin/programs (Bearer token)
  A->>A: Auth:sanctum + TenantAuthentication
  A->>DB: INSERT programs (tenant_id dari tenant context)
  A-->>C: 201 + data program
```

## 5) AI Assistant: Chat

Alur AI chat:
1. User mengirim pesan dari widget.
2. Frontend memanggil `POST /api/{subdomain}/ai/chat`.
3. Backend memvalidasi payload, lalu mengirim request ke Gemini menggunakan konfigurasi tenant.

```mermaid
sequenceDiagram
  autonumber
  participant U as User
  participant F as Frontend (Widget)
  participant A as Laravel API
  participant G as Gemini

  U->>F: ketik pesan
  F->>A: POST /api/demo/ai/chat {message, history}
  A->>A: ambil gemini_api_key + prompt tenant
  A->>G: generate content
  G-->>A: response
  A-->>F: {success:true, response:"..."}
  F-->>U: tampilkan balasan
```

