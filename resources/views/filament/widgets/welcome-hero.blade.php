<x-filament-widgets::widget>
    <div class="vx-hero">
        <div class="vx-hero-text">
            <h2>Welcome back, {{ $name }}! 🎉</h2>
            <p>{{ $unread ? "You have {$unread} unread ".\Illuminate\Support\Str::plural('message', $unread).'.' : 'Your inbox is all caught up.' }}</p>
            <div class="vx-hero-stats">
                <div><b>{{ $week }}</b><span>Enquiries / 7 days</span></div>
                <div><b>{{ $unread }}</b><span>Unread</span></div>
                <div><b>{{ $projects }}</b><span>Live projects</span></div>
                <div><b>{{ $services }}</b><span>Live services</span></div>
            </div>
        </div>
        <svg class="vx-hero-art" viewBox="0 0 200 200" aria-hidden="true"><defs><linearGradient id="vg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7ee8f2"/><stop offset="1" stop-color="#a18bff"/></linearGradient></defs><circle cx="100" cy="100" r="78" fill="url(#vg)" opacity=".9"/><circle cx="100" cy="100" r="54" fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="10"/><circle cx="100" cy="100" r="28" fill="#fff" fill-opacity=".35"/></svg>
    </div>
</x-filament-widgets::widget>
