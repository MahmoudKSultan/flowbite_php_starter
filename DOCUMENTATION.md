# Complete Documentation - PHP + TailwindCSS + Flowbite Setup

## Table of Contents

1. [How the Setup Was Done](#how-the-setup-was-done)
2. [Project Structure](#project-structure)
3. [Using Components](#using-components)
4. [Installing Additional Libraries](#installing-additional-libraries)
5. [Customization Guide](#customization-guide)
6. [Troubleshooting](#troubleshooting)

---

## How the Setup Was Done

### Step-by-Step Setup Process

#### 1. **Initial Project Setup**

The project uses a traditional PHP structure with modern frontend tooling:

- **PHP**: Server-side rendering (no framework)
- **TailwindCSS**: Utility-first CSS framework
- **Flowbite**: Component library built on TailwindCSS
- **Node.js**: For building CSS and managing dependencies

#### 2. **Package Configuration**

**`package.json`** - Defines Node.js dependencies and build scripts:

```json
{
  "scripts": {
    "dev": "npx tailwindcss -i ./src/input.css -o ./public/css/style.css --watch",
    "build": "npx tailwindcss -i ./src/input.css -o ./public/css/style.css --minify"
  },
  "devDependencies": {
    "tailwindcss": "^3.4.1"
  },
  "dependencies": {
    "flowbite": "^2.2.1"
  }
}
```

**What this does:**
- `dev`: Watches for changes and rebuilds CSS automatically
- `build`: Creates a minified production CSS file
- Installs TailwindCSS and Flowbite

#### 3. **TailwindCSS Configuration**

**`tailwind.config.js`** - Configures TailwindCSS to scan PHP files:

```javascript
module.exports = {
  content: [
    "./**/*.php",                    // Scan all PHP files
    "./node_modules/flowbite/**/*.js" // Include Flowbite components
  ],
  plugins: [
    require('flowbite/plugin')       // Enable Flowbite plugin
  ],
}
```

**Why this matters:**
- TailwindCSS uses "purging" - it only includes CSS classes you actually use
- By scanning PHP files, it finds all Tailwind classes in your templates
- The Flowbite plugin adds Flowbite-specific styles

#### 4. **CSS Source File**

**`src/input.css`** - The source file that gets compiled:

```css
@tailwind base;        /* Base styles (resets, etc.) */
@tailwind components; /* Component classes */
@tailwind utilities;  /* Utility classes (like bg-blue-500) */

/* Custom CSS can be added here */
```

#### 5. **PHP Structure**

**`includes/header.php`** - Site header with:
- Meta tags
- CSS link: `<link href="public/css/style.css">`
- Alpine.js (for Flowbite interactivity)
- Navigation

**`includes/footer.php`** - Site footer with:
- Flowbite JavaScript: `<script src="...flowbite.min.js">`
- Closing HTML tags

#### 6. **Build Process**

1. Run `npm install` - Downloads dependencies
2. Run `npm run dev` - Compiles CSS and watches for changes
3. The compiled CSS is output to `public/css/style.css`
4. PHP files include the header, which links to the compiled CSS

---

## Project Structure

```
.
├── includes/
│   ├── header.php      # Site header (navigation, CSS links)
│   └── footer.php      # Site footer (JavaScript, closing tags)
│
├── src/
│   └── input.css       # TailwindCSS source file (edit this)
│
├── public/
│   └── css/
│       └── style.css   # Compiled CSS (auto-generated, don't edit)
│
├── index.php           # Homepage
├── components.php      # Component showcase
├── forms.php          # Form examples
├── modals.php         # Modal examples (with transitions)
│
├── package.json       # Node.js dependencies
├── tailwind.config.js # TailwindCSS configuration
├── composer.json      # PHP dependencies (optional)
└── .gitignore        # Git ignore rules
```

---

## Using Components

### Buttons

```php
<!-- Primary Button -->
<button type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
    Click me
</button>

<!-- Secondary Button -->
<button type="button" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
    Secondary
</button>
```

### Forms

```php
<!-- Text Input -->
<div>
    <label for="email" class="block mb-2 text-sm font-medium text-gray-900">
        Email
    </label>
    <input type="email" id="email" 
           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
           placeholder="name@example.com" required>
</div>

<!-- Select Dropdown -->
<select id="country" 
        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
    <option>Choose a country</option>
    <option value="US">United States</option>
</select>
```

### Modals (with Transitions)

```php
<!-- Trigger Button -->
<button data-modal-target="my-modal" data-modal-toggle="my-modal" 
        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
    Open Modal
</button>

<!-- Modal -->
<div id="my-modal" tabindex="-1" 
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full transition-opacity duration-300">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 dark:bg-opacity-80 transition-opacity duration-300" 
         data-modal-backdrop="my-modal"></div>
    
    <!-- Modal Content -->
    <div class="relative p-4 w-full max-w-2xl max-h-full transform transition-all duration-300">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 transform transition-all duration-300">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">Modal Title</h3>
                <button type="button" class="text-gray-400 hover:bg-gray-200 rounded-lg text-sm w-8 h-8" 
                        data-modal-hide="my-modal">
                    <span class="sr-only">Close</span>
                    ×
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-4 md:p-5">
                <p>Modal content goes here</p>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                <button data-modal-hide="my-modal" type="button" 
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                    Save
                </button>
            </div>
        </div>
    </div>
</div>
```

**Modal Transition Classes:**
- `transition-opacity duration-300` - Smooth fade in/out
- `transform transition-all duration-300` - Scale and fade animation
- Backdrop has separate transition for smooth overlay effect

### Cards

```php
<div class="max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800">
    <div class="p-5">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">
            Card Title
        </h5>
        <p class="mb-3 font-normal text-gray-700">
            Card content goes here.
        </p>
        <a href="#" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800">
            Read more
        </a>
    </div>
</div>
```

### Alerts

```php
<div class="flex p-4 mb-4 text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
    <svg class="flex-shrink-0 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
        <!-- SVG path -->
    </svg>
    <div class="ml-3 text-sm font-medium">
        A simple info alert!
    </div>
    <button type="button" class="ml-auto" data-dismiss-target="#alert-1">
        <span class="sr-only">Close</span>
    </button>
</div>
```

---

## Installing Additional Libraries

### Example: Adding AOS (Animate On Scroll)

#### Step 1: Install via npm

```bash
npm install aos --save
```

#### Step 2: Add to `package.json` scripts (optional)

You can add a script to copy the CSS file:

```json
{
  "scripts": {
    "dev": "npx tailwindcss -i ./src/input.css -o ./public/css/style.css --watch",
    "build": "npx tailwindcss -i ./src/input.css -o ./public/css/style.css --minify",
    "copy-aos": "cp node_modules/aos/dist/aos.css public/css/aos.css"
  },
  "dependencies": {
    "aos": "^2.3.4"
  }
}
```

#### Step 3: Include in Header

Edit `includes/header.php`:

```php
<!-- Add AOS CSS -->
<link href="public/css/aos.css" rel="stylesheet">
<!-- Or use CDN -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
```

#### Step 4: Include JavaScript in Footer

Edit `includes/footer.php`:

```php
<!-- Add AOS JavaScript -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- Or from node_modules -->
<script src="node_modules/aos/dist/aos.js"></script>

<!-- Initialize AOS -->
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
```

#### Step 5: Use in Your PHP Files

```php
<div data-aos="fade-up" data-aos-duration="1000">
    <h2>This will fade up when scrolled into view</h2>
</div>

<div data-aos="zoom-in" data-aos-delay="200">
    <p>This will zoom in with a delay</p>
</div>
```

### Example: Adding Other Libraries

#### Using CDN (Easiest)

**For CSS libraries:**
```php
<!-- In includes/header.php -->
<link href="https://cdn.jsdelivr.net/npm/library-name@version/dist/library.css" rel="stylesheet">
```

**For JavaScript libraries:**
```php
<!-- In includes/footer.php -->
<script src="https://cdn.jsdelivr.net/npm/library-name@version/dist/library.js"></script>
```

#### Using npm + Local Files

1. **Install the package:**
   ```bash
   npm install library-name
   ```

2. **Copy files to public folder:**
   ```bash
   cp node_modules/library-name/dist/library.css public/css/
   cp node_modules/library-name/dist/library.js public/js/
   ```

3. **Link in your PHP files:**
   ```php
   <!-- In header.php -->
   <link href="public/css/library.css" rel="stylesheet">
   
   <!-- In footer.php -->
   <script src="public/js/library.js"></script>
   ```

### Popular Libraries to Add

1. **AOS (Animate On Scroll)**
   ```bash
   npm install aos
   ```

2. **Swiper (Carousel/Slider)**
   ```bash
   npm install swiper
   ```

3. **Chart.js (Charts)**
   ```bash
   npm install chart.js
   ```

4. **GSAP (Advanced Animations)**
   ```bash
   npm install gsap
   ```

5. **SweetAlert2 (Beautiful Alerts)**
   ```bash
   npm install sweetalert2
   ```

---

## Customization Guide

### Adding Custom CSS

Edit `src/input.css`:

```css
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Your custom styles */
@layer components {
  .btn-custom {
    @apply px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700;
  }
}

@layer utilities {
  .text-shadow {
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
  }
}
```

Then rebuild: `npm run build` or `npm run dev`

### Customizing Tailwind Theme

Edit `tailwind.config.js`:

```javascript
module.exports = {
  content: [
    "./**/*.php",
    "./node_modules/flowbite/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        'brand': {
          50: '#f0f9ff',
          500: '#3b82f6',
          900: '#1e3a8a',
        }
      },
      fontFamily: {
        'sans': ['Inter', 'system-ui', 'sans-serif'],
      }
    },
  },
  plugins: [
    require('flowbite/plugin')
  ],
}
```

### Creating Reusable PHP Components

Create `includes/components.php`:

```php
<?php
function renderButton($text, $type = 'primary', $href = '#') {
    $classes = [
        'primary' => 'bg-blue-700 hover:bg-blue-800 text-white',
        'secondary' => 'bg-gray-200 hover:bg-gray-300 text-gray-900',
        'danger' => 'bg-red-700 hover:bg-red-800 text-white'
    ];
    
    $class = $classes[$type] ?? $classes['primary'];
    
    return "<a href='$href' class='$class font-medium rounded-lg text-sm px-5 py-2.5'>$text</a>";
}
?>
```

Use in your PHP files:

```php
<?php include 'includes/components.php'; ?>
<?php echo renderButton('Click Me', 'primary', 'page.php'); ?>
```

---

## Troubleshooting

### CSS Not Loading

1. **Check if CSS file exists:**
   ```bash
   ls -la public/css/style.css
   ```

2. **Rebuild CSS:**
   ```bash
   npm run build
   ```

3. **Check browser console** (F12) for 404 errors

4. **Verify path in header.php:**
   ```php
   <link href="public/css/style.css" rel="stylesheet">
   ```

### Components Not Working

1. **Check if Flowbite JS is loaded:**
   - Open browser console (F12)
   - Look for Flowbite errors

2. **Verify Alpine.js is loaded:**
   - Flowbite requires Alpine.js
   - Check `includes/header.php` for Alpine.js CDN

3. **Check data attributes:**
   - Modals need `data-modal-target` and `data-modal-toggle`
   - Dropdowns need `data-dropdown-toggle`

### Build Errors

1. **Clear node_modules and reinstall:**
   ```bash
   rm -rf node_modules package-lock.json
   npm install
   ```

2. **Check Node.js version:**
   ```bash
   node --version  # Should be 14+ or 16+
   ```

3. **Update TailwindCSS:**
   ```bash
   npm update tailwindcss
   ```

### Modal Transitions Not Working

1. **Ensure CSS is rebuilt:**
   ```bash
   npm run build
   ```

2. **Check browser support:**
   - Modern browsers support CSS transitions
   - Test in Chrome/Firefox/Edge

3. **Verify classes are in compiled CSS:**
   - Search `public/css/style.css` for `transition`

---

## Quick Reference

### Common Tailwind Classes

```php
<!-- Spacing -->
class="p-4"        // padding: 1rem
class="m-4"        // margin: 1rem
class="px-4 py-2"  // padding x: 1rem, y: 0.5rem

<!-- Colors -->
class="bg-blue-500"     // background blue
class="text-gray-900"   // text dark gray
class="border-gray-300" // border gray

<!-- Layout -->
class="flex"            // display: flex
class="grid"            // display: grid
class="hidden"          // display: none

<!-- Responsive -->
class="md:flex"         // flex on medium screens+
class="lg:text-xl"      // large text on large screens+
```

### Flowbite Data Attributes

```php
<!-- Modals -->
data-modal-target="modal-id"
data-modal-toggle="modal-id"
data-modal-hide="modal-id"

<!-- Dropdowns -->
data-dropdown-toggle="dropdown-id"

<!-- Tooltips -->
data-tooltip-target="tooltip-id"
data-tooltip-placement="top"

<!-- Alerts -->
data-dismiss-target="#alert-id"
```

---

## Next Steps

1. **Explore Flowbite Components:**
   - Visit https://flowbite.com/docs/
   - Copy component code
   - Paste into your PHP files

2. **Customize Your Theme:**
   - Edit `tailwind.config.js`
   - Add custom colors/fonts
   - Rebuild CSS

3. **Add More Pages:**
   - Create new PHP files
   - Include header/footer
   - Use Flowbite components

4. **Deploy:**
   - Run `npm run build` for production
   - Upload files to server
   - Ensure PHP is enabled

---

## Resources

- **TailwindCSS Docs:** https://tailwindcss.com/docs
- **Flowbite Docs:** https://flowbite.com/docs/getting-started/introduction/
- **Alpine.js Docs:** https://alpinejs.dev/
- **PHP Docs:** https://www.php.net/docs.php

---

**Happy Coding! 🚀**

