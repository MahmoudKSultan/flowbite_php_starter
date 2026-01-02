<?php
$pageTitle = "Home - PHP + Tailwind + Flowbite";
include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Welcome to PHP + Tailwind + Flowbite</h1>
    <p class="text-lg text-gray-600 dark:text-gray-400">A modern setup for traditional PHP development with TailwindCSS and Flowbite components.</p>
</div>

<!-- Hero Section -->
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 mb-8">
    <div class="max-w-2xl">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Get Started</h2>
        <p class="text-gray-600 dark:text-gray-400 mb-6">
            This project includes all the essential Flowbite components you need for building modern web applications.
        </p>
        <div class="flex gap-4">
            <a href="components.php" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                View Components
            </a>
            <a href="forms.php" class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                Explore Forms
            </a>
        </div>
    </div>
</div>

<!-- Feature Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Components</h3>
        </div>
        <p class="text-gray-600 dark:text-gray-400">Pre-built UI components including buttons, cards, badges, and more.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Forms</h3>
        </div>
        <p class="text-gray-600 dark:text-gray-400">Beautiful form inputs, selects, checkboxes, and validation examples.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Modals</h3>
        </div>
        <p class="text-gray-600 dark:text-gray-400">Interactive modals and dialogs for user interactions and confirmations.</p>
    </div>
</div>

<!-- Quick Links -->
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Quick Navigation</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="components.php" class="block p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <span class="font-medium text-gray-900 dark:text-white">Components</span>
        </a>
        <a href="forms.php" class="block p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <span class="font-medium text-gray-900 dark:text-white">Forms</span>
        </a>
        <a href="modals.php" class="block p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <span class="font-medium text-gray-900 dark:text-white">Modals</span>
        </a>
        <a href="https://flowbite.com/docs/getting-started/introduction/" target="_blank" class="block p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
            <span class="font-medium text-gray-900 dark:text-white">Flowbite Docs</span>
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

