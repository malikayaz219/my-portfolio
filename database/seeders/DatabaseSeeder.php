<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Experience;
use App\Models\Project;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::updateOrCreate(
            ['email' => 'muhammadayaz0764@gmail.com'],
            [
                'name' => 'M. Ayaz',
                'password' => bcrypt('password123'), // Secure default, change later
                'email_verified_at' => now(),
            ]
        );

        // 2. Seed Services
        $services = [
            [
                'title' => 'Web Application Development',
                'description' => 'Building modern, high-performance web applications using Laravel, Inertia.js, and Vue 3. Focused on clean architecture, security, and scalability.',
                'icon' => 'bi-code-slash',
                'display_order' => 1,
            ],
            [
                'title' => 'API Design & Integration',
                'description' => 'Designing secure, standards-compliant RESTful APIs. Seamlessly integrating payment gateways (Stripe, PayPal), third-party services, and external APIs.',
                'icon' => 'bi-hdd-network',
                'display_order' => 2,
            ],
            [
                'title' => 'SPA Frontend Engineering',
                'description' => 'Crafting fully responsive, interactive single-page application user interfaces using Vue.js, Vuex/Pinia, and Bootstrap 5 with premium styling.',
                'icon' => 'bi-window-sidebar',
                'display_order' => 3,
            ],
            [
                'title' => 'Database & Backend Scaling',
                'description' => 'Optimizing SQL database structures, setting up caching (Redis), writing custom queries, and resolving performance bottlenecks in Laravel codebases.',
                'icon' => 'bi-database-fill-gear',
                'display_order' => 4,
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(['title' => $srv['title']], $srv);
        }

        // 3. Seed Experiences & Education
        $experiences = [
            [
                'type' => 'work',
                'role_title' => 'Junior Laravel Developer',
                'organization' => 'Sunrise Tech Solutions',
                'location' => 'Pakistan',
                'description' => "Working as a Junior Laravel Developer (currently for 4 months). Responsible for building secure APIs, database schema design, optimization, and developing responsive frontend components in Vue.js and Bootstrap.",
                'start_date' => '2026-03-01',
                'is_current' => true,
            ],
            [
                'type' => 'work',
                'role_title' => 'Full Stack Developer Intern',
                'organization' => '7 Kings Code',
                'location' => 'Pakistan',
                'description' => "Completed a 6-month developer internship. Gained extensive hands-on experience building dynamic web systems and interactive single-page user interfaces using PHP, Laravel, Drupal, Vue.js, CSS, and HTML.",
                'start_date' => '2024-07-01',
                'end_date' => '2024-12-31',
                'is_current' => false,
            ],
            [
                'type' => 'education',
                'role_title' => 'Bachelor of Science in Computer Science (BS CS)',
                'organization' => 'Khwaja Fareed University of Engineering and Information Technology (KFUEIT)',
                'location' => 'Rahim Yar Khan, Pakistan',
                'description' => 'Completed a 4-year degree focusing on Software Engineering, Database Systems, Object-Oriented Programming (OOP), Data Structures & Algorithms, and modern Web Technologies.',
                'start_date' => '2020-09-01',
                'end_date' => '2024-06-30',
                'is_current' => false,
            ]
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate([
                'role_title' => $exp['role_title'],
                'organization' => $exp['organization']
            ], $exp);
        }

        // 4. Seed Projects
        $projects = [
            [
                'title' => 'GERP - Global Ehsan Relief Portal',
                'slug' => 'gerp-global-ehsan-relief-portal',
                'description' => 'A humanitarian relief web portal providing social support services and resources to poor and underprivileged individuals.',
                'content' => "## Project Overview\n\nGERP (Global Ehsan Relief Portal) is a web application designed to facilitate social welfare, donor support, and services to poor and underprivileged individuals.\n\n### Key Features\n\n- **Social Services Portal:** Streamlines applications and assistance requests for individuals seeking aid.\n- **Donation Management:** Facilitates secure donation processing and tracks fund distribution for relief campaigns.\n- **Resource Allocation:** Maps out food aid, clean water projects, and medical camps to targeted regions.\n\n### Technical Architecture\n\nPowered by a Laravel Service Layer for transaction processing and automated notification dispatch. The frontend integrates responsive, custom-styled Bootstrap components to maximize visual clarity.",
                'image_path' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=800&q=80',
                'github_link' => 'https://github.com/malikayaz219',
                'demo_link' => 'http://gerp.e-books.pk',
                'tags' => ['Laravel', 'Vue 3', 'Bootstrap 5', 'Charity Portal', 'Social Services'],
                'is_featured' => true,
            ],
            [
                'title' => 'Adiuvo CRM - Study Abroad Consultant Platform',
                'slug' => 'adiuvo-crm-study-abroad-platform',
                'description' => 'A customer relationship management platform assisting students with study-abroad programs and university admissions globally.',
                'content' => "## Project Overview\n\nAdiuvo CRM is a specialized Student Consultant CRM application designed to manage and facilitate the study-abroad application process for students seeking education out of the country.\n\n### Key Features\n\n- **Student Profiles & CRM:** Track student applications, academic histories, IELTS/TOEFL scores, and preferred countries.\n- **University Admission Workflow:** Pipeline dashboard tracking application stages from intake, document verification, submission, to visa processing.\n- **Document Vault:** Secure document upload and processing interface for academic transcripts, SOPs, and recommendation letters.\n\n### Technical Architecture\n\nEmploys a custom `AdmissionService` pipeline in Laravel to handle sequential application stages atomically. Designed with clean, glassmorphic Vue 3 frontend dashboards.",
                'image_path' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80',
                'github_link' => 'https://github.com/malikayaz219',
                'demo_link' => 'http://adiuvo.e-books.pk',
                'tags' => ['Laravel', 'Vue 3', 'Bootstrap 5', 'CRM', 'Study Abroad'],
                'is_featured' => true,
            ],
            [
                'title' => 'Husnain Traders - B2B Inventory & Invoice Portal',
                'slug' => 'husnain-traders-b2b-inventory-invoice-portal',
                'description' => 'A custom wholesale trading web portal designed to monitor bulk orders, invoices, and supplier shipments.',
                'content' => "## Project Overview\n\nA custom B2B inventory management platform built for Husnain Traders to handle high-volume bulk items trading, purchase ordering, and sales log tracking.\n\n### Key Features\n\n- **Bulk Orders System:** Track supplier purchase requests and calculate weight-based pricing models.\n- **Invoice Builder:** Dynamic HTML to PDF generator to instantly compose and dispatch trading invoices.\n- **Shipment Tracker:** Status trackers for dispatch dates, delivery estimates, and transport channels.\n\n### Technical Architecture\n\nBuilt a clean repository data-access layer to filter complex purchase order reports. Utilized Bootstrap grids for a mobile-friendly warehouse stock manager layout.",
                'image_path' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80',
                'github_link' => 'https://github.com/malikayaz219',
                'demo_link' => 'http://husnaintrd.e-books.pk',
                'tags' => ['Laravel', 'Vue 3', 'Inertia.js', 'Bootstrap 5', 'Invoicing'],
                'is_featured' => true,
            ],
            [
                'title' => 'MCS - Malaysian Care System',
                'slug' => 'mcs-malaysian-care-system',
                'description' => 'A Point of Sale (POS) application handling distribution systems for distributor management and direct sales.',
                'content' => "## Project Overview\n\nMCS (Malaysian Care System) is a Point of Sale (POS) and distribution system designed to manage inventory flows, distributor assignments, and direct selling processes.\n\n### Key Features\n\n- **Distribution Management:** Organizes distributor network stocks and tracks allocation workflows.\n- **Point of Sale (POS) Terminal:** Speed-optimized checkout interface for direct sales and wholesale billing.\n- **Inventory Synchronization:** Real-time stock assignment and distributor dispatch tracking.\n\n### Technical Architecture\n\nPowered by a modular backend service structure to process sales and distributor transactions atomically. Vue components provide a responsive, real-time checkout interface.",
                'image_path' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=800&q=80',
                'github_link' => 'https://github.com/malikayaz219',
                'demo_link' => 'http://mcs.e-books.pk',
                'tags' => ['Laravel', 'Vue 3', 'Bootstrap 5', 'POS', 'Distribution'],
                'is_featured' => true,
            ],
            [
                'title' => 'AVS - Point of Sale Application',
                'slug' => 'avs-point-of-sale-application',
                'description' => 'A high-performance Point of Sale (POS) client application designed to streamline billing, stock audits, and direct transactions.',
                'content' => "## Project Overview\n\nAVS is a dedicated client Point of Sale (POS) system engineered to manage transactions, inventory auditing, and sales reports at checkout registers.\n\n### Key Features\n\n- **Checkout System:** Dynamic barcode scanner integration for quick product additions and itemized billing.\n- **Stock Audits:** Real-time synchronization of remaining inventory when a sale is finalized.\n- **Receipt Composer:** Instant PDF or thermal printer invoice generator with custom tax configurations.\n\n### Technical Architecture\n\nUses database locking strategies to ensure correct stock tracking under parallel transaction requests. Features a responsive, touch-friendly Vue 3 interface optimized for POS hardware terminals.",
                'image_path' => 'https://images.unsplash.com/photo-1556742044-3c52d6e88c62?auto=format&fit=crop&w=800&q=80',
                'github_link' => 'https://github.com/malikayaz219',
                'demo_link' => 'http://avs.e-books.pk',
                'tags' => ['Laravel', 'Vue 3', 'Inertia.js', 'Bootstrap 5', 'POS'],
                'is_featured' => true,
            ]
        ];

        foreach ($projects as $proj) {
            Project::updateOrCreate(['slug' => $proj['slug']], $proj);
        }

        // 5. Seed Blog Post
        // 5. Seed Blog Posts
        $posts = [
            [
                'slug' => 'mastering-service-layer-pattern-laravel',
                'title' => 'Mastering the Service Layer Pattern in Laravel',
                'summary' => 'Learn how to separate your business logic from controllers to write modular, testable, and highly maintainable Laravel applications.',
                'content' => 'Many developer teams start placing domain logic, email triggers, image processing, and database writes directly inside Controller methods. As applications expand, this results in bloated controllers, code duplication, and rigid layouts that are extremely difficult to test.

### Enter the Service Layer

The **Service Layer** is an architectural pattern that sits between your Controllers (or Console Commands) and your Eloquent Models. It encapsulates specific business transactions.

```
Request -> Controller -> [Service Layer] -> Database/Eloquent
```

### Advantages

1. **Reusability**: Invoke the same business operations from standard HTTP Controllers, API endpoints, or Console/CLI tasks.
2. **Separation of Concerns**: Controllers only handle HTTP validation and response formatting. Service classes process the underlying business rules.
3. **Testability**: Services are highly isolatable. You can write simple PHPUnit Unit Tests for your services without having to build HTTP endpoints.

### Practical Example

Here is a simple example of injecting a custom service into a Laravel Controller:

```php
class ProjectController extends Controller {
    public function store(StoreProjectRequest $request, ProjectService $service) {
        $service->createProject($request->validated());
        return back()->with("success", "Project created successfully!");
    }
}
```

By building this portfolio website using this exact architecture, we ensure the codebase remains clean and completely modular.',
                'cover_image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
                'tags' => ['Laravel', 'Architecture', 'Service Layer'],
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'developing-high-security-investment-fintech-platforms',
                'title' => 'Developing High-Security Investment & Fintech Platforms',
                'summary' => 'Explore key architectural strategies for building secure, scalable fintech and investment sites using transaction boundaries and rate-limiting.',
                'content' => 'Building online fintech and investment portals requires strict adherence to security and data integrity. Unlike standard web apps, a minor glitch in ledger entry calculation or double-submit request execution can result in massive financial discrepancies.

### Core Security Principles

1. **Strict Decimal Precision (BCMath)**: Floating-point arithmetic in PHP and JS can cause rounding errors (e.g., `0.1 + 0.2 = 0.30000000000000004`). In fintech apps, always use the **BCMath extension** or integer representation in cents for all money-related calculations.
2. **Database Transaction Isolation**: Wrap balance updates, deposit creations, and stock purchases in strict Eloquent Database Transactions:
   ```php
   DB::transaction(function () use ($userId, $amount) {
       $wallet = Wallet::where("user_id", $userId)->lockForUpdate()->first();
       $wallet->balance += $amount;
       $wallet->save();
   });
   ```
   `lockForUpdate()` is vital to prevent race conditions during concurrent requests.
3. **Robust Rate Limiting**: Implement strict API route rate-limiting and request throttling to mitigate automated brute-force attacks on transfer endpoints.',
                'cover_image' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=800&q=80',
                'tags' => ['Fintech', 'Laravel', 'Security', 'Database'],
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'architecting-high-speed-pos-systems',
                'title' => 'Architecting High-Speed POS (Point of Sale) Systems',
                'summary' => 'Best practices for handling fast local inventories, barcode scanning flows, and offline synchronization in POS web applications.',
                'content' => 'A Point of Sale (POS) application needs to remain operational, fast, and responsive even under intense checkout traffic or network disruptions.

### Key Architectural Focuses

1. **Optimized Search Indexing**: Cashiers search inventory by barcode scans or keyword autocomplete. Adding indexes to `sku`, `barcode`, and `title` fields in your SQLite/MySQL tables makes search response times near-instantaneous.
2. **Offline-First Synchronization**: In retail, a loss of internet connection shouldn\'t halt checkouts. Modern POS apps log sales locally in IndexDB or local storage, queuing operations to sync to the central Laravel database once the connection is restored.
3. **Real-Time Terminal Communication**: Utilize WebSockets (via Laravel Reverb) to sync stock decreases instantly across multiple POS checkout terminals in the same retail outlet.',
                'cover_image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=800&q=80',
                'tags' => ['POS', 'WebSockets', 'Laravel', 'Vue 3'],
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'mastering-repository-pattern-laravel',
                'title' => 'Mastering the Repository Pattern in Laravel',
                'summary' => 'A deep dive into decoupled data-access layers using the Repository Pattern in Laravel to create highly testable, database-agnostic codebases.',
                'content' => 'The **Repository Pattern** is a design pattern that abstracts data-access logic behind simple interfaces. By decoupling queries from controllers and services, you make the application much more maintainable and testable.

### Setting Up a Repository

1. **Define the Interface**:
   ```php
   interface ProjectRepositoryInterface {
       public function allFeatured();
       public function findBySlug(string $slug);
   }
   ```
2. **Implement Concrete Class**:
   ```php
   class EloquentProjectRepository implements ProjectRepositoryInterface {
       public function allFeatured() {
           return Project::where("is_featured", true)->get();
       }
       public function findBySlug(string $slug) {
           return Project::where("slug", $slug)->firstOrFail();
       }
   }
   ```
3. **Register in ServiceProvider**:
   ```php
   $this->app->bind(ProjectRepositoryInterface::class, EloquentProjectRepository::class);
   ```

By injecting `ProjectRepositoryInterface` instead of the Eloquent `Project` model directly, you can easily swap out the repository implementation or mock it in unit tests.',
                'cover_image' => 'https://images.unsplash.com/photo-1605379399642-870262d3d051?auto=format&fit=crop&w=800&q=80',
                'tags' => ['Laravel', 'Architecture', 'Repository Pattern'],
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'slug' => 'demystifying-mvc-pattern-modern-laravel',
                'title' => 'Demystifying the MVC Pattern in Laravel',
                'summary' => 'Understand the core Model-View-Controller architecture of Laravel and how to properly distribute code responsibilities.',
                'content' => 'Model-View-Controller (MVC) is the foundational pattern of Laravel. Designing within MVC parameters ensures developers know exactly where to locate specific features.

### Components

- **Model (data)**: Represents the application data structure (e.g. Eloquent models) and database relationships.
- **View (presentation)**: Renders HTML output. In modern apps, this is often powered by Blade layouts or Inertia.js Vue components.
- **Controller (orchestrator)**: Intercepts user requests, executes validation, triggers domain services, and returns views or JSON payloads.

### Avoid Fat Controllers
Controllers should stay skinny. Do not fetch databases, write log outputs, call mailers, and calculate tax rates all inside a Controller method. Delegate these to standalone **Service classes** or **Job classes** to keep your MVC structure pristine.',
                'cover_image' => 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?auto=format&fit=crop&w=800&q=80',
                'tags' => ['Laravel', 'MVC', 'Architecture'],
                'status' => 'published',
                'published_at' => now(),
            ]
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
