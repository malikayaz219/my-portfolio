<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\Site;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::published()->with('images')->get();

        return Inertia::render('Projects/Index', [
            'projects' => PageController::projectCards($projects),
            'industries' => $projects->pluck('industry')->unique()->values(),
            'seo' => Site::seo('projects', 'Projects', 'Selected Laravel projects: a study abroad CRM, a relief portal, a pharma application and an accounting system.', '/projects'),
        ]);
    }

    public function show(string $slug): Response
    {
        $project = Project::published()->with('images')->where('slug', $slug)->firstOrFail();
        $all = Project::published()->pluck('slug')->values();
        $i = $all->search($project->slug);
        $neighbour = fn (?string $s) => $s ? Project::where('slug', $s)->first(['title', 'slug']) : null;

        return Inertia::render('Projects/Show', [
            'project' => [
                'title' => $project->title,
                'slug' => $project->slug,
                'industry' => $project->industry,
                'tagline' => $project->tagline,
                'challenge' => $project->challenge,
                'solution' => $project->solution,
                'features' => $project->features ?? [],
                'modules' => $project->modules ?? [],
                'stack' => $project->stack ?? [],
                'clientName' => $project->publicClientName(),
                'images' => $project->images->map(fn ($img) => ['url' => $img->url, 'alt' => $img->alt ?: $project->title.' screenshot'])->values(),
            ],
            'prev' => $neighbour($all[$i - 1] ?? null),
            'next' => $neighbour($all[$i + 1] ?? null),
            'seo' => Site::seo("project_{$project->slug}", $project->title, $project->tagline, "/projects/{$project->slug}", [
                'image' => $project->images->first()?->url ?? asset('images/og-image.png'),
            ]),
        ]);
    }
}
