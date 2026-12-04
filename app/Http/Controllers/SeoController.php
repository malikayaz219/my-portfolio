<?php

namespace App\Http\Controllers;

use App\Models\Project;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect(['/', '/about', '/services', '/projects', '/contact', '/privacy'])
            ->map(fn ($p) => ['loc' => url($p), 'lastmod' => null]);

        Project::published()->get(['slug', 'updated_at'])->each(
            fn ($p) => $urls->push(['loc' => url("/projects/{$p->slug}"), 'lastmod' => $p->updated_at->toAtomString()])
        );

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body)->header('Content-Type', 'text/plain');
    }
}
