<div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-card">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50 dark:bg-slate-700/50 text-slate-600 dark:text-slate-300">
      {{ $head }}
    </thead>
    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
      {{ $slot }}
    </tbody>
  </table>
</div>
