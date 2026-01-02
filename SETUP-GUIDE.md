# Quick Setup Guide

## Initial Setup (One-Time)

### 1. Install Dependencies

```bash
npm install
```

This installs:
- TailwindCSS (CSS framework)
- Flowbite (Component library)

### 2. Build CSS

**For Development (auto-rebuild on changes):**
```bash
npm run dev
```

**For Production (one-time build):**
```bash
npm run build
```

### 3. Start PHP Server

```bash
php -S localhost:8000
```

### 4. Open in Browser

Navigate to: **http://localhost:8000**

---

## Daily Development Workflow

1. **Start CSS watcher** (in one terminal):
   ```bash
   npm run dev
   ```

2. **Start PHP server** (in another terminal):
   ```bash
   php -S localhost:8000
   ```

3. **Edit your PHP files** - CSS will auto-rebuild!

---

## Adding a New Library (Example: AOS)

### Step 1: Install via npm

```bash
npm install aos
```

### Step 2: Add CSS to `includes/header.php`

```php
<!-- Add before closing </head> -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
```

### Step 3: Add JavaScript to `includes/footer.php`

```php
<!-- Add before closing </body> -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
```

### Step 4: Use in Your PHP Files

```php
<div data-aos="fade-up">
    <h2>This will animate on scroll</h2>
</div>
```

**See `examples-aos.php` for more examples!**

---

## File Structure Explained

```
includes/
  ├── header.php    ← Add CSS links here
  └── footer.php    ← Add JavaScript here

src/
  └── input.css     ← Add custom CSS here

public/
  └── css/
      └── style.css ← Auto-generated (don't edit)

*.php              ← Your pages
```

---

## Common Tasks

### Add Custom CSS

1. Edit `src/input.css`
2. Add your styles
3. CSS auto-rebuilds (if `npm run dev` is running)

### Add a New Page

1. Create `newpage.php`
2. Add at top:
   ```php
   <?php
   $pageTitle = "Page Title";
   include 'includes/header.php';
   ?>
   ```
3. Add at bottom:
   ```php
   <?php include 'includes/footer.php'; ?>
   ```

### Use Flowbite Components

1. Visit https://flowbite.com/docs/
2. Copy component code
3. Paste into your PHP file
4. Done!

---

## Troubleshooting

### Styles Not Showing?

1. Run `npm run build`
2. Hard refresh browser (Ctrl+F5)
3. Check `public/css/style.css` exists

### Components Not Working?

1. Check browser console (F12)
2. Verify Flowbite JS is loaded
3. Check data attributes are correct

---

## Need More Help?

- **Full Documentation:** See `DOCUMENTATION.md`
- **Component Examples:** See `components.php`, `forms.php`, `modals.php`
- **AOS Examples:** See `examples-aos.php`

---

**Happy Coding! 🎉**

