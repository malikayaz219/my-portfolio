<?php

namespace App\Support;

use App\Models\Setting;

class Site
{
    /** Public site settings shared with every Inertia page. */
    public static function shared(): array
    {
        $c = config('portfolio.contact');

        return [
            'name' => config('portfolio.name'),
            'tagline' => config('portfolio.tagline'),
            'email' => Setting::get('email', $c['email']),
            'phone' => Setting::get('phone', $c['phone']),
            'whatsapp' => Setting::get('whatsapp', $c['whatsapp']),
            'github' => Setting::get('github', $c['github']),
            'linkedin' => Setting::get('linkedin', $c['linkedin']),
            'showClientName' => Setting::flag('show_client_name', true),
            'showCurrentJob' => Setting::flag('show_current_job', false),
        ];
    }

    /** SEO payload for a page: admin-editable title/description with sane defaults. */
    public static function seo(string $page, string $defaultTitle, string $defaultDescription, ?string $canonicalPath = null, array $extra = []): array
    {
        $title = Setting::get("meta_{$page}_title") ?: $defaultTitle;
        $description = Setting::get("meta_{$page}_description") ?: $defaultDescription;
        $name = config('portfolio.name');

        return array_merge([
            'title' => str_contains($title, $name) ? $title : "{$title} | {$name}",
            'description' => $description,
            'canonical' => url($canonicalPath ?? '/'),
            'image' => asset('images/og-image.png'),
            'type' => 'website',
        ], $extra);
    }
}
