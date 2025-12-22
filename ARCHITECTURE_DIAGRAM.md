# 📊 Diagram Sistem Landing Page Otomatis

## 1. Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                    PPID PORTAL SYSTEM                           │
├──────────────────────┬──────────────────────┬──────────────────┤
│                      │                      │                  │
│   ADMIN PANEL        │   DATABASE           │   PUBLIC SITE    │
│   (Filament)         │                      │                  │
│                      │                      │                  │
│ ┌────────────────┐   │ ┌────────────────┐   │ ┌─────────────┐  │
│ │  User         │   │ │ users          │   │ │ Landing     │  │
│ │  Management   │   │ │                │   │ │ Pages       │  │
│ └────────┬───────┘   │ ├────────────────┤   │ └──────┬──────┘  │
│          │           │ │ id, name,      │   │        │         │
│          │           │ │ email, phone   │   │        │         │
│          ▼           │ └────────────────┘   │        ▼         │
│ ┌────────────────┐   │ ┌────────────────┐   │ ┌──────────────┐ │
│ │ Landing Page   │◄──┼─│user_landing    │───┼─│/pengguna/    │ │
│ │ Resource       │   │ │_pages          │   │ │{slug}        │ │
│ │ (Edit/Publish) │   │ ├────────────────┤   │ └──────────────┘ │
│ └────────────────┘   │ │ id, user_id,   │   │                  │
│                      │ │ title, slug,   │   │                  │
│                      │ │ logo, banner,  │   │                  │
│                      │ │ is_published   │   │                  │
│                      │ │ meta_* fields  │   │                  │
│                      │ └────────────────┘   │                  │
│                      │                      │                  │
└──────────────────────┴──────────────────────┴──────────────────┘
```

## 2. Data Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                     USER LIFECYCLE                              │
└─────────────────────────────────────────────────────────────────┘

[STEP 1] Admin Creates User
┌─────────────────────────┐
│  Filament Admin Panel   │
│  - Click "Create User"  │
│  - Fill user info       │
│  - Click Save           │
└────────────┬────────────┘
             │
             ▼
      ┌──────────────┐
      │ User Model   │
      │ boot() runs  │
      └────────┬─────┘
               │
               ▼
       ┌─────────────────────────┐
       │ UserObserver→created()  │
       │ (auto-trigger)          │
       └────────┬────────────────┘
                │
                ▼
    ┌───────────────────────────────┐
    │ Generate UserLandingPage      │
    │ - slug: user-id-123           │
    │ - title: User Name            │
    │ - is_published: false (draft) │
    │ - Save to DB                  │
    └────────┬──────────────────────┘
             │
    ┌────────┴────────────────────────────┐
    │                                     │
    ▼                                     ▼
[STEP 2] Admin Panel                [STEP 3] Public Access
┌──────────────────────────┐         ┌─────────────────────┐
│ Landing Pages Resource   │         │ Try access landing  │
│ - List landing pages     │         │ /pengguna/user-123  │
│ - Click Edit             │         │ Result: 404 ✗       │
│ - Upload logo/banner     │         │ (not published yet) │
│ - Write description      │         └─────────────────────┘
│ - Set SEO metadata       │
│ - CLICK PUBLISH ✓        │
└────────┬─────────────────┘
         │
         ▼
    ┌──────────────────────┐
    │ is_published = true  │
    │ Update in DB         │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Public Can Access ✓      │
    │ /pengguna/user-slug      │
    │ - Display landing page   │
    │ - Show user info         │
    │ - Show PPID posts        │
    │ - Show contact           │
    └──────────────────────────┘

[STEP 4] User Management
         │
    ┌────┴─────────────────┬────────────────┐
    ▼                      ▼                ▼
UPDATE USER           DELETE USER      RESTORE USER
Update Name      Auto-Delete Landing  Restore Landing
│                │                   │
▼                ▼                   ▼
Observer→    Cascade              (Config-dependent)
updated()     Delete
│             │
▼             ▼
Update Title  Remove from DB
```

## 3. Database Relationships

```
┌──────────────────┐
│    users         │
├──────────────────┤
│ id (PK)      ◄───┼──────────────┐
│ name             │              │
│ email            │              │
│ password         │              │
│ phone            │              │
│ role             │              │
│ created_at       │              │
│ updated_at       │              │
│ deleted_at       │              │
└──────────────────┘              │
                                  │ 1:1 Relationship
                                  │ (user_id FK)
                                  │
        ┌─────────────────────────┘
        │
        ▼
┌──────────────────────────────┐
│  user_landing_pages          │
├──────────────────────────────┤
│ id (PK)                      │
│ user_id (FK) ───────────────►│ References users.id
│ title                        │ Cascade Delete
│ slug (UNIQUE)                │
│ description                  │
│ logo                         │
│ banner_image                 │
│ is_published                 │
│ meta_title                   │
│ meta_description             │
│ meta_keywords                │
│ created_at                   │
│ updated_at                   │
│                              │
│ INDEXES:                     │
│ - user_id (Fast Lookup)      │
│ - slug (Route Lookup)        │
└──────────────────────────────┘
```

## 4. Observer Pattern Flow

```
┌─────────────────────────────────────────────────────────────────┐
│              LARAVEL OBSERVER PATTERN                           │
│                   (UserObserver.php)                            │
└─────────────────────────────────────────────────────────────────┘

USER MODEL EVENTS:

┌─────────────┐    ┌─────────────┐    ┌──────────────┐
│  Creating   │───►│  Created    │───►│   Updating   │
│  Event      │    │  Event      │    │   Event      │
└─────────────┘    └──────┬──────┘    └──────┬───────┘
                          │                   │
                  Observer→created()  Observer→updated()
                          │                   │
                          ▼                   ▼
                  ┌──────────────┐    ┌──────────────┐
                  │Create Landing│    │ Update Title │
                  │Page Auto     │    │ & Meta Field │
                  └──────────────┘    └──────────────┘

┌─────────────┐    ┌──────────────┐    ┌──────────────┐
│  Deleting   │───►│   Deleted    │───►│  ForceDeleted│
│  Event      │    │   Event      │    │   Event      │
└─────────────┘    └──────┬───────┘    └──────────────┘
                          │
                  Observer→deleted()
                          │
                          ▼
                  ┌──────────────────┐
                  │ Cascade Delete   │
                  │ Landing Page     │
                  │ (via FK)         │
                  └──────────────────┘
```

## 5. Request/Response Flow

```
CLIENT REQUEST → ROUTING → CONTROLLER → DB → VIEW → RESPONSE

PUBLIC LANDING PAGE REQUEST:

GET /pengguna/john-doe-5
│
├─ route('public.user.landing', ['slug' => 'john-doe-5'])
│  (Defined in routes/web.php)
│
▼
routes/web.php:
Route::get('/pengguna/{slug}',
  [UserLandingPageController::class, 'show'])
│
▼
UserLandingPageController@show($slug)
│
├─ Query: SELECT * FROM user_landing_pages WHERE slug = ?
│ (Check is_published = true) ✓
│
├─ Load: user relationships
│ ├─ user.email, user.phone, user.avatar
│ ├─ user.ppidPosts (limit 6)
│ └─ user.informationRequests (limit 6)
│
▼
view('public.user-landing', compact(...))
│
▼
resources/views/public/user-landing.blade.php
│
├─ Hero Section (banner + logo)
├─ About Section (description)
├─ PPID Posts Section (user's informasi publik)
├─ Information Requests (user's permohonan)
└─ Contact Section (email, phone)
│
▼
HTML Response ✓
│
▼
Browser Renders Landing Page
```

## 6. Admin Panel Workflow

```
┌─────────────────────────────────────────────────────────────────┐
│              FILAMENT ADMIN PANEL WORKFLOW                      │
└─────────────────────────────────────────────────────────────────┘

LOGIN TO ADMIN
│
▼
Dashboard → Sidebar → Landing Pages
│
├─ [LIST PAGE]
│  ├─ View all landing pages in table
│  ├─ Columns:
│  │  ├─ User Name (searchable)
│  │  ├─ Title (searchable)
│  │  ├─ Slug (copyable)
│  │  ├─ Is Published (icon)
│  │  └─ Created Date (sortable)
│  │
│  ├─ Actions:
│  │  ├─ View Button
│  │  │  └─ Opens landing page in new tab
│  │  ├─ Edit Button ◄──┐
│  │  └─ Delete Button  │
│  │                    │
│  └─ Filters           │
│     └─ Filter by Published status
│
▼
[EDIT PAGE] ◄────────────┘
│
├─ Tab 1: INFORMASI DASAR
│  ├─ Select User
│  ├─ Title (text input)
│  ├─ Slug (text input, unique validation)
│  └─ Description (textarea)
│
├─ Tab 2: MEDIA
│  ├─ Logo (file upload, image only)
│  └─ Banner Image (file upload, image only)
│
├─ Tab 3: SEO
│  ├─ Meta Title
│  ├─ Meta Description
│  └─ Meta Keywords
│
├─ Tab 4: STATUS
│  └─ Publish Toggle (checkbox)
│
▼
SAVE BUTTON
│
├─ Validate all fields
├─ Check slug uniqueness
├─ Save to database
└─ Return to list

ACTIONS FROM LIST:
├─ View ────► Opens /pengguna/{slug} in new tab
├─ Edit ────► Opens edit form
└─ Delete ──► Delete from DB (with confirmation)
```

## 7. File Structure

```
PPID-PORTAL/
│
├─ app/
│  ├─ Models/
│  │  ├─ UserLandingPage.php ............ [NEW] Landing page model
│  │  ├─ User.php ....................... [MODIFIED] Added observer & relation
│  │  └─ ... (existing models)
│  │
│  ├─ Observers/
│  │  └─ UserObserver.php ............... [NEW] Auto-generate logic
│  │
│  ├─ Http/Controllers/
│  │  ├─ UserLandingPageController.php .. [NEW] Landing page display
│  │  ├─ PublicController.php
│  │  └─ ... (existing controllers)
│  │
│  ├─ Filament/Resources/
│  │  ├─ UserLandingPageResource.php .... [NEW] Admin panel resource
│  │  └─ ... (existing resources)
│  │
│  └─ Console/Commands/
│     └─ GenerateUserLandingPages.php ... [NEW] Command to generate
│
├─ database/
│  ├─ migrations/
│  │  └─ 2025_12_22_000000_create_...php [NEW] Table migration
│  │
│  └─ seeders/
│     └─ UserLandingPageSeeder.php ...... [NEW] Seeder for existing users
│
├─ resources/views/
│  └─ public/
│     ├─ user-landing.blade.php ........ [NEW] Landing page template
│     └─ ... (existing views)
│
├─ routes/
│  └─ web.php ........................... [MODIFIED] Added /pengguna/{slug}
│
└─ Documentation/
   ├─ QUICK_START.md ................... [NEW] Quick start guide
   ├─ LANDING_PAGE_SETUP.md ............ [NEW] Full documentation
   └─ IMPLEMENTATION_CHECKLIST.md ...... [NEW] Checklist & testing
```

## 8. URL Routing

```
ROUTE MAPPING:

PUBLIC ROUTES:
│
├─ GET /
│  └─ PublicController@index
│     Landing page utama
│
├─ GET /pengguna/{slug} ◄─── [NEW]
│  └─ UserLandingPageController@show($slug)
│     Landing page per user
│     Example URLs:
│     - /pengguna/john-doe-5
│     - /pengguna/admin-user-1
│     - /pengguna/staff-officer-3
│
├─ GET /berita
├─ GET /berita/{slug}
├─ GET /informasi/{type}
├─ GET /informasi/{type}/{slug}
├─ GET /event
├─ GET /layanan
├─ GET /layanan/{id}
├─ GET /tentang
└─ GET /kontak

ADMIN PANEL ROUTES:
(Auto-registered by Filament)
│
├─ GET /admin
├─ GET /admin/landing-pages ◄─── [NEW]
│  └─ UserLandingPageResource List
│
├─ GET /admin/landing-pages/create
│  └─ UserLandingPageResource Create Form
│
├─ GET /admin/landing-pages/{id}/edit
│  └─ UserLandingPageResource Edit Form
│
└─ ... (other admin routes)
```

## 9. State Diagram

```
USER LANDING PAGE STATES:

┌──────────────────┐
│   CREATED        │
│  (Auto from DB)  │
└────────┬─────────┘
         │
         ▼
    ┌─────────────┐
    │   DRAFT     │ ◄─────────┐
    │ (Default)   │           │
    │ is_pub=false│           │
    └──┬──────────┘           │
       │                      │
       │ Admin publishes      │
       │                      │
       ▼                      │
    ┌──────────────┐          │
    │ PUBLISHED    │          │
    │ (Visible)    │          │
    │ is_pub=true  │          │
    └──┬───────────┘          │
       │                      │
       │ Admin unpublishes    │
       │                      │
       └──────────────────────┘

User Lifecycle:
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│ User Created │────►│Landing Page  │────►│Landing Page  │
│              │     │Created (auto)│     │Published     │
└──────────────┘     └──────────────┘     └──────────────┘
                                               │
                     User Name Changed         │
                     ║                         │
                     ▼                         │
                  Title Updated                │
                                               │
                     User Deleted               │
                     ║                         ▼
                     ▼                   Deleted (cascade)
              Landing Page Deleted       (from DB)
              (cascade delete)
```

---

**Diagram dibuat untuk visualisasi system architecture & flow**
**Refer ke documentation files untuk detail implementasi**
