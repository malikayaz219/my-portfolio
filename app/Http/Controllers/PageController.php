<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Support\Site;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home', [
            'services' => Service::published()->get(['id', 'title', 'slug', 'icon', 'summary']),
            'projects' => $this->projectCards(Project::published()->where('is_featured', true)->with('images')->get()),
            'testimonials' => Testimonial::where('is_published', true)->get(['id', 'name', 'company', 'quote']),
            'seo' => Site::seo('home', config('portfolio.name'), 'AI Brain Technologies builds fast, secure web applications, CRMs and portals with Laravel and modern frontends like Vue, React and Next.js.', '/'),
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('About', [
            'timeline' => $this->timeline(),
            'seo' => Site::seo('about', 'About', 'AI Brain Technologies is a software company focused on building reliable web applications with Laravel. Meet the founder, Muhammad Ayaz.', '/about'),
        ]);
    }

    public function services(): Response
    {
        return Inertia::render('Services', [
            'services' => Service::published()->get(),
            'faqs' => Faq::orderBy('sort_order')->get(['id', 'question', 'answer']),
            'seo' => Site::seo('services', 'Services', 'Custom web apps, CRM and ERP systems, company websites, SaaS, APIs, e-commerce, upgrades and hosting, all built on Laravel.', '/services'),
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('Contact', [
            'services' => Service::published()->pluck('title'),
            'budgets' => ContactRequest::BUDGETS,
            'seo' => Site::seo('contact', 'Contact', 'Tell us about your project. AI Brain Technologies replies within 24 hours.', '/contact'),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Privacy', [
            'seo' => Site::seo('privacy', 'Privacy Policy', 'How AI Brain Technologies uses the information you send through the contact form.', '/privacy'),
        ]);
    }

    /** @return array<int, array<string, string>> */
    private function timeline(): array
    {
        $items = [
            ['when' => '2020 to 2024', 'title' => 'BS Computer Science', 'where' => 'KFUEIT', 'detail' => 'Software Engineering, Database Management Systems, OOP, Data Structures & Algorithms, Web Development.'],
            ['when' => 'Jul 2024 to Dec 2024', 'title' => 'Full Stack Developer Intern', 'where' => '7 Kings Code', 'detail' => '6 months building backend logic in Laravel and Drupal, with clean interfaces in Vue.js, HTML5, CSS3 and Bootstrap.'],
        ];

        $items[] = ['when' => '2026 to present', 'title' => 'Laravel Developer', 'where' => 'The Millionaire Soft', 'detail' => '1 year building web applications with Laravel and Vue.js.'];

        if (Setting::flag('show_current_job', false)) {
            $items[] = ['when' => 'Mar 2026 to present', 'title' => 'Junior Laravel Developer', 'where' => 'Sunrise Tech Solutions', 'detail' => 'Database design, custom queries, RESTful APIs and responsive Vue.js dashboards.'];
        }

        return $items;
    }

    public static function projectCards($projects): array
    {
        return $projects->map(fn (Project $p) => [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'industry' => $p->industry,
            'tagline' => $p->tagline,
            'clientName' => $p->publicClientName(),
            'image' => $p->images->first() ? ['url' => $p->images->first()->url, 'alt' => $p->images->first()->alt ?: $p->title] : null,
        ])->values()->all();
    }
}
