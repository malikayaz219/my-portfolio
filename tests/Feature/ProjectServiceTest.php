<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_projects_cms()
    {
        $response = $this->get('/admin/projects');
        $response->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_access_projects_cms()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/projects');
        $response->assertStatus(200);
    }

    public function test_creating_project_generates_slug()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/projects', [
            'title' => 'My Brand New Project',
            'description' => 'A short summary description of the brand new project.',
            'content' => '# My Project Case Study details.',
            'tags' => ['Laravel', 'Vite'],
            'is_featured' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', [
            'title' => 'My Brand New Project',
            'slug' => 'my-brand-new-project',
            'is_featured' => true,
        ]);
    }
}
