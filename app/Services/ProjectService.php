<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProjectService
{
    public function getAllProjects()
    {
        return Project::orderBy('created_at', 'desc')->get();
    }

    public function getFeaturedProjects()
    {
        return Project::where('is_featured', true)->orderBy('created_at', 'desc')->get();
    }

    public function createProject(array $data): Project
    {
        $data['slug'] = Str::slug($data['title']);
        
        if (isset($data['image'])) {
            $data['image_path'] = $data['image']->store('projects', 'public');
        }

        return Project::create($data);
    }

    public function updateProject(Project $project, array $data): Project
    {
        $data['slug'] = Str::slug($data['title']);

        if (isset($data['image'])) {
            if ($project->image_path) {
                Storage::disk('public')->delete($project->image_path);
            }
            $data['image_path'] = $data['image']->store('projects', 'public');
        }

        $project->update($data);
        return $project;
    }

    public function deleteProject(Project $project): bool
    {
        if ($project->image_path) {
            Storage::disk('public')->delete($project->image_path);
        }
        return $project->delete();
    }
}
