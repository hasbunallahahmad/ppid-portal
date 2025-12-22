# 📋 PPID Portal CSS Structure Documentation

## Overview
The CSS system has been completely refactored into a modern, scalable, and maintainable structure using CSS custom properties (variables), utility classes, and semantic HTML patterns. All styling is now centralized in `resources/css/app.css` rather than inline styles.

---

## 🎨 Design System - CSS Variables

### Color Palette
```css
--primary-dark: #1e3c72;        /* Dark blue for headers and accents */
--primary: #2a5298;             /* Main brand blue */
--primary-light: #667eea;       /* Light blue alternative */
--secondary: #764ba2;           /* Purple accent for gradients */
--accent: #f39c12;              /* Orange accent for highlights */

/* Neutral Colors */
--light-bg: #f8f9fa;            /* Light background */
--white: #ffffff;               /* Pure white */
--dark: #2c3e50;                /* Footer dark color */
--dark-text: #333333;           /* Main text color */
--gray-text: #666666;           /* Secondary text */
--gray-light: #999999;          /* Light gray text */
--gray-border: #e9ecef;         /* Border color */
```

### Spacing Scale
```css
--space-xs: 0.5rem;             /* 8px */
--space-sm: 1rem;               /* 16px */
--space-md: 1.5rem;             /* 24px */
--space-lg: 2rem;               /* 32px */
--space-xl: 3rem;               /* 48px */
--space-2xl: 4rem;              /* 64px */
```

### Typography
```css
--font-primary: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
--font-size-base: 1rem;         /* 16px */
--font-size-sm: 0.95rem;        /* 15px */
--font-size-lg: 1.2rem;         /* 19px */
--font-size-xl: 1.5rem;         /* 24px */
--font-size-2xl: 2.5rem;        /* 40px */
--font-size-3xl: 3rem;          /* 48px */
```

### Effects
```css
--shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.05);      /* Subtle */
--shadow-md: 0 5px 15px rgba(0, 0, 0, 0.08);      /* Medium */
--shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);     /* Large */

--radius-sm: 4px;               /* Small borders */
--radius-md: 8px;               /* Medium borders */
--radius-lg: 12px;              /* Large borders */

--transition-fast: 0.15s ease;
--transition-base: 0.3s ease;
--transition-slow: 0.5s ease;
```

---

## 🏗️ Component Classes

### Navigation (.navbar)
- **Purpose**: Sticky header with responsive navigation
- **Colors**: Gradient from `--primary-dark` to `--primary`
- **Features**:
  - Sticky positioning
  - Dropdown menus for categories
  - Active link underline animation
  - Mobile-responsive toggle

**Usage**:
```html
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <a class="navbar-brand" href="#">Brand</a>
    <button class="navbar-toggler">Toggle</button>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link">Link</a>
            </li>
        </ul>
    </div>
</nav>
```

### Hero Section (.hero-section)
- **Purpose**: Main landing page banner
- **Colors**: Blue gradient background with white text
- **Features**:
  - Gradient background with decorative circles
  - Slide-in animations
  - Responsive padding

**Usage**:
```html
<div class="hero-section">
    <div class="container">
        <h1>Title</h1>
        <p>Description</p>
    </div>
</div>
```

### Cards (.card)
- **Purpose**: Content containers with consistent styling
- **Features**:
  - Subtle shadows with hover lift effect
  - Image containers with object-fit
  - Flexible body layouts
  - 3-line text truncation on titles

**Usage**:
```html
<div class="card">
    <img src="image.jpg" class="card-img-top" alt="Alt text">
    <div class="card-body">
        <h5 class="card-title">Title</h5>
        <p class="card-text">Content...</p>
        <a href="#" class="btn btn-primary btn-sm">Action</a>
    </div>
</div>
```

### Buttons (.btn)
- **Primary**: Blue gradient with transform on hover
- **Secondary**: Gray with dark background on hover
- **Outline**: Bordered with fill on hover
- **Features**:
  - Icon support with gap spacing
  - Smooth animations
  - Multiple size variants

**Usage**:
```html
<a href="#" class="btn btn-primary">Primary</a>
<button class="btn btn-secondary">Secondary</button>
<button class="btn btn-outline-primary">Outline</button>
```

### Stat Boxes (.stat-box)
- **Purpose**: Display large numbers/metrics
- **Features**:
  - Large blue text for numbers
  - Hover lift effect
  - White background with shadow

**Usage**:
```html
<div class="stat-box">
    <h3>42</h3>
    <p>Metric Label</p>
</div>
```

### Badges (.badge)
- **Variants**: 
  - `badge-custom`: Blue gradient
  - `badge-info`: Orange
  - `badge-success`: Green
  - `badge-warning`: Yellow
  - `badge-danger`: Red

**Usage**:
```html
<span class="badge badge-custom">Label</span>
<span class="badge badge-info">Info</span>
```

### Category Boxes (.category-box)
- **Purpose**: Interactive category selection cards
- **Features**:
  - Icon with scale on hover
  - Border highlight on hover
  - Card lift effect
  - Icon color from primary theme

**Usage**:
```html
<div class="category-box">
    <i class="bi bi-icon icon-lg icon-primary"></i>
    <h4>Category Name</h4>
    <p>Description text</p>
</div>
```

### Search Section (.search-section)
- **Purpose**: Form/search containers
- **Features**:
  - White background with shadow
  - Consistent padding
  - Styled form controls

**Usage**:
```html
<div class="search-section">
    <h2>Search Title</h2>
    <form>
        <input type="text" class="form-control" placeholder="Search...">
        <select class="form-select">
            <option>Select...</option>
        </select>
    </form>
</div>
```

### Article Content (.article-content)
- **Purpose**: Formatted text content display
- **Features**:
  - Proper line-height (1.8)
  - Linked text styling
  - Proper heading spacing
  - Dark text color

**Usage**:
```html
<div class="article-content">
    {!! $content !!}
</div>
```

### Section Titles (.section-title)
- **Purpose**: Main section headings
- **Features**:
  - Centered text
  - Underline bar decoration
  - Large heading size

**Usage**:
```html
<div class="section-title">
    <h2>Section Title</h2>
</div>
```

### Footer (.footer)
- **Purpose**: Page footer
- **Features**:
  - Dark background
  - Blue top border
  - Multiple column layout
  - Link styling with hover color change

**Usage**:
```html
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">Footer Column</div>
        </div>
    </div>
</footer>
```

### Article Metadata (.article-meta)
- **Purpose**: Display article info (date, author, views)
- **Features**:
  - Flex layout with gap
  - Icon color from primary theme
  - Small gray text

**Usage**:
```html
<div class="article-meta">
    <i class="bi bi-calendar"></i> 12 Jan 2024
    <i class="bi bi-person"></i> Author Name
</div>
```

---

## 🎯 Utility Classes

### Icon Sizes
```css
.icon-sm      /* font-size: 1.5rem (24px) */
.icon-md      /* font-size: 2rem (32px) */
.icon-lg      /* font-size: 3rem (48px) */
.icon-xl      /* font-size: 4rem (64px) */
.icon-2xl     /* font-size: 8rem (128px) */
```

### Icon Colors
```css
.icon-primary      /* color: var(--primary) */
.icon-secondary    /* color: var(--secondary) */
.icon-muted        /* color: #ccc */
.icon-dark         /* color: var(--dark-text) */
```

### Spacing Utilities
```css
.mt-custom         /* margin-top: 4rem */
.mb-custom         /* margin-bottom: 4rem */
.py-custom         /* padding: 4rem 0 */
.gap-custom        /* gap: 1.5rem */
```

### Text Colors
```css
.text-muted-custom /* color: var(--gray-light) */
```

### Background
```css
.bg-light-custom   /* background-color: var(--light-bg) */
```

### Opacity
```css
.opacity-30        /* opacity: 0.3 */
.opacity-50        /* opacity: 0.5 */
.opacity-70        /* opacity: 0.7 */
```

---

## 📱 Responsive Design

### Breakpoints (Bootstrap)
- **Mobile**: < 576px
- **Small**: ≥ 576px
- **Medium**: ≥ 768px (md)
- **Large**: ≥ 992px (lg)
- **Extra Large**: ≥ 1200px (xl)

### Mobile Optimizations
```css
@media (max-width: 768px) {
    /* Reduced font sizes */
    /* Adjusted spacing */
    /* Smaller icon sizes */
    /* Modified layouts */
}

@media (max-width: 576px) {
    /* Further size reductions */
    /* Stack layouts vertically */
    /* Touch-friendly spacing */
}
```

---

## 🎬 Animations

### Built-in Animations
```css
@keyframes slideInDown    /* Text slides down on load */
@keyframes slideInUp      /* Text slides up on load */
@keyframes fadeIn         /* Fade in effect */
@keyframes slideInLeft    /* Slide from left */
@keyframes slideInRight   /* Slide from right */
@keyframes bounce         /* Vertical bounce */
```

### Animation Classes
```css
.fade-in          /* Fade in animation */
.slide-in-left    /* Slide from left */
.slide-in-right   /* Slide from right */
```

### Hover Effects
- Cards: `translateY(-8px)` with shadow increase
- Buttons: `translateX(5px)` for primary buttons
- Icons: `scale(1.2)` on hover
- Navigation: Underline animation on hover
- Links: Color transition to secondary

---

## ♿ Accessibility Features

### Focus Styles
```css
:focus-visible {
    outline: 2px solid var(--primary);
    outline-offset: 2px;
}
```

### Visually Hidden
```css
.visually-hidden  /* Screen reader only */
```

### Scrollbar Styling
```css
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-thumb {
    background: var(--primary);
}
```

---

## 🔄 Migration Guide from Inline Styles

### Before (Inline Styles)
```html
<i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
<div style="line-height: 1.8; color: #333;">Content</div>
<div style="color: #667eea;">Icon</div>
```

### After (CSS Classes)
```html
<i class="bi bi-image icon-lg icon-muted"></i>
<div class="article-content">Content</div>
<div class="icon-primary">Icon</div>
```

---

## 📝 Usage Examples

### Creating a Featured Section
```html
<section class="py-custom">
    <div class="section-title">
        <h2>Featured Content</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <img src="image.jpg" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title">Title</h5>
                    <p class="card-text">Excerpt...</p>
                    <a href="#" class="btn btn-primary btn-sm">Read More</a>
                </div>
            </div>
        </div>
    </div>
</section>
```

### Creating Info Cards
```html
<div class="stat-box">
    <h3>25</h3>
    <p>Published Articles</p>
</div>
```

### Creating Category Menu
```html
<div class="category-box">
    <i class="bi bi-calendar icon-lg icon-primary"></i>
    <h4>Category Name</h4>
    <p>Description of category</p>
</div>
```

---

## 🔍 Best Practices

1. **Use CSS Variables**: Always reference design tokens via `var(--variable-name)`
2. **Responsive First**: Design for mobile first, then add `@media` queries
3. **Semantic Classes**: Use meaningful class names like `article-content` not `text-1`
4. **Icons**: Use `icon-*` classes for all Bootstrap Icons sizing
5. **Colors**: Use CSS variables, never hardcode colors like `#667eea`
6. **Spacing**: Use spacing scale (`space-xs` to `space-2xl`) for consistency
7. **Shadows**: Use predefined shadow classes (`shadow-sm`, `shadow-md`, `shadow-lg`)
8. **Transitions**: Apply transitions for all interactive elements
9. **Accessibility**: Always include focus states and ensure sufficient color contrast
10. **Testing**: Test all responsive breakpoints and animations

---

## 📦 File Structure
```
resources/
├── css/
│   └── app.css                    # Main stylesheet (1000+ lines)
└── views/
    ├── layouts/
    │   └── app.blade.php          # Master layout (no inline styles)
    └── public/
        ├── landing.blade.php       # Uses CSS classes
        ├── news/
        ├── information/
        ├── services/
        ├── events/
        ├── about.blade.php
        ├── contact.blade.php
        └── ppid/
```

---

## 🚀 Performance Notes

- **CSS Size**: ~11.61 KB (gzipped: 2.79 KB)
- **Build Time**: < 2 seconds with Vite
- **Load Time**: Optimized with CSS variables scoped to `:root`
- **Mobile Performance**: Efficient responsive design with minimal media queries
- **Animation Performance**: Uses `transform` and `opacity` for GPU acceleration

---

## 📚 Related Documentation
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [CSS Variables (Custom Properties)](https://developer.mozilla.org/en-US/docs/Web/CSS/--*)
- [PPID Portal Controller Documentation](./app/Http/Controllers/PublicController.php)

---

**Last Updated**: December 2024
**CSS Framework Version**: Custom system with Bootstrap 5.3
**Status**: ✅ Production Ready
