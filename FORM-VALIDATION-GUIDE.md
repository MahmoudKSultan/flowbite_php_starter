# Form Validation Guide

Complete guide to implementing form validation with both client-side and server-side validation in PHP + Tailwind + Flowbite.

## Overview

Form validation should happen in **two places**:
1. **Client-Side (JavaScript)** - Immediate feedback, better UX
2. **Server-Side (PHP)** - Security, data integrity (never trust client-side alone!)

## Client-Side Validation

### Why Client-Side?
- ✅ Immediate feedback
- ✅ Better user experience
- ✅ Reduces server load
- ✅ No page reload needed

### Implementation

#### 1. HTML Structure

```php
<div>
    <label for="email" class="block mb-2 text-sm font-medium text-gray-900">
        Email <span class="text-red-500">*</span>
    </label>
    <input type="email" id="email" name="email" 
           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
           required>
    <p class="mt-2 text-sm text-red-600 dark:text-red-500 hidden" id="email-error"></p>
</div>
```

#### 2. JavaScript Validation

```javascript
// Validation function
function validateEmail(email) {
    if (!email.trim()) return 'Email is required';
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) return 'Please enter a valid email';
    return null; // No error
}

// Show error
function showError(inputId, message) {
    const input = document.getElementById(inputId);
    const errorElement = document.getElementById(inputId + '-error');
    
    input.classList.add('border-red-500', 'bg-red-50');
    input.classList.remove('border-gray-300');
    errorElement.textContent = message;
    errorElement.classList.remove('hidden');
}

// Show success
function showSuccess(inputId) {
    const input = document.getElementById(inputId);
    const errorElement = document.getElementById(inputId + '-error');
    
    input.classList.add('border-green-500', 'bg-green-50');
    input.classList.remove('border-red-500', 'bg-red-50');
    errorElement.classList.add('hidden');
}

// Real-time validation
document.getElementById('email').addEventListener('blur', function() {
    const error = validateEmail(this.value);
    if (error) {
        showError('email', error);
    } else {
        showSuccess('email');
    }
});
```

### Validation States (CSS Classes)

#### Error State
```php
<input class="bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500">
<p class="text-sm text-red-600">Error message here</p>
```

#### Success State
```php
<input class="bg-green-50 border-green-500 text-green-900 placeholder-green-700 focus:ring-green-500 focus:border-green-500">
<p class="text-sm text-green-600">Success message here</p>
```

#### Normal State
```php
<input class="bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500">
```

## Server-Side Validation (PHP)

### Why Server-Side?
- 🔒 **Security** - Client-side can be bypassed
- ✅ **Data Integrity** - Ensures valid data in database
- 🛡️ **Protection** - Prevents malicious input

### Implementation

```php
<?php
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate email
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    // Validate password
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }
    
    // If no errors, process form
    if (empty($errors)) {
        // Save to database, send email, etc.
        $success = true;
    }
}
?>
```

### Displaying Server-Side Errors

```php
<input type="email" id="email" name="email" 
       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
       class="<?php echo isset($errors['email']) ? 'bg-red-50 border-red-500' : 'bg-gray-50 border-gray-300'; ?>">
<?php if (isset($errors['email'])): ?>
    <p class="mt-2 text-sm text-red-600"><?php echo htmlspecialchars($errors['email']); ?></p>
<?php endif; ?>
```

## Common Validation Rules

### Email
```javascript
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if (!emailRegex.test(email)) return 'Invalid email';
```

```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email';
}
```

### Password Strength
```javascript
if (password.length < 8) return 'Password must be at least 8 characters';
if (!/[A-Z]/.test(password)) return 'Password must contain uppercase letter';
if (!/[a-z]/.test(password)) return 'Password must contain lowercase letter';
if (!/[0-9]/.test(password)) return 'Password must contain a number';
```

### Phone Number
```javascript
if (!/^[0-9]{10,15}$/.test(phone)) return 'Invalid phone number';
```

### URL
```php
if (!filter_var($url, FILTER_VALIDATE_URL)) {
    $errors['url'] = 'Invalid URL';
}
```

### Required Field
```javascript
if (!value.trim()) return 'This field is required';
```

```php
if (empty($value)) {
    $errors['field'] = 'This field is required';
}
```

### Min/Max Length
```javascript
if (value.length < 2) return 'Must be at least 2 characters';
if (value.length > 50) return 'Must be less than 50 characters';
```

### Numeric Range
```php
if (!is_numeric($age) || $age < 18 || $age > 120) {
    $errors['age'] = 'Age must be between 18 and 120';
}
```

### Match Fields (Password Confirmation)
```javascript
if (password !== confirmPassword) return 'Passwords do not match';
```

```php
if ($password !== $confirmPassword) {
    $errors['confirm_password'] = 'Passwords do not match';
}
```

## Complete Example

### HTML Form
```php
<form id="my-form" method="POST" action="" class="space-y-6">
    <div>
        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">
            Email <span class="text-red-500">*</span>
        </label>
        <input type="email" id="email" name="email" 
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
               class="<?php echo isset($errors['email']) ? 'bg-red-50 border-red-500' : 'bg-gray-50 border-gray-300'; ?> border text-sm rounded-lg block w-full p-2.5" 
               required>
        <p class="mt-2 text-sm text-red-600 hidden" id="email-error"></p>
        <?php if (isset($errors['email'])): ?>
            <p class="mt-2 text-sm text-red-600"><?php echo htmlspecialchars($errors['email']); ?></p>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg px-5 py-2.5">
        Submit
    </button>
</form>
```

### JavaScript (Client-Side)
```javascript
document.getElementById('email').addEventListener('blur', function() {
    const email = this.value;
    const errorElement = document.getElementById('email-error');
    
    if (!email.trim()) {
        showError('email', 'Email is required');
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showError('email', 'Invalid email address');
    } else {
        showSuccess('email');
    }
});
```

### PHP (Server-Side)
```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address';
    }
    
    if (empty($errors)) {
        // Process form
        $success = true;
    }
}
?>
```

## Best Practices

### 1. Always Validate on Server
- Client-side validation can be bypassed
- Never trust user input
- Server-side is the source of truth

### 2. Provide Clear Error Messages
- Be specific: "Password must be at least 8 characters" not "Invalid password"
- Show errors near the field
- Use consistent styling

### 3. Real-Time Feedback
- Validate on blur (when user leaves field)
- Clear errors on input (optional)
- Show success state for valid fields

### 4. Security
- Always use `htmlspecialchars()` when outputting user input
- Use prepared statements for database queries
- Sanitize input before processing

### 5. Accessibility
- Associate error messages with inputs using `aria-describedby`
- Use proper labels
- Ensure keyboard navigation works

### 6. UX Tips
- Don't validate on every keystroke (too aggressive)
- Validate on blur (when user finishes typing)
- Show loading state during submission
- Prevent double submission

## Advanced: Custom Validation Library

Create a reusable validation class:

```php
<?php
class FormValidator {
    private $errors = [];
    
    public function validate($field, $value, $rules) {
        foreach ($rules as $rule => $message) {
            switch ($rule) {
                case 'required':
                    if (empty(trim($value))) {
                        $this->errors[$field] = $message;
                        return false;
                    }
                    break;
                case 'email':
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $this->errors[$field] = $message;
                        return false;
                    }
                    break;
                case 'min':
                    if (strlen($value) < $rules['min']) {
                        $this->errors[$field] = $message;
                        return false;
                    }
                    break;
            }
        }
        return true;
    }
    
    public function getErrors() {
        return $this->errors;
    }
    
    public function isValid() {
        return empty($this->errors);
    }
}

// Usage
$validator = new FormValidator();
$validator->validate('email', $_POST['email'], [
    'required' => 'Email is required',
    'email' => 'Invalid email address'
]);

if ($validator->isValid()) {
    // Process form
} else {
    $errors = $validator->getErrors();
}
?>
```

## Testing

1. **Test empty fields** - Should show required error
2. **Test invalid formats** - Should show format error
3. **Test valid input** - Should show success or no error
4. **Test server-side** - Disable JavaScript and test
5. **Test edge cases** - Very long strings, special characters, etc.

## Resources

- **HTML5 Validation:** https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation
- **PHP Filter Functions:** https://www.php.net/manual/en/filter.filters.validate.php
- **Flowbite Forms:** https://flowbite.com/docs/forms/

---

**See `form-validation.php` for complete working examples!**

