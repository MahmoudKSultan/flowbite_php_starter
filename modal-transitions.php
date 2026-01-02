<?php
$pageTitle = "Modal Transitions - PHP + Tailwind + Flowbite";
include 'includes/header.php';
?>

<h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">Modal Transition Examples</h1>

<p class="text-lg text-gray-600 dark:text-gray-400 mb-8">
    Explore different modal transition animations. Each example shows a different way the modal content can appear.
</p>

<!-- Fade In Transition -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">1. Fade In (Default)</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Simple fade in animation - smooth and subtle.</p>
        <button data-modal-target="fade-modal" data-modal-toggle="fade-modal" 
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700">
            Open Fade Modal
        </button>

        <div id="fade-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-fade">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Fade In Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="fade-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal fades in smoothly.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Slide Down from Top -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">2. Slide Down from Top</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal slides down from the top of the screen.</p>
        <button data-modal-target="slide-top-modal" data-modal-toggle="slide-top-modal" 
                class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-green-600 dark:hover:bg-green-700">
            Open Slide Down Modal
        </button>

        <div id="slide-top-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-slide-top">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Slide Down Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="slide-top-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal slides down from the top.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Slide Up from Bottom -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">3. Slide Up from Bottom</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal slides up from the bottom of the screen.</p>
        <button data-modal-target="slide-bottom-modal" data-modal-toggle="slide-bottom-modal" 
                class="text-white bg-purple-700 hover:bg-purple-800 focus:ring-4 focus:outline-none focus:ring-purple-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-purple-600 dark:hover:bg-purple-700">
            Open Slide Up Modal
        </button>

        <div id="slide-bottom-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-slide-bottom">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Slide Up Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="slide-bottom-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal slides up from the bottom.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Slide In from Left -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">4. Slide In from Left</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal slides in from the left side.</p>
        <button data-modal-target="slide-left-modal" data-modal-toggle="slide-left-modal" 
                class="text-white bg-yellow-700 hover:bg-yellow-800 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-yellow-600 dark:hover:bg-yellow-700">
            Open Slide Left Modal
        </button>

        <div id="slide-left-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-slide-left">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Slide Left Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="slide-left-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal slides in from the left.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Slide In from Right -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">5. Slide In from Right</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal slides in from the right side.</p>
        <button data-modal-target="slide-right-modal" data-modal-toggle="slide-right-modal" 
                class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-red-600 dark:hover:bg-red-700">
            Open Slide Right Modal
        </button>

        <div id="slide-right-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-slide-right">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Slide Right Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="slide-right-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal slides in from the right.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Zoom In -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">6. Zoom In</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal zooms in from the center with scale effect.</p>
        <button data-modal-target="zoom-modal" data-modal-toggle="zoom-modal" 
                class="text-white bg-indigo-700 hover:bg-indigo-800 focus:ring-4 focus:outline-none focus:ring-indigo-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-indigo-600 dark:hover:bg-indigo-700">
            Open Zoom Modal
        </button>

        <div id="zoom-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-zoom">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Zoom In Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="zoom-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal zooms in from the center.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Zoom Out -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">7. Zoom Out</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal starts large and zooms out to normal size.</p>
        <button data-modal-target="zoom-out-modal" data-modal-toggle="zoom-out-modal" 
                class="text-white bg-pink-700 hover:bg-pink-800 focus:ring-4 focus:outline-none focus:ring-pink-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-pink-600 dark:hover:bg-pink-700">
            Open Zoom Out Modal
        </button>

        <div id="zoom-out-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-zoom-out">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Zoom Out Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="zoom-out-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal zooms out from large to normal.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Flip Horizontal -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">8. Flip Horizontal</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal flips horizontally like a card.</p>
        <button data-modal-target="flip-h-modal" data-modal-toggle="flip-h-modal" 
                class="text-white bg-teal-700 hover:bg-teal-800 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-teal-600 dark:hover:bg-teal-700">
            Open Flip Horizontal Modal
        </button>

        <div id="flip-h-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-flip-h">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Flip Horizontal Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="flip-h-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal flips horizontally.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Flip Vertical -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">9. Flip Vertical</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal flips vertically like a card.</p>
        <button data-modal-target="flip-v-modal" data-modal-toggle="flip-v-modal" 
                class="text-white bg-cyan-700 hover:bg-cyan-800 focus:ring-4 focus:outline-none focus:ring-cyan-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-cyan-600 dark:hover:bg-cyan-700">
            Open Flip Vertical Modal
        </button>

        <div id="flip-v-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-flip-v">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Flip Vertical Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="flip-v-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal flips vertically.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bounce In -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">10. Bounce In</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal bounces in with a playful effect.</p>
        <button data-modal-target="bounce-modal" data-modal-toggle="bounce-modal" 
                class="text-white bg-orange-700 hover:bg-orange-800 focus:ring-4 focus:outline-none focus:ring-orange-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-orange-600 dark:hover:bg-orange-700">
            Open Bounce Modal
        </button>

        <div id="bounce-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-bounce">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Bounce In Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="bounce-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal bounces in with a fun effect!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rotate In -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">11. Rotate In</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <p class="text-gray-600 dark:text-gray-400 mb-4">Modal rotates in with a spin effect.</p>
        <button data-modal-target="rotate-modal" data-modal-toggle="rotate-modal" 
                class="text-white bg-rose-700 hover:bg-rose-800 focus:ring-4 focus:outline-none focus:ring-rose-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-rose-600 dark:hover:bg-rose-700">
            Open Rotate Modal
        </button>

        <div id="rotate-modal" tabindex="-1" aria-hidden="true" 
             class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800 modal-rotate">
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Rotate In Modal</h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm w-8 h-8" data-modal-hide="rotate-modal">
                            <span class="sr-only">Close</span>×
                        </button>
                    </div>
                    <div class="p-4 md:p-5">
                        <p class="text-gray-500 dark:text-gray-400">This modal rotates in with a spin.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Code Examples Section -->
<section class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">How to Use These Transitions</h2>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">HTML Structure</h3>
        <pre class="bg-gray-100 dark:bg-gray-900 p-4 rounded-lg overflow-x-auto text-sm"><code>&lt;!-- Modal with transition class --&gt;
&lt;div id="my-modal" class="hidden ..."&gt;
    &lt;div class="relative p-4 w-full max-w-2xl"&gt;
        &lt;div class="relative bg-white rounded-lg shadow modal-fade"&gt;
            &lt;!-- Modal content --&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>

        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 mt-6">Available Transition Classes</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-fade</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Simple fade in</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-slide-top</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Slide from top</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-slide-bottom</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Slide from bottom</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-slide-left</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Slide from left</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-slide-right</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Slide from right</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-zoom</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Zoom in</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-zoom-out</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Zoom out</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-flip-h</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Flip horizontal</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-flip-v</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Flip vertical</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-bounce</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Bounce in</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded">
                <code class="text-sm">modal-rotate</code>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Rotate in</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

