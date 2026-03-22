# 04 - Database (Schema & ERD)

Dokumen ini merangkum tabel utama untuk CMS multi-tenant, berdasarkan migration yang ada di `backend/database/migrations`.

## Strategi Multi-Tenant

- **Satu database, shared tables**.
- Hampir semua tabel konten memiliki kolom `tenant_id` (FK ke `tenants.id`).
- Default perilaku FK: `onDelete('cascade')`, artinya menghapus tenant akan menghapus data turunannya.

## ERD (Ringkas)

```mermaid
erDiagram
  TENANTS ||--o{ USERS : has
  TENANTS ||--o{ HERO_SECTIONS : has
  TENANTS ||--o{ VISION_MISSIONS : has
  TENANTS ||--o{ ORGANIZATION_MEMBERS : has
  TENANTS ||--o{ PROGRAMS : has
  TENANTS ||--o{ GALLERY_ITEMS : has
  TENANTS ||--o{ GLOBE_LOCATIONS : has
  TENANTS ||--o{ FAQS : has
  TENANTS ||--o{ SETTINGS : has

  TENANTS {
    bigint id PK
    string name
    string subdomain UK
    string logo_path
    string favicon_path
    string theme_primary
    string theme_accent
    boolean is_active
    text gemini_api_key
    text gemini_prompt
    boolean ai_enabled
    datetime created_at
    datetime updated_at
  }

  USERS {
    bigint id PK
    bigint tenant_id FK
    string name
    string email UK
    string password
    enum role
    datetime created_at
    datetime updated_at
  }
```

## Tabel Inti

### 1) `tenants`

Master data organisasi/tenant.

Kolom penting:
- `subdomain` (unique): identitas tenant.
- `theme_primary`, `theme_accent`: tema warna tenant.
- `ai_enabled`, `gemini_api_key`, `gemini_prompt`: konfigurasi AI per tenant.

Catatan keamanan:
- Saat ini `gemini_api_key` bertipe `text`. Jika akan production, disarankan dienkripsi (Laravel encrypted cast / custom encryption).

### 2) `users`

User admin untuk tiap tenant.

Kolom penting:
- `tenant_id`: pemisahan tenant.
- `role`: `super_admin | admin | editor` (default `admin`).

### 3) Konten Website

Semua tabel berikut memiliki `tenant_id`:

- `hero_sections`
  - `title`, `subtitle`, `cta_text`, `cta_link`
  - `background_type` (`image|video`), `background_path`, `video_url`
  - `is_active`

- `vision_missions`
  - `type` (`vision|mission`), `content`, `sort_order`

- `organization_members`
  - `name`, `position`, `photo_path`, `quote`, `description`
  - `sort_order`, `is_leader`

- `programs`
  - `title`, `description`, `icon`, `image_path`
  - `sort_order`, `is_active`

- `gallery_items`
  - `type` (`image|video`), `title`, `file_path`, `video_url`, `caption`, `sort_order`

- `globe_locations`
  - `name`, `latitude`, `longitude`, `description`, `is_active`

- `faqs`
  - `question`, `answer`, `sort_order`, `is_active`

- `settings`
  - `key`, `value`, `type` (`string|boolean|integer|json`)
  - `unique(tenant_id, key)` memastikan satu key per tenant.

## Tabel Sistem (Laravel)

Tabel berikut dibuat untuk kebutuhan framework:
- `personal_access_tokens` (Sanctum) untuk token bearer admin.
- `cache` untuk cache store.
- `sessions` untuk session store (jika dipakai).

