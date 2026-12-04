<?php

use App\Models\Project;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('serves every public page', function (string $path) {
    $this->get($path)->assertOk();
})->with(['/', '/about', '/services', '/projects', '/contact', '/privacy', '/sitemap.xml', '/robots.txt']);

it('serves each published project and 404s unknown ones', function () {
    foreach (Project::published()->get() as $p) {
        $this->get("/projects/{$p->slug}")->assertOk();
    }
    $this->get('/projects/does-not-exist')->assertNotFound();
});

it('hides unpublished projects', function () {
    Project::where('slug', 'accounting-application')->update(['is_published' => false]);
    $this->get('/projects/accounting-application')->assertNotFound();
    expect($this->get('/sitemap.xml')->getContent())->not->toContain('accounting-application');
});

it('lists projects in the sitemap and blocks admin in robots', function () {
    expect($this->get('/sitemap.xml')->getContent())->toContain('/projects/study-abroad-crm');
    expect($this->get('/robots.txt')->getContent())->toContain('Disallow: /admin');
});

it('respects the show_client_name flag', function () {
    $this->get('/projects/orphan-sponsorship-relief-portal')->assertInertia(fn ($p) => $p->where('project.clientName', 'Global Ehsan Relief'));
    Setting::put('show_client_name', false);
    $this->get('/projects/orphan-sponsorship-relief-portal')->assertInertia(fn ($p) => $p->where('project.clientName', null));
});

it('hides the current job unless the flag is on', function () {
    $this->get('/about')->assertInertia(fn ($p) => $p->has('timeline', 2));
    Setting::put('show_current_job', true);
    $this->get('/about')->assertInertia(fn ($p) => $p->has('timeline', 3));
});

it('never exposes real project names or links', function () {
    $html = '';
    foreach (['/', '/about', '/services', '/projects', '/projects/study-abroad-crm', '/contact'] as $path) {
        $html .= $this->get($path)->getContent();
    }
    foreach (['adiuvo', 'nutrix', 'gerp', 'e-books.pk'] as $needle) {
        expect(strtolower($html))->not->toContain($needle);
    }
});
