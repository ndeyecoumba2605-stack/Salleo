{{-- Messages flash : affichés en « toast » en haut à droite, disparaissent seuls --}}
@php
    $messages = collect([
        ['type' => 'success', 'text' => session('status')],
        ['type' => 'error', 'text' => session('error')],
    ])->filter(fn ($m) => $m['text'] && is_string($m['text'])
        && ! in_array($m['text'], ['verification-link-sent', 'profile-updated', 'password-updated']));
@endphp

@foreach ($messages as $m)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-cloak
         x-transition.opacity.duration.300ms role="status"
         class="pointer-events-auto flex items-start gap-3 rounded-2xl bg-white p-4 shadow-pop ring-1 {{ $m['type'] === 'error' ? 'ring-rose-200' : 'ring-emerald-200' }}">
        <span class="mt-0.5 {{ $m['type'] === 'error' ? 'text-rose-500' : 'text-emerald-500' }}">
            <x-icon :name="$m['type'] === 'error' ? 'warning' : 'check'" class="h-5 w-5" />
        </span>
        <p class="flex-1 text-sm font-medium text-slate-700">{{ $m['text'] }}</p>
        <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600" aria-label="Fermer">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endforeach
