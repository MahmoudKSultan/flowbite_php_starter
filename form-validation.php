<?php
$pageTitle = "Form Validation - PHP + Tailwind + Flowbite";

// Handle form submission (server-side validation example)
$errors = [];
$success = false;
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Server-side validation
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $age = $_POST['age'] ?? '';
    $website = trim($_POST['website'] ?? '');
    $terms = isset($_POST['terms']) ? true : false;
    
    // Validate name
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters';
    }
    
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
    
    // Validate confirm password
    if (empty($confirmPassword)) {
        $errors['confirm_password'] = 'Please confirm your password';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    // Validate age
    if (empty($age)) {
        $errors['age'] = 'Age is required';
    } elseif (!is_numeric($age) || $age < 18 || $age > 120) {
        $errors['age'] = 'Age must be between 18 and 120';
    }
    
    // Validate website (optional field)
    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors['website'] = 'Please enter a valid URL';
    }
    
    // Validate terms
    if (!$terms) {
        $errors['terms'] = 'You must accept the terms and conditions';
    }
    
    // If no errors, form is valid
    if (empty($errors)) {
        $success = true;
        $formData = [
            'name' => $name,
            'email' => $email,
            'age' => $age,
            'website' => $website
        ];
    }
}

include 'includes/header.php';
?>

<h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">Form Validation Examples</h1>

<!-- Success Message -->
<?php if ($success): ?>
<div class="mb-8 p-4 text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
    <div class="flex">
        <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
        </svg>
        <span class="sr-only">Success</span>
        <div class="ml-3 text-sm font-medium">
            Form submitted successfully! 
            <?php if (!empty($formData)): ?>
                <br>Name: <?php echo htmlspecialchars($formData['name']); ?>, 
                Email: <?php echo htmlspecialchars($formData['email']); ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Client-Side Validation Form -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Client-Side Validation (Real-time)</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-6">
            This form validates in real-time as you type. Errors appear immediately without submitting.
        </p>
        
        <form id="client-validation-form" class="space-y-6" novalidate>
            <!-- Name Field -->
            <div>
                <label for="client-name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Full Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="client-name" name="client-name" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="John Doe" required>
                <p class="mt-2 text-sm text-red-600 dark:text-red-500 hidden" id="client-name-error"></p>
            </div>

            <!-- Email Field -->
            <div>
                <label for="client-email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Email Address <span class="text-red-500">*</span>
                </label>
                <input type="email" id="client-email" name="client-email" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="john@example.com" required>
                <p class="mt-2 text-sm text-red-600 dark:text-red-500 hidden" id="client-email-error"></p>
            </div>

            <!-- Password Field -->
            <div>
                <label for="client-password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Password <span class="text-red-500">*</span>
                </label>
                <input type="password" id="client-password" name="client-password" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="••••••••" required>
                <p class="mt-2 text-sm text-red-600 dark:text-red-500 hidden" id="client-password-error"></p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Must be at least 8 characters</p>
            </div>

            <!-- Confirm Password Field -->
            <div>
                <label for="client-confirm-password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Confirm Password <span class="text-red-500">*</span>
                </label>
                <input type="password" id="client-confirm-password" name="client-confirm-password" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="••••••••" required>
                <p class="mt-2 text-sm text-red-600 dark:text-red-500 hidden" id="client-confirm-password-error"></p>
            </div>

            <!-- Phone Field (with pattern) -->
            <div>
                <label for="client-phone" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Phone Number
                </label>
                <input type="tel" id="client-phone" name="client-phone" 
                       pattern="[0-9]{10,15}" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="1234567890">
                <p class="mt-2 text-sm text-red-600 dark:text-red-500 hidden" id="client-phone-error"></p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">10-15 digits only</p>
            </div>

            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Submit Form
            </button>
        </form>
    </div>
</section>

<!-- Server-Side Validation Form -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Server-Side Validation</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-6">
            This form validates on the server after submission. Errors are shown after form submit.
        </p>
        
        <form method="POST" action="" class="space-y-6">
            <!-- Name Field -->
            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Full Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                       class="<?php echo isset($errors['name']) ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500' : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500'; ?> border text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="John Doe" required>
                <?php if (isset($errors['name'])): ?>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['name']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Email Field -->
            <div>
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Email Address <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                       class="<?php echo isset($errors['email']) ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500' : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500'; ?> border text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="john@example.com" required>
                <?php if (isset($errors['email'])): ?>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['email']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Password <span class="text-red-500">*</span>
                </label>
                <input type="password" id="password" name="password" 
                       class="<?php echo isset($errors['password']) ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500' : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500'; ?> border text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="••••••••" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['password']); ?></p>
                <?php endif; ?>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Must be at least 8 characters</p>
            </div>

            <!-- Confirm Password Field -->
            <div>
                <label for="confirm_password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Confirm Password <span class="text-red-500">*</span>
                </label>
                <input type="password" id="confirm_password" name="confirm_password" 
                       class="<?php echo isset($errors['confirm_password']) ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500' : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500'; ?> border text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="••••••••" required>
                <?php if (isset($errors['confirm_password'])): ?>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['confirm_password']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Age Field -->
            <div>
                <label for="age" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Age <span class="text-red-500">*</span>
                </label>
                <input type="number" id="age" name="age" min="18" max="120"
                       value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>"
                       class="<?php echo isset($errors['age']) ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500' : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500'; ?> border text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="25" required>
                <?php if (isset($errors['age'])): ?>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['age']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Website Field (Optional) -->
            <div>
                <label for="website" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Website (Optional)
                </label>
                <input type="url" id="website" name="website" 
                       value="<?php echo htmlspecialchars($_POST['website'] ?? ''); ?>"
                       class="<?php echo isset($errors['website']) ? 'bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500' : 'bg-gray-50 border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500'; ?> border text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="https://example.com">
                <?php if (isset($errors['website'])): ?>
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['website']); ?></p>
                <?php endif; ?>
            </div>

            <!-- Terms Checkbox -->
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="terms" name="terms" type="checkbox" 
                           class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" 
                           required>
                </div>
                <label for="terms" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                    I agree to the <a href="#" class="text-blue-600 hover:underline dark:text-blue-500">terms and conditions</a>
                    <span class="text-red-500">*</span>
                </label>
            </div>
            <?php if (isset($errors['terms'])): ?>
                <p class="text-sm text-red-600 dark:text-red-500"><?php echo htmlspecialchars($errors['terms']); ?></p>
            <?php endif; ?>

            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Submit Form
            </button>
        </form>
    </div>
</section>

<!-- Validation States Examples -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Validation States</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="space-y-6">
            <!-- Success State -->
            <div>
                <label for="success-input" class="block mb-2 text-sm font-medium text-green-700 dark:text-green-500">
                    Success Input
                </label>
                <input type="text" id="success-input" 
                       class="bg-green-50 border border-green-500 text-green-900 placeholder-green-700 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-green-100 dark:border-green-400" 
                       placeholder="Valid input" value="john@example.com">
                <p class="mt-2 text-sm text-green-600 dark:text-green-500">
                    <span class="font-medium">Well done!</span> This input is valid.
                </p>
            </div>

            <!-- Error State -->
            <div>
                <label for="error-input" class="block mb-2 text-sm font-medium text-red-700 dark:text-red-500">
                    Error Input
                </label>
                <input type="text" id="error-input" 
                       class="bg-red-50 border border-red-500 text-red-900 placeholder-red-700 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-2.5 dark:bg-red-100 dark:border-red-400" 
                       placeholder="Invalid input" value="invalid-email">
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">
                    <span class="font-medium">Error!</span> Please enter a valid email address.
                </p>
            </div>

            <!-- Normal State -->
            <div>
                <label for="normal-input" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Normal Input
                </label>
                <input type="text" id="normal-input" 
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" 
                       placeholder="Enter text">
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Client-Side Validation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('client-validation-form');
    
    if (!form) return;
    
    // Validation rules
    const validators = {
        'client-name': {
            validate: (value) => {
                if (!value.trim()) return 'Name is required';
                if (value.trim().length < 2) return 'Name must be at least 2 characters';
                return null;
            }
        },
        'client-email': {
            validate: (value) => {
                if (!value.trim()) return 'Email is required';
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) return 'Please enter a valid email address';
                return null;
            }
        },
        'client-password': {
            validate: (value) => {
                if (!value) return 'Password is required';
                if (value.length < 8) return 'Password must be at least 8 characters';
                return null;
            }
        },
        'client-confirm-password': {
            validate: (value) => {
                const password = document.getElementById('client-password').value;
                if (!value) return 'Please confirm your password';
                if (value !== password) return 'Passwords do not match';
                return null;
            }
        },
        'client-phone': {
            validate: (value) => {
                if (value && !/^[0-9]{10,15}$/.test(value)) {
                    return 'Phone number must be 10-15 digits';
                }
                return null;
            }
        }
    };
    
    // Show error
    function showError(inputId, message) {
        const input = document.getElementById(inputId);
        const errorElement = document.getElementById(inputId + '-error');
        
        if (input && errorElement) {
            input.classList.remove('border-gray-300', 'border-green-500');
            input.classList.add('border-red-500', 'bg-red-50');
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }
    }
    
    // Show success
    function showSuccess(inputId) {
        const input = document.getElementById(inputId);
        const errorElement = document.getElementById(inputId + '-error');
        
        if (input && errorElement) {
            input.classList.remove('border-gray-300', 'border-red-500', 'bg-red-50');
            input.classList.add('border-green-500', 'bg-green-50');
            errorElement.classList.add('hidden');
        }
    }
    
    // Clear validation state
    function clearValidation(inputId) {
        const input = document.getElementById(inputId);
        const errorElement = document.getElementById(inputId + '-error');
        
        if (input && errorElement) {
            input.classList.remove('border-red-500', 'bg-red-50', 'border-green-500', 'bg-green-50');
            input.classList.add('border-gray-300');
            errorElement.classList.add('hidden');
        }
    }
    
    // Validate single field
    function validateField(inputId) {
        const input = document.getElementById(inputId);
        if (!input || !validators[inputId]) return;
        
        const value = input.value;
        const error = validators[inputId].validate(value);
        
        if (error) {
            showError(inputId, error);
            return false;
        } else {
            showSuccess(inputId);
            return true;
        }
    }
    
    // Real-time validation on input
    Object.keys(validators).forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            // Validate on blur (when user leaves field)
            input.addEventListener('blur', () => validateField(inputId));
            
            // Clear error on input (optional - for better UX)
            input.addEventListener('input', () => {
                if (input.classList.contains('border-red-500')) {
                    clearValidation(inputId);
                }
            });
        }
    });
    
    // Special handling for confirm password - validate when password changes
    const passwordInput = document.getElementById('client-password');
    const confirmPasswordInput = document.getElementById('client-confirm-password');
    
    if (passwordInput && confirmPasswordInput) {
        passwordInput.addEventListener('input', () => {
            if (confirmPasswordInput.value) {
                validateField('client-confirm-password');
            }
        });
    }
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        let isValid = true;
        Object.keys(validators).forEach(inputId => {
            if (!validateField(inputId)) {
                isValid = false;
            }
        });
        
        if (isValid) {
            // Form is valid - you can submit it or show success message
            alert('Form is valid! In a real application, this would be submitted to the server.');
            // form.submit(); // Uncomment to actually submit
        } else {
            // Scroll to first error
            const firstError = form.querySelector('.border-red-500');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>

