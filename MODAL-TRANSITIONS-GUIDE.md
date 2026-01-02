# Modal Transitions Guide

Complete guide to using different modal transition animations in your PHP + Tailwind + Flowbite project.

## Quick Start

Simply add a transition class to your modal content div:

```php
<div class="relative bg-white rounded-lg shadow modal-fade">
    <!-- Modal content -->
</div>
```

## Available Transitions

### 1. Fade In (Default)
**Class:** `modal-fade`  
**Effect:** Smooth fade in with slight scale and vertical movement

```php
<div class="relative bg-white rounded-lg shadow modal-fade">
```

### 2. Slide Down from Top
**Class:** `modal-slide-top`  
**Effect:** Modal slides down from above the viewport

```php
<div class="relative bg-white rounded-lg shadow modal-slide-top">
```

### 3. Slide Up from Bottom
**Class:** `modal-slide-bottom`  
**Effect:** Modal slides up from below the viewport

```php
<div class="relative bg-white rounded-lg shadow modal-slide-bottom">
```

### 4. Slide In from Left
**Class:** `modal-slide-left`  
**Effect:** Modal slides in from the left side

```php
<div class="relative bg-white rounded-lg shadow modal-slide-left">
```

### 5. Slide In from Right
**Class:** `modal-slide-right`  
**Effect:** Modal slides in from the right side

```php
<div class="relative bg-white rounded-lg shadow modal-slide-right">
```

### 6. Zoom In
**Class:** `modal-zoom`  
**Effect:** Modal zooms in from small to normal size

```php
<div class="relative bg-white rounded-lg shadow modal-zoom">
```

### 7. Zoom Out
**Class:** `modal-zoom-out`  
**Effect:** Modal zooms out from large to normal size

```php
<div class="relative bg-white rounded-lg shadow modal-zoom-out">
```

### 8. Flip Horizontal
**Class:** `modal-flip-h`  
**Effect:** Modal flips horizontally like a card

```php
<div class="relative bg-white rounded-lg shadow modal-flip-h">
```

### 9. Flip Vertical
**Class:** `modal-flip-v`  
**Effect:** Modal flips vertically like a card

```php
<div class="relative bg-white rounded-lg shadow modal-flip-v">
```

### 10. Bounce In
**Class:** `modal-bounce`  
**Effect:** Modal bounces in with a playful effect

```php
<div class="relative bg-white rounded-lg shadow modal-bounce">
```

### 11. Rotate In
**Class:** `modal-rotate`  
**Effect:** Modal rotates in with a spin effect

```php
<div class="relative bg-white rounded-lg shadow modal-rotate">
```

## Complete Example

```php
<!-- Trigger Button -->
<button data-modal-target="my-modal" data-modal-toggle="my-modal" 
        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg px-5 py-2.5">
    Open Modal
</button>

<!-- Modal with Transition -->
<div id="my-modal" tabindex="-1" aria-hidden="true" 
     class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <!-- Add transition class here -->
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-slide-top">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Modal Title
                </h3>
                <button type="button" class="text-gray-400 hover:bg-gray-200 rounded-lg text-sm w-8 h-8" 
                        data-modal-hide="my-modal">
                    <span class="sr-only">Close</span>×
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-4 md:p-5">
                <p class="text-gray-500 dark:text-gray-400">
                    Your modal content goes here.
                </p>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                <button data-modal-hide="my-modal" type="button" 
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
                    Close
                </button>
            </div>
            
        </div>
    </div>
</div>
```

## Customizing Animation Duration

To change animation speed, edit `src/input.css`:

```css
.modal-slide-top {
  animation: modalSlideTop 0.4s ease-out; /* Change 0.4s to your desired duration */
}
```

Available durations:
- `0.2s` - Very fast
- `0.3s` - Fast (default for fade/zoom)
- `0.4s` - Medium (default for slide)
- `0.5s` - Slow (default for flip/rotate)
- `0.6s` - Very slow (default for bounce)

## Customizing Animation Easing

Change the easing function in `src/input.css`:

```css
.modal-fade {
  animation: modalFadeIn 0.3s ease-out; /* Change ease-out to: */
}
```

Available easing:
- `ease-out` - Starts fast, ends slow (default)
- `ease-in` - Starts slow, ends fast
- `ease-in-out` - Slow start and end
- `linear` - Constant speed
- `cubic-bezier(0.68, -0.55, 0.265, 1.55)` - Custom bounce effect

## Creating Custom Transitions

Add your own animation in `src/input.css`:

```css
/* Custom Animation Class */
.modal-custom {
  animation: modalCustom 0.5s ease-out;
}

/* Custom Keyframes */
@keyframes modalCustom {
  from {
    opacity: 0;
    transform: scale(0.8) rotate(45deg);
  }
  to {
    opacity: 1;
    transform: scale(1) rotate(0deg);
  }
}
```

Then use it:

```php
<div class="relative bg-white rounded-lg shadow modal-custom">
```

## Best Practices

1. **Choose appropriate transitions:**
   - Use `modal-fade` for general use (subtle, professional)
   - Use `modal-slide-top` for notifications/alerts
   - Use `modal-zoom` for important confirmations
   - Use `modal-bounce` for playful/fun interactions

2. **Keep it consistent:**
   - Use the same transition type across similar modals
   - Don't mix too many different animations

3. **Performance:**
   - Simpler animations (fade, slide) perform better
   - Complex animations (flip, rotate) may be slower on older devices

4. **Accessibility:**
   - All transitions respect `prefers-reduced-motion`
   - Consider disabling animations for users with motion sensitivity

## Testing

Visit `modal-transitions.php` to see all transitions in action!

## Troubleshooting

**Animation not working?**
1. Make sure CSS is rebuilt: `npm run build`
2. Check class name is correct
3. Verify modal structure is correct
4. Hard refresh browser (Ctrl+F5)

**Animation too fast/slow?**
- Edit duration in `src/input.css`
- Rebuild CSS: `npm run build`

**Animation looks choppy?**
- Use simpler animations (fade, slide)
- Reduce animation duration
- Check browser performance

---

**See `modal-transitions.php` for live examples of all transitions!**

