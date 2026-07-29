<?php

namespace App\Http\Controllers;

use App\Services\ProjectService;
use App\Services\BlogService;
use App\Services\ContactService;
use App\Services\ExperienceService;
use App\Models\Service;
use App\Http\Requests\SubmitContactRequest;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function home(ProjectService $projectService)
    {
        return Inertia::render('Home', [
            'featuredProjects' => $projectService->getFeaturedProjects(),
        ]);
    }

    public function about(ExperienceService $experienceService)
    {
        return Inertia::render('About', [
            'experiences' => $experienceService->getAllExperiences(),
        ]);
    }

    public function services()
    {
        return Inertia::render('Services', [
            'services' => Service::orderBy('display_order')->get(),
        ]);
    }

    public function portfolio(ProjectService $projectService)
    {
        return Inertia::render('Projects/Index', [
            'projects' => $projectService->getAllProjects(),
        ]);
    }

    public function projectShow($slug)
    {
        $project = \App\Models\Project::where('slug', $slug)->firstOrFail();
        return Inertia::render('Projects/Show', [
            'project' => $project,
        ]);
    }

    public function blog(BlogService $blogService)
    {
        return Inertia::render('Blog/Index', [
            'posts' => $blogService->getPublishedPosts(),
        ]);
    }

    public function blogShow($slug)
    {
        $post = \App\Models\BlogPost::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
        return Inertia::render('Blog/Show', [
            'post' => $post,
        ]);
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }

    public function contactSubmit(SubmitContactRequest $request, ContactService $contactService)
    {
        $contactService->submitMessage($request->validated());
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
