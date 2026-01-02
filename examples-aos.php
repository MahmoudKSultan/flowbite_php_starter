<?php
$pageTitle = "AOS Animation Example - PHP + Tailwind + Flowbite";
// Include AOS CSS in header
$includeAOS = true;
include 'includes/header.php';
?>

<h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">AOS (Animate On Scroll) Example</h1>

<div class="mb-8 bg-blue-50 dark:bg-gray-800 p-6 rounded-lg">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">How to Install AOS</h2>
    <ol class="list-decimal list-inside space-y-2 text-gray-700 dark:text-gray-300">
        <li>Run: <code class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">npm install aos</code></li>
        <li>Add CSS to header.php: <code class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">&lt;link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"&gt;</code></li>
        <li>Add JS to footer.php: <code class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">&lt;script src="https://unpkg.com/aos@2.3.1/dist/aos.js"&gt;&lt;/script&gt;</code></li>
        <li>Initialize: <code class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">AOS.init();</code></li>
    </ol>
</div>

<!-- Fade Up Animation -->
<section class="mb-12" data-aos="fade-up">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Fade Up</h2>
        <p class="text-gray-600 dark:text-gray-400">This section fades up when you scroll to it.</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attribute: <code>data-aos="fade-up"</code></p>
    </div>
</section>

<!-- Fade Down Animation -->
<section class="mb-12" data-aos="fade-down">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Fade Down</h2>
        <p class="text-gray-600 dark:text-gray-400">This section fades down when you scroll to it.</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attribute: <code>data-aos="fade-down"</code></p>
    </div>
</section>

<!-- Zoom In Animation -->
<section class="mb-12" data-aos="zoom-in">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Zoom In</h2>
        <p class="text-gray-600 dark:text-gray-400">This section zooms in when you scroll to it.</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attribute: <code>data-aos="zoom-in"</code></p>
    </div>
</section>

<!-- Slide Left Animation -->
<section class="mb-12" data-aos="slide-left">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Slide Left</h2>
        <p class="text-gray-600 dark:text-gray-400">This section slides in from the left.</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attribute: <code>data-aos="slide-left"</code></p>
    </div>
</section>

<!-- Slide Right Animation -->
<section class="mb-12" data-aos="slide-right">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Slide Right</h2>
        <p class="text-gray-600 dark:text-gray-400">This section slides in from the right.</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attribute: <code>data-aos="slide-right"</code></p>
    </div>
</section>

<!-- Flip Left Animation -->
<section class="mb-12" data-aos="flip-left">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Flip Left</h2>
        <p class="text-gray-600 dark:text-gray-400">This section flips from the left.</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attribute: <code>data-aos="flip-left"</code></p>
    </div>
</section>

<!-- Multiple Cards with Stagger -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6" data-aos="fade-up" data-aos-delay="0">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Card 1</h3>
        <p class="text-gray-600 dark:text-gray-400">No delay</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6" data-aos="fade-up" data-aos-delay="100">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Card 2</h3>
        <p class="text-gray-600 dark:text-gray-400">100ms delay</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6" data-aos="fade-up" data-aos-delay="200">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Card 3</h3>
        <p class="text-gray-600 dark:text-gray-400">200ms delay</p>
    </div>
</div>

<!-- Duration Example -->
<section class="mb-12" data-aos="fade-up" data-aos-duration="2000">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Custom Duration</h2>
        <p class="text-gray-600 dark:text-gray-400">This animation takes 2 seconds (slower than default).</p>
        <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Attributes: <code>data-aos="fade-up" data-aos-duration="2000"</code></p>
    </div>
</section>

<div class="bg-green-50 dark:bg-gray-800 p-6 rounded-lg mb-8">
    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">✅ AOS is Now Active!</h3>
    <p class="text-gray-700 dark:text-gray-300 mb-2">
        AOS (Animate On Scroll) is now included and initialized on this page. Scroll down to see the animations in action!
    </p>
    <p class="text-sm text-gray-600 dark:text-gray-400">
        To use AOS on other pages, set <code class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded">$includeAOS = true;</code> before including the header.
    </p>
</div>

<?php include 'includes/footer.php'; ?>

