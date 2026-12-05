@php $unread = \App\Models\ContactMessage::whereNull('read_at')->count(); @endphp
<div class="vx-navbar">
    <div class="vx-search">@livewire(\Filament\Livewire\GlobalSearch::class)</div>
    <div class="vx-actions">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="vx-site">View site ↗</a>
        <x-filament-panels::theme-switcher />
        <a href="{{ \App\Filament\Resources\ContactMessages\ContactMessageResource::getUrl() }}" class="vx-bell" aria-label="Messages">
            <x-filament::icon icon="heroicon-o-bell" class="h-6 w-6" />
            @if ($unread)<i></i>@endif
        </a>
        <span class="vx-avatar"><img src="{{ asset('images/logo-mark.svg') }}" alt="{{ auth()->user()?->name }}"></span>
    </div>
</div>
