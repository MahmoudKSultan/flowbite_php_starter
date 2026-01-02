# PHP + TailwindCSS + Flowbite Setup

A modern PHP project setup with TailwindCSS and Flowbite components for traditional server-side rendering.

## Features

- ✅ Traditional PHP structure (no framework)
- ✅ TailwindCSS for styling
- ✅ Flowbite component library
- ✅ Pre-built component examples
- ✅ Test pages for all components
- ✅ Responsive design
- ✅ Dark mode support

## Project Structure

```
.
├── includes/
│   ├── header.php      # Site header with navigation
│   └── footer.php      # Site footer
├── src/
│   └── input.css       # TailwindCSS source file
├── public/
│   └── css/
│       └── style.css   # Compiled CSS (generated)
├── index.php           # Homepage
├── components.php      # Component showcase
├── forms.php          # Form components
├── modals.php         # Modal examples
├── package.json       # Node.js dependencies
├── tailwind.config.js # TailwindCSS configuration
└── composer.json      # PHP dependencies
```

## Setup Instructions

### 1. Install Node.js Dependencies

```bash
npm install
```

This will install:
- TailwindCSS
- Flowbite

### 2. Build TailwindCSS

For development (with watch mode):
```bash
npm run dev
```

For production build:
```bash
npm run build
```

### 3. Start PHP Server

```bash
php -S localhost:8000
```

Or use your preferred PHP server setup (XAMPP, WAMP, MAMP, etc.)

### 4. Access the Application

Open your browser and navigate to:
- http://localhost:8000

## Pages

- **Home** (`index.php`) - Overview and quick navigation
- **Components** (`components.php`) - Buttons, badges, cards, alerts, dropdowns, tooltips
- **Forms** (`forms.php`) - Input fields, selects, checkboxes, radio buttons, file uploads, toggles, sliders, validation
- **Modals** (`modals.php`) - Various modal examples (basic, small, large, popup, form)

## Components Included

### Buttons
- Primary, Secondary, Success, Danger, Warning
- Outline, Gradient, Alternative styles

### Form Elements
- Text inputs
- Textareas
- Select dropdowns
- Checkboxes
- Radio buttons
- File uploads
- Toggle switches
- Range sliders
- Form validation states

### UI Components
- Cards
- Badges
- Alerts
- Dropdowns
- Tooltips
- Modals (various sizes and types)

## Customization

### TailwindCSS Configuration

Edit `tailwind.config.js` to customize your theme, colors, and plugins.

### Adding New Components

1. Create your component HTML in any PHP file
2. Use Flowbite classes and components
3. Reference the [Flowbite documentation](https://flowbite.com/docs/getting-started/introduction/) for component examples

### Styling

- Edit `src/input.css` to add custom CSS
- Run `npm run dev` to rebuild styles

## Development Tips

1. **Keep TailwindCSS watch running**: Run `npm run dev` in a separate terminal to auto-compile CSS on changes
2. **Use Flowbite Docs**: Visit https://flowbite.com/docs/ for component examples and customization
3. **PHP Includes**: Use `include 'includes/header.php'` and `include 'includes/footer.php'` for consistent layout

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Documentation

- **[SETUP-GUIDE.md](SETUP-GUIDE.md)** - Quick setup and daily workflow
- **[DOCUMENTATION.md](DOCUMENTATION.md)** - Complete documentation including:
  - How the setup was done
  - Using all components
  - Installing additional libraries (with AOS example)
  - Customization guide
  - Troubleshooting

## Example Pages

- **Home** (`index.php`) - Overview
- **Components** (`components.php`) - UI components showcase
- **Forms** (`forms.php`) - Form elements
- **Modals** (`modals.php`) - Modal examples with smooth transitions
- **AOS Example** (`examples-aos.php`) - Scroll animation examples

## Resources

- [TailwindCSS Documentation](https://tailwindcss.com/docs)
- [Flowbite Documentation](https://flowbite.com/docs/getting-started/introduction/)
- [PHP Documentation](https://www.php.net/docs.php)
- [AOS (Animate On Scroll)](https://michalsnik.github.io/aos/)

## License

This is a practice project. Feel free to use it as a starting point for your own projects.

