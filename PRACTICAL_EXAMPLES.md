# 🎓 Contoh Penggunaan Praktis - Landing Page Otomatis Per User

## 📌 Contoh 1: Create User Baru (Auto-Generate Landing Page)

### Via Filament Admin Panel:

```
1. Login ke Filament: https://yourdomain.com/admin
2. Cari menu "Users" di sidebar
3. Click "+ Create"
4. Isi form:
   - Name: John Doe
   - Email: john@example.com
   - Password: ****
   - Phone: 08123456789
   - Role: staff
5. Click "Save"

✅ USER BERHASIL DIBUAT
✅ LANDING PAGE OTOMATIS GENERATED!
✅ LANDING PAGE DALAM DRAFT MODE (belum publik)
```

### Apa yang terjadi di backend:

```php
// User dibuat
User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('password'),
    'phone' => '08123456789',
    'role' => 'staff'
]);

// Trigger: UserObserver@created() event
// Auto-generate landing page:
UserLandingPage::create([
    'user_id' => 1,  // Auto dari user yang baru dibuat
    'title' => 'John Doe',
    'slug' => 'john-doe-1',
    'description' => 'Landing page untuk John Doe',
    'is_published' => false,  // Draft
    'meta_title' => 'John Doe',
    'meta_description' => 'Halaman resmi dari John Doe',
]);
```

### Cek Landing Page di Admin:

```
1. Filament → Landing Pages
2. Lihat "John Doe" di list
3. Status: Not Published (icon)
4. Slug: john-doe-1
```

---

## 📌 Contoh 2: Customize Landing Page

### Edit Landing Page di Filament:

```
1. Filament → Landing Pages
2. Click "Edit" pada "John Doe"
3. Form tampil dengan tab:

   [INFORMASI DASAR]
   - Title: John Doe
   - Slug: john-doe-1
   - Description: Kepala Departemen Informasi & Dokumentasi

   [MEDIA]
   - Upload Logo: (pilih file png/jpg)
   - Upload Banner: (pilih file png/jpg)

   [SEO]
   - Meta Title: John Doe - PPID Portal
   - Meta Description: Halaman resmi John Doe, Kepala Departemen
   - Meta Keywords: john, doe, departemen, informasi

   [STATUS]
   - ☑ Publikasikan (checkbox terpilih untuk publish)

4. Click "Save"
```

### Hasil:

```
✅ Landing page diupdate
✅ Siap untuk dipublikasikan
✅ Data tersimpan di database
```

---

## 📌 Contoh 3: Publish Landing Page

### Klik Publish di Admin:

```
BEFORE:
┌─ Landing Page: John Doe
│  ├─ is_published: false ❌
│  └─ Status: DRAFT
│
└─ Public Access: GET /pengguna/john-doe-1
   └─ Result: 404 Not Found ❌

AFTER PUBLISH:
┌─ Landing Page: John Doe
│  ├─ is_published: true ✓
│  └─ Status: PUBLISHED
│
└─ Public Access: GET /pengguna/john-doe-1
   └─ Result: 200 OK + Display Landing Page ✓
```

### Langkah-langkah:

```
1. Filament → Landing Pages
2. Click "Edit" pada "John Doe"
3. Cari section [STATUS]
4. Toggle: ☑ Publikasikan
5. Click "Save"

SELESAI! Landing page sekarang public!
```

---

## 📌 Contoh 4: Access Landing Page di Public

### URL Landing Page:

```
Setelah dipublikasi, akses di:
https://yourdomain.com/pengguna/john-doe-1

Atau copy link dari Filament:
1. Filament → Landing Pages
2. Click "View" button
3. Opens in new tab: /pengguna/john-doe-1
```

### Apa yang ditampilkan:

```
LANDING PAGE LAYOUT:
┌─────────────────────────────────────────────┐
│  HERO SECTION                               │
│  [  Banner Image Background  ]              │
│  ┌─────────────────────────────────────┐   │
│  │        [   Logo Circular   ]        │   │
│  │         John Doe                    │   │
│  │  Kepala Departemen Informasi       │   │
│  └─────────────────────────────────────┘   │
└─────────────────────────────────────────────┘

┌─────────────────────────────────────────────┐
│ ABOUT SECTION                               │
│ Tentang                                     │
│ ─────────────────────────────────────────── │
│ Kepala Departemen Informasi & Dokumentasi  │
│ (20 tahun pengalaman di bidang informasi)  │
└─────────────────────────────────────────────┘

┌─────────────────────────────────────────────┐
│ INFORMASI PUBLIK SECTION                    │
│ 📄 Informasi Publik                        │
│ ─────────────────────────────────────────── │
│ [Card 1] Title 1                           │
│ [Card 2] Title 2                           │
│ [Card 3] Title 3                           │
│ ... (max 6)                                │
└─────────────────────────────────────────────┘

┌─────────────────────────────────────────────┐
│ PERMOHONAN INFORMASI SECTION                │
│ 📧 Permohonan Informasi                    │
│ ─────────────────────────────────────────── │
│ Table:                                      │
│ [Nomor | Tanggal | Status | Informasi]    │
│ [ID-1  | 1 Jan   | Done   | Data A    ]   │
│ [ID-2  | 5 Jan   | Done   | Data B    ]   │
└─────────────────────────────────────────────┘

┌─────────────────────────────────────────────┐
│ CONTACT SECTION                             │
│ 📞 Hubungi Kami                            │
│ ─────────────────────────────────────────── │
│ 📧 Email: john@example.com                 │
│ 📱 Telepon: 08123456789                    │
└─────────────────────────────────────────────┘
```

---

## 📌 Contoh 5: Update User Name (Auto-Update Landing Page)

### Skenario:

```
Admin mengubah nama user dari "John Doe" menjadi "John William Doe"
```

### Langkah:

```
1. Filament → Users
2. Edit user "John Doe"
3. Ubah field Name: "John William Doe"
4. Click Save
```

### Apa yang terjadi otomatis:

```
UserObserver@updated() event triggered:
├─ Cek: apakah 'name' berubah?
│  ├─ Ya ✓
│  │  └─ UPDATE landing page title
│  │     title = 'John William Doe'
│  │     meta_title = 'John William Doe'
│  │
│  │  Catatan: Slug TIDAK berubah otomatis
│  │  (untuk maintain URL consistency)
│  │
│  └─ Tidak ✗
│     └─ No action

HASIL:
✅ User name updated: John Doe → John William Doe
✅ Landing page title updated otomatis
✅ URL tetap: /pengguna/john-doe-1 (tidak berubah)
```

---

## 📌 Contoh 6: Delete User (Auto-Delete Landing Page)

### Skenario:

```
Admin ingin hapus user "John Doe" dari sistem
```

### Langkah:

```
1. Filament → Users
2. Click "Delete" pada "John Doe"
3. Confirm popup: "Yakin ingin hapus?"
4. Click "Yes, Delete"
```

### Apa yang terjadi otomatis:

```
User Model delete() triggered:
├─ UserObserver@deleted() event
│  └─ Database cascade delete
│     └─ user_landing_pages WHERE user_id = 1
│        └─ DELETE all landing pages
│
├─ user_landing_pages row dihapus dari DB
│  └─ Landing page tidak bisa diakses lagi
│     └─ GET /pengguna/john-doe-1 → 404

HASIL:
✅ User "John Doe" dihapus
✅ Landing page otomatis dihapus (cascade)
✅ No orphaned data
```

---

## 📌 Contoh 7: Generate Landing Pages untuk User Existing

### Skenario:

```
User yang dibuat SEBELUM implementasi ini tidak punya landing page.
Admin perlu generate landing pages untuk semua user existing.
```

### Solusi:

#### Opsi 1: Via Command Line

```bash
# Terminal
php artisan landing-pages:generate

# Output:
# Generating landing pages untuk users yang belum punya...
# ✓ Landing page dibuat untuk: John Doe
# ✓ Landing page dibuat untuk: Jane Smith
# ✓ Landing page dibuat untuk: Admin User
# 3 landing page berhasil dibuat!
```

#### Opsi 2: Via Seeder

```bash
# Terminal
php artisan db:seed --class=UserLandingPageSeeder

# Ini jalankan seeder yang auto-generate untuk user existing
```

#### Opsi 3: Force Regenerate (Jika perlu)

```bash
# Terminal
php artisan landing-pages:generate --force

# Regenerate untuk SEMUA user, termasuk yang sudah punya
# (akan duplicate jika sudah ada)
```

### Hasil:

```
✅ Semua user sekarang punya landing page
✅ Slug otomatis generate: user-name-{id}
✅ Landing page ready to publish
```

---

## 📌 Contoh 8: Preview Landing Page Sebagai Admin

### Langkah:

```
1. Filament → Landing Pages
2. Lihat list landing pages
3. Click "View" button pada any landing page
4. Opens: /pengguna/{slug} in new tab
5. Preview landing page
```

### Hasil:

```
✓ Bisa preview sebelum publish
✓ Cek display & layout
✓ Confirm konten yang ditampilkan
✓ Back to edit jika perlu changes
```

---

## 📌 Contoh 9: Customize View Template

### Skenario:

```
Admin ingin menambah section "Pengalaman Kerja" di landing page.
```

### File yang diubah:

```
resources/views/public/user-landing.blade.php
```

### Langkah:

1. **Buka file:**

```php
// resources/views/public/user-landing.blade.php
```

2. **Cari section "Contact Section":**

```php
<!-- Contact Section -->
<section class="contact-section mb-5">
    ...
</section>
```

3. **Tambah section baru sebelumnya:**

```php
<!-- Experience Section -->
@if($user->experience) <!-- Assuming ada relasi user.experience -->
    <section class="experience-section mb-5">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h2 class="section-title">Pengalaman Kerja</h2>
                <div class="experience-list">
                    @foreach($user->experience as $exp)
                        <div class="experience-item mb-4">
                            <h4>{{ $exp->position }}</h4>
                            <p class="text-muted">{{ $exp->company }} ({{ $exp->year_start }} - {{ $exp->year_end }})</p>
                            <p>{{ $exp->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

<!-- Contact Section -->
<section class="contact-section mb-5">
    ...
</section>
```

4. **Update controller untuk pass data:**

```php
// app/Http/Controllers/UserLandingPageController.php

public function show($slug)
{
    $landingPage = UserLandingPage::where('slug', $slug)
        ->published()
        ->firstOrFail();

    $user = $landingPage->user;
    $experience = $user->experience()->get(); // Tambah ini

    // ... existing code ...

    return view('public.user-landing', compact(
        'landingPage',
        'user',
        'experience', // Tambah ini
        // ... other variables ...
    ));
}
```

5. **Save & Test**

```
Visit: /pengguna/{slug}
Check: Section "Pengalaman Kerja" tampil ✓
```

---

## 📌 Contoh 10: Query Landing Page via Code

### Berbagai cara query landing page:

```php
// 1. Get landing page by slug
$landingPage = UserLandingPage::where('slug', 'john-doe-1')->first();

// 2. Get published landing pages only
$published = UserLandingPage::published()->get();

// 3. Get landing page for specific user
$userLanding = UserLandingPage::where('user_id', 1)->first();

// 4. Get user from landing page
$user = $landingPage->user;

// 5. Get landing page from user
$landing = $user->landingPage;

// 6. Search landing pages
$search = UserLandingPage::where('title', 'like', '%John%')->get();

// 7. Get URL
$url = $landingPage->getPublicUrl(); // /pengguna/john-doe-1

// 8. Update landing page
$landingPage->update([
    'title' => 'John William Doe',
    'is_published' => true,
]);

// 9. Delete landing page
$landingPage->delete();

// 10. Paginate
$pages = UserLandingPage::published()->paginate(15);
```

---

## 📊 Checklist: Tahapan Implementasi

```
□ 1. Run Migration
    php artisan migrate

□ 2. Generate Landing Pages
    php artisan landing-pages:generate

□ 3. Clear Cache
    php artisan cache:clear

□ 4. Test: Create User Baru
    - Filament → Users → Create
    - Check: Filament → Landing Pages (new page created)

□ 5. Test: Edit Landing Page
    - Filament → Landing Pages → Edit
    - Upload logo & banner
    - Publish

□ 6. Test: Access Public
    - Visit: /pengguna/{slug}
    - Verify: Landing page display

□ 7. Customize (Optional)
    - Edit view template
    - Add sections as needed

□ 8. Go Live!
```

---

## 🎯 Summary

Dengan sistem ini:

-   ✅ User baru otomatis dapat landing page
-   ✅ Admin mudah customize via Filament
-   ✅ Public dapat akses dengan URL: `/pengguna/{slug}`
-   ✅ Fully automated, no manual work
-   ✅ Professional & scalable solution

**Selamat! Sistem landing page otomatis sudah siap digunakan! 🚀**
