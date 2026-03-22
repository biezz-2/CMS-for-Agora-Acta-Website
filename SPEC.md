# CMS SaaS Platform - SPEC.md

## 1. Concept & Vision

**Multi-Tenant CMS SaaS Platform** - Transformasi platform website profil organisasi/sekolah menjadi layanan SaaS yang dapat digunakan oleh banyak institusi. Setiap organisasi mendapatkan subdomain unik dan panel admin sendiri untuk mengelola konten website mereka.

**Core Identity:** Platform profesional yang menggabungkan estetika modern dengan fungsionalitas lengkap - terinspirasi dari GitHub Pages namun dengan kemampuan editing dinamis ala WordPress.

---

## 2. Design Language

### Aesthetic Direction
Modern-corporate dengan sentuhan dinamis, menggabungkan elemen profesional untuk panel admin (FilamentPHP default) dan tampilan website yang immersive dengan animasi halus.

### Color Palette

#### CMS Admin Panel (FilamentPHP)
- **Primary:** `#6366f1` (Indigo-500)
- **Secondary:** `#8b5cf6` (Violet-500)
- **Success:** `#10b981` (Emerald-500)
- **Warning:** `#f59e0b` (Amber-500)
- **Error:** `#ef4444` (Red-500)
- **Background:** `#f8fafc` (Slate-50)
- **Surface:** `#ffffff` (White)

#### Default Website Theme (Dapat dikustomisasi per tenant)
- **Primary:** `#000000` (Black)
- **Accent:** `#FFD700` (Gold)
- **Background:** `#ffffff` (White)
- **Text Primary:** `#1f2937` (Gray-800)
- **Text Secondary:** `#6b7280` (Gray-500)

### Typography
- **Headings:** Inter (Google Fonts) - Bold weight
- **Body:** Inter - Regular/Medium weight
- **Fallback:** system-ui, -apple-system, sans-serif

### Spatial System
- Base unit: 4px
- Spacing scale: 4, 8, 12, 16, 24, 32, 48, 64, 96px
- Border radius: 8px (cards), 12px (buttons), 9999px (pills)

### Motion Philosophy
- **Micro-interactions:** 150-200ms, ease-out
- **Page transitions:** 300-400ms, ease-in-out
- **3D Globe:** Continuous rotation 0.001 rad/frame
- **Scroll animations:** Intersection Observer triggered, staggered 100ms

---

## 3. Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                        DNS & Routing Layer                       │
│   *.yourdomain.com → Load Balancer → Frontend/Backend Servers   │
└─────────────────────────────────────────────────────────────────┘
                                    │
                    ┌───────────────┴───────────────┐
                    ▼                               ▼
          ┌─────────────────┐             ┌─────────────────┐
          │   Next.js 15    │             │   Laravel 11    │
          │   Frontend      │◄───────────►│   Backend API   │
          │   (Vercel)      │             │   (Forge/Docker)│
          └─────────────────┘             └────────┬────────┘
                                                   │
                    ┌──────────────────────────────┴──────────┐
                    ▼                                          ▼
          ┌─────────────────┐                      ┌─────────────────┐
          │   MySQL/        │                      │   File Storage  │
          │   PostgreSQL    │                      │   (S3/Local)    │
          │   (RDS)         │                      │                 │
          └─────────────────┘                      └─────────────────┘
```

---

## 4. Backend Architecture (Laravel 11)

### Technology Stack
- **Framework:** Laravel 11 (PHP 8.2+)
- **Admin Panel:** FilamentPHP v3
- **Database:** MySQL 8.0 / PostgreSQL 15
- **Cache:** Redis (optional)
- **Queue:** Laravel Horizon (optional)

### Directory Structure
```
backend/
├── app/
│   ├── Console/Commands/         # Custom Artisan commands
│   ├── Enums/                    # Enum classes
│   ├── Events/                   # Event classes
│   ├── Exceptions/               # Custom exceptions
│   ├── Http/
│   │   ├── Controllers/Api/      # API Controllers
│   │   ├── Middleware/           # Multi-tenant middleware
│   │   ├── Requests/             # Form requests
│   │   └── Resources/            # API Resources
│   ├── Models/                   # Eloquent models
│   ├── Observers/                # Model observers
│   ├── Policies/                 # Authorization policies
│   ├── Providers/                # Service providers
│   └── Services/                 # Business logic (Repository pattern)
│       ├── TenantService.php
│       ├── ContentService.php
│       └── GeminiService.php
├── config/
│   └── multi-tenant.php          # Tenant configuration
├── database/
│   ├── factories/                # Model factories
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── routes/
│   ├── api.php                   # API routes
│   └── web.php                   # Web routes
└── tests/
    ├── Feature/                  # Feature tests
    └── Unit/                     # Unit tests
```

### Multi-Tenant System

#### Database Schema Strategy
**Approach:** Shared database with tenant_id column (Suitable for 100-1000 tenants)

#### Core Tables

1. **tenants** - Organization/Tenant master data
```sql
- id (bigint, PK)
- name (varchar 255)
- subdomain (varchar 100, unique)
- logo_path (varchar 255, nullable)
- favicon_path (varchar 255, nullable)
- theme_primary (varchar 7, default #000000)
- theme_accent (varchar 7, default #FFD700)
- is_active (boolean, default true)
- gemini_api_key (varchar 255, nullable, encrypted)
- gemini_prompt (text, nullable)
- ai_enabled (boolean, default false)
- created_at, updated_at
```

2. **users** - Admin users per tenant
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- name (varchar 255)
- email (varchar 255)
- password (varchar)
- role (enum: super_admin, admin, editor)
- created_at, updated_at
```

3. **hero_sections** - Hero content per tenant
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- title (varchar 255)
- subtitle (text, nullable)
- cta_text (varchar 100)
- cta_link (varchar 255)
- background_type (enum: image, video)
- background_path (varchar 255, nullable)
- video_url (varchar 255, nullable)
- is_active (boolean, default true)
- created_at, updated_at
```

4. **vision_missions** - Vision & Mission
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- type (enum: vision, mission)
- content (text)
- sort_order (int, default 0)
- created_at, updated_at
```

5. **organization_members** - Kabinat/Pengurus
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- name (varchar 255)
- position (varchar 100)
- photo_path (varchar 255, nullable)
- quote (text, nullable)
- description (text, nullable)
- sort_order (int, default 0)
- is_leader (boolean, default false)
- created_at, updated_at
```

6. **programs** - Program Kerja
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- title (varchar 255)
- description (text, nullable)
- icon (varchar 50, nullable)
- image_path (varchar 255, nullable)
- sort_order (int, default 0)
- is_active (boolean, default true)
- created_at, updated_at
```

7. **gallery_items** - Galeri Foto/Video
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- type (enum: image, video)
- title (varchar 255)
- file_path (varchar 255, nullable)
- video_url (varchar 255, nullable)
- caption (text, nullable)
- sort_order (int, default 0)
- created_at, updated_at
```

8. **globe_locations** - Lokasi untuk 3D Globe
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- name (varchar 255)
- latitude (decimal 10,7)
- longitude (decimal 10,7)
- description (varchar 255, nullable)
- is_active (boolean, default true)
- created_at, updated_at
```

9. **faqs** - Frequently Asked Questions
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- question (varchar 255)
- answer (text)
- sort_order (int, default 0)
- is_active (boolean, default true)
- created_at, updated_at
```

10. **settings** - Custom settings per tenant
```sql
- id (bigint, PK)
- tenant_id (bigint, FK)
- key (varchar 100)
- value (text)
- type (enum: string, boolean, integer, json)
- created_at, updated_at
```

### API Endpoints

#### Public API (Frontend Consumption)
```
GET  /api/{subdomain}/settings          → Get tenant settings
GET  /api/{subdomain}/hero               → Get hero section
GET  /api/{subdomain}/vision-mission     → Get vision & mission
GET  /api/{subdomain}/organization       → Get organization members (kabinat)
GET  /api/{subdomain}/programs           → Get work programs
GET  /api/{subdomain}/gallery           → Get gallery items
GET  /api/{subdomain}/globe-locations   → Get globe locations
GET  /api/{subdomain}/faqs               → Get FAQs
POST /api/{subdomain}/ai/chat            → AI chat endpoint
```

#### Admin API (CMS Panel)
```
POST   /api/auth/login                   → Tenant login
POST   /api/auth/register                 → Tenant registration
GET    /api/admin/dashboard              → Dashboard stats
CRUD   /api/admin/hero                   → Manage hero
CRUD   /api/admin/vision-mission         → Manage vision/mission
CRUD   /api/admin/organization           → Manage organization members
CRUD   /api/admin/programs               → Manage programs
CRUD   /api/admin/gallery                → Manage gallery
CRUD   /api/admin/globe-locations        → Manage globe locations
CRUD   /api/admin/faqs                   → Manage FAQs
GET    /api/admin/settings               → Get settings
PUT    /api/admin/settings                → Update settings
POST   /api/admin/settings/theme          → Update theme
```

---

## 5. Frontend Architecture (Next.js 15)

### Technology Stack
- **Framework:** Next.js 15 (App Router)
- **React:** 19
- **Styling:** Tailwind CSS 3.4
- **Animation:** Framer Motion, GSAP
- **3D Globe:** COBE
- **AI:** Google Gemini SDK
- **Deployment:** Vercel

### Directory Structure
```
frontend/
├── src/
│   ├── app/
│   │   ├── (public)/              # Public website pages
│   │   │   └── [subdomain]/       # Dynamic subdomain route
│   │   │       ├── page.tsx       # Main page
│   │   │       ├── layout.tsx     # Tenant layout
│   │   │       └── globals.css
│   │   ├── api/                  # API routes
│   │   │   └── ai/
│   │   │       └── chat/route.ts # AI chat handler
│   │   ├── layout.tsx             # Root layout
│   │   └── page.tsx               # Landing page (redirect to main tenant)
│   ├── components/
│   │   ├── ui/                   # Reusable UI components
│   │   │   ├── Button.tsx
│   │   │   ├── Card.tsx
│   │   │   ├── Modal.tsx
│   │   │   └── ...
│   │   ├── Hero.tsx
│   │   ├── VisionMission.tsx
│   │   ├── OrganizationChart.tsx
│   │   ├── Programs.tsx
│   │   ├── Gallery.tsx
│   │   ├── Globe.tsx             # COBE 3D Globe
│   │   ├── AIAssistant.tsx       # Gemini Chat widget
│   │   ├── FAQ.tsx
│   │   ├── Footer.tsx
│   │   └── Navbar.tsx
│   ├── hooks/                    # Custom React hooks
│   │   ├── useTenant.ts
│   │   ├── useTheme.ts
│   │   └── useAI.ts
│   ├── lib/                      # Utilities
│   │   ├── api.ts               # API client
│   │   ├── constants.ts
│   │   └── utils.ts
│   ├── types/                    # TypeScript types
│   │   └── index.ts
│   └── styles/
│       └── globals.css
├── public/
│   └── ...
├── .env.local
├── next.config.js
├── tailwind.config.ts
└── package.json
```

### Rendering Strategy
- **Dynamic subdomain pages:** SSR with caching (revalidate: 60)
- **Static content:** ISR for improved performance
- **AI Chat:** Client-side component with streaming

---

## 6. Feature Specifications

### 6.1 Multi-Tenant User Management

#### Registration Flow
1. User visits registration page
2. Fills: Organization name, admin email, password, desired subdomain
3. System validates subdomain availability
4. Creates tenant + admin user
5. Sends verification email
6. Redirects to CMS dashboard

#### Login Flow
1. User enters subdomain (pre-filled) + credentials
2. Middleware identifies tenant from subdomain
3. Authenticates user against tenant's user table
4. Creates session/API token
5. Redirects to CMS dashboard

#### CMS Dashboard
- Statistics: Total visitors, page views, active users
- Quick actions: Edit hero, manage content
- Recent activity log

### 6.2 Content Management Features

#### Hero Section Editor
- Image/Video upload with preview
- Text inputs for title, subtitle, CTA
- Live preview toggle
- Drag-drop reordering (if multiple heroes)

#### Vision & Mission Editor
- Rich text editor for vision
- Bulleted list editor for missions
- Drag-drop reordering

#### Organization Chart (Kabinat)
- Photo upload with crop/resize
- Name, position, quote fields
- Drag-drop sorting
- Leader badge toggle
- Bulk import from CSV (future)

#### Programs Manager
- Title, description, icon picker
- Image upload for program icons
- Drag-drop sorting
- Enable/disable toggle

#### Gallery Manager
- Multi-file upload
- Image/Vimeo/YouTube support
- Caption and sort order
- Lightbox preview

#### Globe Locations
- Map picker for lat/long input
- Name and description
- Enable/disable markers
- Batch import coordinates

#### FAQ Manager
- Question/Answer pairs
- Rich text editor
- Drag-drop sorting
- Category grouping (future)

### 6.3 AI Assistant Integration

#### Setup Flow
1. Admin goes to Settings → AI Assistant
2. Enters their Google Gemini API key
3. Customizes system prompt (default provided)
4. Enables/disables feature
5. AI widget appears on public website

#### AI Chat Widget
- Floating chat button (bottom-right)
- Chat window with message history
- Context-aware responses using tenant info
- Typing indicator
- Rate limiting per session

### 6.4 Theme Customization

#### Available Options
- Primary color picker
- Accent color picker
- Font selection (3-5 options)
- Logo upload
- Favicon upload
- Custom CSS (advanced, optional)

#### Theme Preview
- Real-time preview as admin edits
- Reset to default button

---

## 7. Component Specifications

### 7.1 Hero Component
```typescript
interface HeroProps {
  data: {
    title: string;
    subtitle: string;
    ctaText: string;
    ctaLink: string;
    backgroundType: 'image' | 'video';
    backgroundUrl?: string;
    videoUrl?: string;
  };
  theme: ThemeConfig;
}

// States: Loading (skeleton), Loaded, Error
// Animation: Fade-in on load, parallax on scroll
```

### 7.2 Globe Component
```typescript
interface GlobeProps {
  locations: Array<{
    id: string;
    name: string;
    lat: number;
    lng: number;
    description?: string;
  }>;
  theme: ThemeConfig;
  autoRotate?: boolean;
}

// Features:
// - Auto-rotation when idle
// - Click markers for info popup
// - Drag to rotate manually
// - Responsive sizing
```

### 7.3 AI Assistant Component
```typescript
interface AIAssistantProps {
  apiEndpoint: string;
  tenantName: string;
  systemPrompt: string;
  theme: ThemeConfig;
}

// States: Idle, Typing, Error, Rate Limited
```

---

## 8. Security Specifications

### API Security
- CORS configuration for frontend domains
- Rate limiting: 60 requests/minute per IP
- Request validation with Laravel Form Requests
- SQL injection prevention (Eloquent ORM)
- XSS prevention (content sanitization)

### Authentication
- JWT tokens with 24h expiry
- Refresh token rotation
- Password hashing with bcrypt
- 2FA support (future)

### Data Protection
- Encrypted storage for API keys
- HTTPS only
- Secure file upload (type/size validation)
- CSP headers

---

## 9. Deployment Configuration

### Docker Setup
```yaml
# docker-compose.yml
services:
  app:
    build: ./backend
    ports:
      - "8000:8000"
    environment:
      - DB_CONNECTION=mysql
      - DB_HOST=db
    depends_on:
      - db
      - redis

  frontend:
    build: ./frontend
    ports:
      - "3000:3000"
    environment:
      - NEXT_PUBLIC_API_URL=http://app:8000

  db:
    image: mysql:8.0
    environment:
      - MYSQL_ROOT_PASSWORD=secret
      - MYSQL_DATABASE=cms_saas
```

### Vercel Configuration (frontend)
```json
{
  "rewrites": [
    { "source": "/api/:path*", "destination": "https://api.yourdomain.com/:path*" }
  ],
  "headers": [
    {
      "source": "/api/:path*",
      "headers": [
        { "key": "Access-Control-Allow-Origin", "value": "https://*.yourdomain.com" }
      ]
    }
  ]
}
```

### Laravel Forge Recipe
- Nginx configuration with wildcard subdomain support
- Queue worker setup
- Scheduler configuration
- SSL certificate auto-renewal

---

## 10. File Structure Summary

```
cms-saas/
├── SPEC.md                       # This specification
├── backend/                      # Laravel 11 application
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── .env.example
│   ├── composer.json
│   └── Dockerfile
├── frontend/                     # Next.js 15 application
│   ├── src/
│   ├── public/
│   ├── .env.example
│   ├── next.config.js
│   ├── package.json
│   └── Dockerfile
├── docker-compose.yml            # Full stack Docker
├── .env.example                  # Environment template
└── README.md                     # Setup instructions
```

---

## 11. Testing Checklist

### Functional Testing
- [ ] Tenant registration and login
- [ ] Subdomain routing works correctly
- [ ] All CRUD operations in CMS
- [ ] API returns correct tenant data
- [ ] Theme customization applies
- [ ] 3D Globe renders with markers
- [ ] AI chat responds contextually
- [ ] Gallery image/video display
- [ ] FAQ accordion functionality

### Performance Testing
- [ ] Page load time < 3s
- [ ] API response time < 500ms
- [ ] Globe renders without lag
- [ ] Image upload handles large files

### Security Testing
- [ ] SQL injection prevention
- [ ] XSS prevention
- [ ] CSRF protection
- [ ] Rate limiting active
- [ ] File upload validation

---

## 12. Future Enhancements (Nice to Have)

1. **White-label Custom Domains** - Allow tenants to use their own domain
2. **Template Marketplace** - Pre-built templates users can select
3. **Analytics Dashboard** - Visitor tracking with charts
4. **Email Automation** - Newsletter integration
5. **Multi-language Support** - i18n for each tenant
6. **Mobile App** - Companion mobile app
7. **API Access** - Public API for developers
8. **Webhook Integration** - Event notifications

---

*Document Version: 1.0*
*Last Updated: 2026-03-19*
