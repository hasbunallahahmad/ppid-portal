# HTML Content Rendering - Implementation Guide

## Implementasi HTML Purifier & Tailwind Typography

Dokumentasi ini menjelaskan bagaimana raw HTML content dari landing page sekarang di-render dengan aman dan dengan styling yang baik.

### ✅ Apa yang sudah diimplementasikan:

#### 1. **HTML Purifier Integration** (`mews/purifier v3.4.3`)

-   Package: `mews/purifier` (Composer)
-   Config: `config/purifier.php`
-   Service: `app/Services/HtmlPurifierService.php`

**Fitur:**

-   Sanitasi HTML untuk menghilangkan script berbahaya
-   Whitelist tags yang diperbolehkan (p, div, h1-h6, strong, em, u, a, ul, ol, li, table, img, dll)
-   Validasi atribut untuk keamanan
-   Support untuk HTML5 tags

#### 2. **Tailwind Typography Styling**

-   Plugin: `@tailwindcss/typography`
-   CSS: `resources/css/app.css` (lines 1091+)

**Styling untuk:**

-   Headings (h1-h6) dengan proper spacing
-   Paragraphs dengan line-height optimal
-   Lists (ul, ol) dengan formatting
-   Blockquotes dengan styling khusus
-   Code blocks dengan syntax highlighting
-   Tables dengan responsive design
-   Links dengan hover effects
-   Images dengan responsive sizing

#### 3. **View Updates**

-   File: `resources/views/public/ppid/show.blade.php` (line 34)
-   Dari: `{!! nl2br(e($ppidPost->content)) !!}`
-   Ke: `{!! clean($ppidPost->content, 'default') !!}`
-   Classes: `prose prose-sm md:prose-base max-w-none`

---

## Cara Menggunakan

### Di Blade Views:

```blade
<!-- Method 1: Direct clean() function -->
<div class="prose prose-sm md:prose-base max-w-none">
    {!! clean($content, 'default') !!}
</div>

<!-- Method 2: Menggunakan Service -->
<div class="prose prose-sm md:prose-base max-w-none">
    {!! \App\Services\HtmlPurifierService::purify($content) !!}
</div>

<!-- Method 3: Preserve Formatting dengan whitelist khusus -->
<div class="prose prose-sm md:prose-base max-w-none">
    {!! \App\Services\HtmlPurifierService::purifyPreserveFormatting($content) !!}
</div>
```

### Di Controller/Model:

```php
use App\Services\HtmlPurifierService;

$cleanContent = HtmlPurifierService::purify($htmlContent);
$formattedContent = HtmlPurifierService::purifyPreserveFormatting($htmlContent);
```

---

## Konfigurasi HTML Purifier

File: `config/purifier.php`

**Allowed HTML Tags (default):**

```
div, b, strong, i, em, u, a[href|title], ul, ol, li, p[style],
br, span[style], img[width|height|alt|src], h1-h6, table,
blockquote, code, pre
```

**CSS Properties yang Diperbolehkan:**

```
font, font-size, font-weight, font-style, font-family,
text-decoration, padding-left, color, background-color, text-align
```

Untuk menambah/mengurangi tags yang diperbolehkan, edit:

```php
'HTML.Allowed' => 'div,b,strong,i,em,u,a[href|title],ul,ol,li,p[style],br,span[style],img[width|height|alt|src]',
```

---

## CSS Classes untuk Styling

### Prose Classes:

-   `.prose` - Base styling
-   `.prose-sm` - Small variant
-   `.prose-base` - Base variant
-   `.prose-lg` - Large variant
-   `.max-w-none` - Remove max-width constraint

### Custom Classes:

```css
.article-content {
    line-height: 1.8;
    color: var(--dark-text);
    font-size: 1.05rem;
}
```

---

## Testing

Untuk test HTML rendering dengan berbagai tag:

```html
<p><strong>Pengumuman Penting :</strong></p>
<p>Kami dengan ini mengumumkan perubahan jam operasional.</p>
<ul>
    <li>Senin - Jumat: 08:00 - 16:00</li>
    <li>Sabtu: 08:00 - 12:00</li>
</ul>
<p>Terima kasih atas perhatian dan pengertian Anda.</p>
<blockquote>
    <p>Kami berkomitmen untuk melayani Anda dengan baik.</p>
</blockquote>
```

HTML di atas akan:

1. ✅ Disanitasi (dihapus script/tag berbahaya)
2. ✅ Dirender dengan HTML yang benar (bukan text)
3. ✅ Ditata dengan CSS yang rapi dan konsisten

---

## File yang Diubah/Dibuat:

1. ✅ **Created:** `app/Services/HtmlPurifierService.php`
2. ✅ **Updated:** `resources/views/public/ppid/show.blade.php`
3. ✅ **Updated:** `resources/css/app.css` (added prose styling)
4. ✅ **Published:** `config/purifier.php`
5. ✅ **Added (npm):** `@tailwindcss/typography`

---

## Troubleshooting

### ❓ HTML masih tidak render dengan benar?

-   Clear cache: `php artisan cache:clear`
-   Rebuild CSS: `npm run build`

### ❓ Tag HTML yang saya gunakan tidak muncul?

-   Edit `config/purifier.php`
-   Tambahkan tag ke `HTML.Allowed`
-   Clear cache dan rebuild

### ❓ Styling tidak sesuai?

-   Edit `.prose` classes di `resources/css/app.css` (lines 1091+)
-   Adjust colors, sizing, spacing sesuai kebutuhan

---

## Best Practices

1. **Selalu gunakan `clean()` untuk user-generated content**

    ```blade
    {!! clean($userContent) !!}
    ```

2. **Jangan disable HTML Purifier untuk content dari user**

    - Risiko XSS attack besar

3. **Test HTML content dengan berbagai tags**

    - Pastikan semua tag yang dibutuhkan sudah di-whitelist

4. **Monitor CSS styling**
    - Adjust prose classes jika perlu custom styling

---

## Version Info

-   **Laravel:** 11.x
-   **Purifier:** 3.4.3
-   **Tailwind CSS:** 4.1.18
-   **Typography Plugin:** @tailwindcss/typography 0.5.19

---

Generated: December 22, 2025
