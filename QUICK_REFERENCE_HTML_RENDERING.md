# ⚡ Quick Reference - HTML Rendering

## 📍 Location dalam Project:

```
app/
├── Services/
│   └── HtmlPurifierService.php          ← Service class
│
config/
├── purifier.php                         ← Configuration
│
resources/
├── css/
│   └── app.css                          ← Prose styling (lines 1091+)
│
└── views/
    └── public/ppid/show.blade.php       ← Updated view (line 34)
```

---

## 🔧 Cara Pakai:

### **Di Blade (View):**

```blade
<div class="article-content fs-5 lh-lg prose prose-sm md:prose-base max-w-none">
    {!! clean($ppidPost->content, 'default') !!}
</div>
```

### **Di Controller:**

```php
use App\Services\HtmlPurifierService;

$cleanContent = HtmlPurifierService::purify($htmlContent);
```

### **Custom Config:**

```php
// Edit ini di config/purifier.php

'default' => [
    'HTML.Allowed' => 'div,b,strong,i,em,u,a[href|title],ul,ol,li,p[style],br,span[style],img[width|height|alt|src]',
    'CSS.AllowedProperties' => 'font,font-size,font-weight,font-style,font-family,text-decoration,padding-left,color,background-color,text-align',
],
```

---

## 🎨 CSS Classes:

```html
<!-- Untuk render HTML content dengan styling -->
<div class="prose prose-sm md:prose-base max-w-none">
    <!-- Content goes here -->
</div>

<!-- Size variants -->
.prose-sm
<!-- Small -->
.prose-base
<!-- Base/Medium -->
.prose-lg
<!-- Large -->

<!-- Responsive -->
<div class="prose md:prose-base">
    <!-- mobile: prose-sm, desktop: prose-base -->
</div>
```

---

## ✅ Apa yang Sudah Fix:

| Issue                                | Solution                              |
| ------------------------------------ | ------------------------------------- |
| Raw HTML ditampilkan sebagai text    | ✅ Gunakan `clean()` bukan `e()`      |
| Tidak ada styling untuk HTML content | ✅ Tambah `.prose` classes            |
| XSS vulnerability                    | ✅ HTML Purifier sanitasi             |
| Tag HTML tidak support               | ✅ Customize di `config/purifier.php` |

---

## 🚀 After Implementation:

1. **Clear Cache:** `php artisan cache:clear`
2. **Rebuild CSS:** `npm run build`
3. **Test:** Buat PPID post dengan HTML content
4. **Verify:** Lihat di public page, HTML harus ter-render dengan baik

---

## 📦 Packages:

```json
{
    "mews/purifier": "^3.4",
    "@tailwindcss/typography": "^0.5"
}
```

Install command yang sudah dijalankan:

```bash
composer require mews/purifier
npm install -D @tailwindcss/typography
```

---

## 🔒 Security:

-   ✅ XSS protection
-   ✅ Whitelist approach (hanya tag yang aman)
-   ✅ Attribute validation
-   ✅ No executable scripts

---

## 📄 Important Files to Know:

| File                                   | Purpose                             |
| -------------------------------------- | ----------------------------------- |
| `HTML_RENDERING_GUIDE.md`              | Full documentation                  |
| `IMPLEMENTATION_SUMMARY.md`            | Summary of changes                  |
| `config/purifier.php`                  | Configuration (customize tags here) |
| `app/Services/HtmlPurifierService.php` | Service class                       |
| `resources/css/app.css`                | Prose styling rules                 |

---

## ❓ Common Issues & Solutions:

### Issue: HTML masih tidak render?

```bash
# Solution: Clear cache & rebuild
php artisan cache:clear
npm run build
```

### Issue: Tag HTML yang saya gunakan tidak muncul?

```php
// Edit config/purifier.php
'HTML.Allowed' => 'div,b,strong,...,YOUR_TAG_HERE,...',
// Clear cache setelah edit
```

### Issue: Styling tidak sesuai?

```css
/* Edit di resources/css/app.css (lines 1091+) */
.prose h1 {
    font-size: 2rem;
}
.prose p {
    color: var(--dark-text);
}
/* etc... */
```

---

## 🔄 Workflow:

1. **Create/Edit PPID Post** (Admin Panel)

    - Input dengan Rich Editor (HTML akan disimpan)

2. **HTML Purified** (Otomatis saat save)

    - Dangerous tags dihilangkan
    - Safe tags diwhitelist

3. **Display di Frontend** (Public Page)

    - HTML ter-render dengan benar
    - Styling dengan prose classes

4. **Result:**
    - ✅ Aman (no XSS)
    - ✅ Rapi (styled properly)
    - ✅ Responsive (mobile-friendly)

---

## 📞 Support:

Untuk bantuan lebih lanjut, lihat:

-   `HTML_RENDERING_GUIDE.md` - Complete guide
-   `IMPLEMENTATION_SUMMARY.md` - Implementation details

---

**Version:** 1.0  
**Date:** December 22, 2025  
**Status:** ✅ Ready to Use
