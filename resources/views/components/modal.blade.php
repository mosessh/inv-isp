@props(['open' => false, 'title' => null, 'id' => ''])
<div x-data="{open: @js($open)}" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
  <div @click="open=false" class="absolute inset-0 bg-slate-900/60 backdrop-blur"></div>
  <div class="relative z-10 w-full max-w-lg bg-white dark:bg-slate-800 rounded-2xl shadow-card border border-slate-200 dark:border-slate-700">
    <div class="px-5 py-4 flex items-center justify-between border-b border-slate-200 dark:border-slate-700">
      <h3 class="text-sm font-semibold">{{ $title }}</h3>
      <button @click="open=false" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>
    <div class="p-5">
      {{ $slot }}
    </div>
  </div>
</div>
