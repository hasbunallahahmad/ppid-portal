# Sistem Otomatis Generate Landing Page Per User

Dokumentasi untuk fitur otomatis generate landing page publik untuk setiap user di aplikasi PPID Portal.

## 📋 Daftar Fitur

1. **Auto-Generate Landing Page**: Setiap user yang dibuat akan otomatis mendapat landing page
2. **Customizable**: Admin dapat mengedit title, logo, banner, dan deskripsi
3. **SEO Ready**: Support meta tags (title, description, keywords)
4. **Publikasi Control**: Admin dapat mengontrol kapan landing page dipublikasikan
5. **User-Specific Content**: Landing page menampilkan konten user (PPID Posts, Information Requests)

## 🚀 Setup Instructions

### 1. Run Migration

```bash
php artisan migrate
```

Ini akan membuat tabel `user_landing_pages` dengan kolom:

-   `id`: Primary key
-   `user_id`: Foreign key ke users table (cascade delete)
-   `title`: Judul landing page
-   `slug`: URL-friendly identifier (unique)
-   `description`: Deskripsi landing page
-   `logo`: File path untuk logo
-   `banner_image`: File path untuk banner
-   `is_published`: Boolean untuk publikasi status
-   `meta_title`, `meta_description`, `meta_keywords`: SEO fields
-   `timestamps`: created_at, updated_at

### 2. Run Seeder (Untuk Generate Landing Pages ke User Existing)

Jika Anda sudah punya users yang dibuat sebelum implementasi ini:

```bash
# Run specific seeder
php artisan db:seed --class=UserLandingPageSeeder

# Atau gunakan command
php artisan landing-pages:generate

# Force regenerate untuk semua user
php artisan landing-pages:generate --force
```

### 3. Cara Kerja Otomatis

#### Saat User Baru Dibuat:

-   Observer `UserObserver` akan otomatis trigger
-   Landing page dibuat otomatis dengan:
    -   `title`: Sama dengan nama user
    -   `slug`: `nama-user-{user_id}` (contoh: `john-doe-5`)
    -   `description`: Default description
    -   `is_published`: false (tidak publik sampai di-publish)

#### Saat User Dihapus:

-   Landing page akan dihapus otomatis (cascade delete)

#### Saat User Name Diubah:

-   Landing page title akan diupdate otomatis

## 🌐 URL Structure

Setelah landing page dipublikasikan, dapat diakses di:

```
https://yourdomain.com/pengguna/{slug}

Contoh:
https://ppid-portal.local/pengguna/john-doe-5
```

## 👨‍💼 Admin Panel - Mengelola Landing Pages

### Menu Filament

-   Navigasi ke: **Landing Pages** di sidebar
-   Di sini admin dapat:
    -   ✏️ Edit judul, slug, deskripsi
    -   📷 Upload logo dan banner
    -   🔍 Manage SEO metadata
    -   ✅ Publikasikan/unpublikasi
    -   🗑️ Hapus landing page
    -   👁️ Preview landing page

### Langkah-langkah Edit Landing Page:

1. Login ke Admin Panel Filament
2. Klik **Landing Pages** di sidebar
3. Klik **Edit** pada user yang ingin diubah
4. Update informasi:
    - **Informasi Dasar**: Title, slug, deskripsi
    - **Media**: Upload logo (circular) dan banner
    - **SEO**: Meta title, description, keywords
    - **Status**: Toggle untuk publikasikan
5. Klik **Save**

## 📝 Customization

### Ubah Template View

File: `resources/views/public/user-landing.blade.php`

Sections yang bisa dikustomisasi:

-   Hero section (banner & logo)
-   About section
-   PPID Posts section
-   Information Requests section
-   Contact section

### Ubah Slug Format

Edit di `app/Observers/UserObserver.php`, baris:

```php
$slug = Str::slug($user->name) . '-' . $user->id;
```

Contoh format lain:

```php
$slug = Str::slug($user->name); // Hanya nama (perlu validasi unique)
$slug = Str::slug($user->email); // Dari email
$slug = 'user-' . strtolower(Str::random(10)); // Random string
```

### Ubah Content yang Ditampilkan

Edit di `app/Http/Controllers/UserLandingPageController.php`, method `show()`:

```php
public function show($slug)
{
    // ... existing code ...

    // Tambahkan relasi baru
    $services = $user->services()->limit(6)->get(); // Contoh

    return view('public.user-landing', compact(
        'landingPage',
        'user',
        'services', // Tambahkan variable baru
        // ... variables lain ...
    ));
}
```

Kemudian di view, tambahkan section baru.

## 🔧 Troubleshooting

### Landing Page Tidak Muncul

**Cek:**

1. User sudah dibuat setelah migration? (Auto-generated)
2. Landing page sudah dipublikasi? (`is_published = true`)
3. Slug sesuai di URL? (`/pengguna/slug-nya`)

**Solusi:**

```bash
# Regenerate semua landing pages
php artisan landing-pages:generate --force
```

### Slug Duplicate Error

Jika ada error "slug sudah ada", caranya:

1. Edit via Filament admin panel
2. Ubah slug menjadi unik (berbeda)

### Observer Tidak Triggered

Pastikan:

1. `User` model memiliki method `boot()` dengan `static::observe(UserObserver::class);`
2. File `app/Observers/UserObserver.php` sudah ada
3. Sudah clear cache: `php artisan cache:clear`

## 📊 Database Schema

```sql
Table: user_landing_pages
├── id (Primary Key)
├── user_id (Foreign Key → users.id) CASCADE
├── title (VARCHAR 255)
├── slug (VARCHAR 255, UNIQUE)
├── description (TEXT)
├── logo (VARCHAR 255)
├── banner_image (VARCHAR 255)
├── is_published (BOOLEAN)
├── meta_title (VARCHAR 255)
├── meta_description (TEXT)
├── meta_keywords (VARCHAR 255)
├── created_at (TIMESTAMP)
└── updated_at (TIMESTAMP)

Indexes:
- user_id
- slug
```

## 🎯 Usage Examples

### Create User (Auto-generate Landing Page)

```php
// Via Filament (automatic)
// Via Code
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('password'),
    'role' => 'staff'
]);
// Landing page automatically created!

// Access the landing page
echo $user->landingPage->getPublicUrl();
// Output: http://domain.com/pengguna/john-doe-123
```

### Get Landing Page Info

```php
$user = User::find(1);

// Get landing page
$landingPage = $user->landingPage;

// Check if published
if ($landingPage->is_published) {
    echo "Available at: " . $landingPage->getPublicUrl();
}

// Update landing page
$landingPage->update([
    'title' => 'New Title',
    'is_published' => true,
]);
```

### Query Landing Pages

```php
// Get all published landing pages
$pages = UserLandingPage::published()->get();

// Get landing page by slug
$page = UserLandingPage::where('slug', 'john-doe-1')->first();

// Search by user
$page = UserLandingPage::where('user_id', 1)->first();
```

## 🔐 Security

-   Landing pages hanya publik jika `is_published = true`
-   Admin dapat mengontrol visibilitas
-   User data tidak terpublikasi otomatis
-   CSRF protection built-in dengan Blade

## 📱 Responsive Design

Landing page view sudah responsive:

-   Mobile-friendly
-   Bootstrap 5 grid system
-   Flexible image sizing

## 🚦 Next Steps

### Opsional Enhancements:

1. **Add Statistics Dashboard**

    - View count per landing page
    - Track visitors

2. **Email Notifications**

    - Notify user ketika landing page di-publish
    - Admin approval workflow

3. **Custom Sections**

    - Allow users to customize their landing pages
    - Add widgets/blocks

4. **Social Media Integration**

    - Display social media feeds
    - Add sharing buttons

5. **Analytics**

    - Track page views
    - Visitor metrics

6. **API Endpoint**
    - Create REST API for landing pages
    - Mobile app integration

## 📞 Support

Jika ada pertanyaan atau issue, silakan:

1. Check troubleshooting section
2. Review code comments
3. Check Laravel/Filament documentation
