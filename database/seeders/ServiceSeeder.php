<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Custom Web Application Development', 'custom-web-application-development', 'code', 'Tailor-made web apps for your business, from login to reports.',
                'We turn how your business actually works into a clean, fast web application, with roles, dashboards and reports your team can use from day one.',
                ['User accounts, roles and permissions', 'Dashboards and exportable reports', 'Clean code your next developer can read'], ['Laravel', 'Vue / React', 'MySQL']],
            ['CRM, ERP & Business Portals', 'crm-erp-business-portals', 'layout-dashboard', 'Leads, clients, inventory, HR and accounts in one place.',
                'Replace spreadsheets and scattered chats with one system that tracks leads, clients, stock, staff and accounts end to end.',
                ['Lead, client and task tracking', 'Inventory, HR and accounts modules', 'Role-based access for every team'], ['Laravel', 'Inertia', 'Filament']],
            ['Company Websites & Landing Pages', 'company-websites-landing-pages', 'globe', 'Fast, SEO-friendly websites you can update yourself.',
                'A professional website that loads quickly, ranks well and comes with an admin panel so you can edit content without calling a developer.',
                ['Responsive, SEO-ready pages', 'Easy admin panel for content', 'Contact forms with email alerts'], ['Laravel', 'Blade / Next.js', 'Tailwind']],
            ['SaaS Product Development', 'saas-product-development', 'layers', 'Multi-tenant apps with subscriptions and billing.',
                'From MVP to paying customers: we build multi-tenant products with plans, subscriptions and billing built in.',
                ['Multi-tenant architecture', 'Subscriptions and invoices', 'Usage limits and admin tools'], ['Laravel', 'Cashier', 'Vue / React']],
            ['REST API & Mobile App Backends', 'rest-api-mobile-app-backends', 'plug', 'Secure APIs for mobile apps and third-party systems.',
                'Well-documented, secure APIs that power your mobile apps and connect your systems with partners and payment providers.',
                ['Token-based authentication', 'Versioned, documented endpoints', 'Third-party integrations'], ['Laravel Sanctum / Passport']],
            ['E-commerce Solutions', 'e-commerce-solutions', 'shopping-cart', 'Online store, payment gateway, orders and stock.',
                'A store that fits your catalogue and workflow, with payments, order handling and stock control in one place.',
                ['Catalogue, cart and checkout', 'Payment gateway integration', 'Order and stock management'], ['Laravel', 'Vue', 'Stripe / local gateways']],
            ['Legacy Upgrade & Maintenance', 'legacy-upgrade-maintenance', 'wrench', 'Move old PHP / Laravel projects to the latest version, fix bugs, speed up.',
                'We upgrade ageing PHP and Laravel code to current versions, fix long-standing bugs and make slow pages fast again.',
                ['Safe version upgrades', 'Bug fixing and refactoring', 'Performance and query tuning'], ['Laravel', 'PHP 8.3']],
            ['Hosting, Deployment & Support', 'hosting-deployment-support', 'server', 'Server setup, SSL, backups and monthly support plans.',
                'We deploy your application, secure it with SSL, set up backups and stay available for monthly support.',
                ['Dockerized server setup and deployment', 'SSL, backups and monitoring', 'Monthly support plans'], ['Docker', 'VPS / shared hosting', 'Git']],
        ];

        foreach ($services as $i => [$title, $slug, $icon, $summary, $description, $bullets, $stack]) {
            Service::firstOrCreate(['slug' => $slug], compact('title', 'icon', 'summary', 'description', 'bullets', 'stack') + ['sort_order' => $i + 1]);
        }
    }
}
