<div
  x-show="loaded"
  x-init="window.addEventListener('DOMContentLoaded', () => {setTimeout(() => loaded = false, 500)})"
  class="fixed left-0 top-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black"
>
  <div class="flex flex-col items-center">
    <!-- Fancy spinner with double circles -->
    <div class="relative">
      <!-- Outer spinning circle -->
      <div class="h-16 w-16 animate-spin rounded-full border-4 border-gray-200 border-t-danger border-r-danger dark:border-gray-700"></div>

      <!-- Inner spinning circle (opposite direction) -->
      <div class="absolute top-2 left-2 h-12 w-12 animate-spin rounded-full border-4 border-gray-200 border-b-danger border-l-danger dark:border-gray-700" style="animation-direction: reverse;"></div>

      <!-- Center dot -->
      <div class="absolute top-1/2 left-1/2 h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full bg-danger"></div>
    </div>

    <!-- Loading text with pulse animation -->
    <p class="mt-4 text-sm font-medium text-gray-600 dark:text-gray-300 animate-pulse">
      Mohon Tunggu<span class="dots">...</span>
    </p>
  </div>

  <!-- Optional: Add a stylish fade-out transition -->
  <style>
    [x-show="loaded"] {
      transition: opacity 0.3s ease-out;
    }
    @keyframes dot-animation {
      0%, 20% { content: '.'; }
      40% { content: '..'; }
      60%, 100% { content: '...'; }
    }
    .dots::after {
      content: '';
      animation: dot-animation 1.5s infinite;
    }
  </style>
</div>
