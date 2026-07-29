<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ProjectService;
use App\Services\BlogService;
use App\Services\ContactService;
use App\Services\ExperienceService;
use App\Models\Project;
use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\ContactMessage;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\StoreBlogPostRequest;
use App\Http\Requests\StoreExperienceRequest;
use Inertia\Inertia;

class AdminController extends Controller
{
    // --- AUTHENTICATION ---
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return Inertia::render('Admin/Login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // --- DASHBOARD ---
    public function dashboard(ContactService $contactService)
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->take(5)->get();
        
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'totalProjects' => Project::count(),
                'totalBlogs' => BlogPost::count(),
                'unreadMessages' => ContactMessage::where('is_read', false)->count(),
                'totalMessages' => ContactMessage::count(),
            ],
            'recentMessages' => $messages,
        ]);
    }

    // --- PROJECTS CMS ---
    public function projects(ProjectService $projectService)
    {
        return Inertia::render('Admin/Projects', [
            'projects' => $projectService->getAllProjects(),
        ]);
    }

    public function storeProject(StoreProjectRequest $request, ProjectService $projectService)
    {
        $projectService->createProject($request->validated());
        return redirect()->back()->with('success', 'Project created successfully!');
    }

    public function updateProject(Project $project, StoreProjectRequest $request, ProjectService $projectService)
    {
        $projectService->updateProject($project, $request->validated());
        return redirect()->back()->with('success', 'Project updated successfully!');
    }

    public function deleteProject(Project $project, ProjectService $projectService)
    {
        $projectService->deleteProject($project);
        return redirect()->back()->with('success', 'Project deleted successfully!');
    }

    // --- BLOG POSTS CMS ---
    public function blogs(BlogService $blogService)
    {
        return Inertia::render('Admin/Blogs', [
            'blogs' => $blogService->getAllPosts(),
        ]);
    }

    public function storeBlog(StoreBlogPostRequest $request, BlogService $blogService)
    {
        $blogService->createPost($request->validated());
        return redirect()->back()->with('success', 'Blog post created successfully!');
    }

    public function updateBlog(BlogPost $blog, StoreBlogPostRequest $request, BlogService $blogService)
    {
        $blogService->updatePost($blog, $request->validated());
        return redirect()->back()->with('success', 'Blog post updated successfully!');
    }

    public function deleteBlog(BlogPost $blog, BlogService $blogService)
    {
        $blogService->deletePost($blog);
        return redirect()->back()->with('success', 'Blog post deleted successfully!');
    }

    // --- EXPERIENCES CMS ---
    public function experiences(ExperienceService $experienceService)
    {
        return Inertia::render('Admin/Experiences', [
            'experiences' => $experienceService->getAllExperiences(),
        ]);
    }

    public function storeExperience(StoreExperienceRequest $request, ExperienceService $experienceService)
    {
        $experienceService->createExperience($request->validated());
        return redirect()->back()->with('success', 'Timeline event created successfully!');
    }

    public function updateExperience(Experience $experience, StoreExperienceRequest $request, ExperienceService $experienceService)
    {
        $experienceService->updateExperience($experience, $request->validated());
        return redirect()->back()->with('success', 'Timeline event updated successfully!');
    }

    public function deleteExperience(Experience $experience, ExperienceService $experienceService)
    {
        $experienceService->deleteExperience($experience);
        return redirect()->back()->with('success', 'Timeline event deleted successfully!');
    }

    // --- CONTACT MESSAGES CMS ---
    public function messages(ContactService $contactService)
    {
        return Inertia::render('Admin/Messages', [
            'messages' => $contactService->getMessages(),
        ]);
    }

    public function readMessage(ContactMessage $message, ContactService $contactService)
    {
        $contactService->markAsRead($message);
        return redirect()->back()->with('success', 'Message marked as read.');
    }

    public function deleteMessage(ContactMessage $message, ContactService $contactService)
    {
        $contactService->deleteMessage($message);
        return redirect()->back()->with('success', 'Message deleted successfully!');
    }
}
