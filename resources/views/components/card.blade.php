@props(['title' => null, 'actions' => null])
<div {{ $attributes->merge(['class' => 'bg-white dark:bg-slate-800 rounded-2xl shadow-card border border-slate-100 dark:border-slate-700']) }}>
  @if($title || $actions)
    <div class="px-5 py-4 flex items-center justify-between border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-sm font-semibold">{{ $title }}</h3>
      <div>{{ $actions }}</div>
    </div>
  @endif
  <div class="p-5">
    {{ $slot }}
  </div>
</div>
