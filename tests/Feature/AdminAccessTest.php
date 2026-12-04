<?php

use App\Models\User;

beforeEach(fn () => config(['portfolio.admin_email' => 'owner@example.com']));

it('redirects guests to the admin login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk();
});

it('lets the owner into the panel', function () {
    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $this->actingAs($owner)->get('/admin')->assertOk();
    $this->actingAs($owner)->get('/admin/projects')->assertOk();
    $this->actingAs($owner)->get('/admin/contact-messages')->assertOk();
    $this->actingAs($owner)->get('/admin/manage-settings')->assertOk();
});

it('blocks any other account', function () {
    $other = User::factory()->create(['email' => 'someone@example.com']);
    $this->actingAs($other)->get('/admin')->assertForbidden();
});

it('lets the owner edit a project and shows the change on the site', function () {
    $this->seed(Database\Seeders\ProjectSeeder::class);
    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $project = App\Models\Project::where('slug', 'study-abroad-crm')->first();

    $this->actingAs($owner);
    $this->get("/admin/projects/{$project->id}/edit")->assertOk();

    Livewire\Livewire::test(App\Filament\Resources\Projects\Pages\EditProject::class, ['record' => $project->getKey()])
        ->fillForm(['tagline' => 'Edited from admin'])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->get('/projects/study-abroad-crm')->assertInertia(fn ($p) => $p->where('project.tagline', 'Edited from admin'));
});
