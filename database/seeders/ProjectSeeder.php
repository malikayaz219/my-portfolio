<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'study-abroad-crm', 'title' => 'Study Abroad CRM', 'industry' => 'Education',
                'tagline' => 'A complete CRM for study-abroad consultants, from first enquiry to visa.',
                'challenge' => 'Student leads, documents and university applications were scattered across spreadsheets and WhatsApp chats.',
                'solution' => 'A CRM where every student file is tracked from the first enquiry all the way to the visa decision.',
                'features' => ['Lead capture and follow-ups', 'Student profiles and document upload', 'University and course application status', 'Counselor assignment', 'Visa stage tracking', 'Dashboard and reports'],
                'modules' => ['Leads', 'Students', 'Applications', 'Universities', 'Visa', 'Reports'],
                'stack' => ['Laravel', 'Vue', 'MySQL'], 'client_name' => null, 'is_featured' => true,
                'images' => [['study-dashboard', 'Study abroad CRM dashboard with sample data'], ['study-applications', 'University applications list with sample data']],
            ],
            [
                'slug' => 'orphan-sponsorship-relief-portal', 'title' => 'Orphan Sponsorship & Relief Portal', 'industry' => 'Non-profit',
                'tagline' => 'Orphan sponsorship management for a relief organisation, from registration to monthly support.',
                'challenge' => 'Keeping records of hundreds of orphans, their guardians, schooling and health, and matching them manually with sponsors, was slow and error-prone.',
                'solution' => 'A portal where every orphan is verified and registered, then linked to donors through sponsorships.',
                'features' => ['Dashboard: coverage %, active donors, awaiting support, registration trend, gender distribution', 'Orphans management: unique codes, search, Excel import/export, verified status', '6-step registration wizard: orphan details, guardian & family, education & health, housing, profile & messages, documents', 'User management with roles', 'Light and dark mode'],
                'modules' => ['Orphans', 'Donors', 'Sponsorships', 'Facilitations'],
                'stack' => ['Laravel', 'Vue', 'MySQL'], 'client_name' => 'Global Ehsan Relief', 'is_featured' => true,
                'images' => [['relief-dashboard', 'Relief portal dashboard with sample data'], ['relief-orphans', 'Orphans list with sample records'], ['relief-register', 'Registration wizard with sample data']],
            ],
            [
                'slug' => 'pharma-management-application', 'title' => 'Pharma Management Application', 'industry' => 'Healthcare',
                'tagline' => "A business application built for a pharma company's daily operations.",
                'challenge' => 'Products, stock and orders were managed in separate places, which made expiry and reordering hard to track.',
                'solution' => 'One central pharma application that connects the product catalogue, batches, inventory and distributor orders.',
                'features' => ['Product catalogue', 'Batch and expiry tracking', 'Inventory', 'Orders and distributors', 'Sales reports'],
                'modules' => ['Products', 'Batches', 'Inventory', 'Orders', 'Distributors', 'Reports'],
                'stack' => ['Laravel', 'Vue', 'MySQL'], 'client_name' => null, 'is_featured' => true,
                'images' => [['pharma-dashboard', 'Pharma application dashboard with sample data'], ['pharma-batches', 'Batch and expiry tracking with sample data']],
            ],
            [
                'slug' => 'accounting-application', 'title' => 'Accounting Application', 'industry' => 'Finance',
                'tagline' => 'A full accounting system with complete books of accounts.',
                'challenge' => 'Preparing accounts and financial reports by hand took time and invited errors.',
                'solution' => 'A double-entry accounting application that produces ledgers and financial statements automatically.',
                'features' => ['Chart of accounts', 'Journal vouchers', 'Ledgers', 'Invoices and payments', 'Trial balance', 'Profit & loss', 'Balance sheet'],
                'modules' => ['Chart of accounts', 'Vouchers', 'Ledgers', 'Invoices', 'Reports'],
                'stack' => ['Laravel', 'Vue', 'MySQL'], 'client_name' => null, 'is_featured' => true,
                'images' => [['accounting-dashboard', 'Accounting dashboard with sample data'], ['accounting-journal', 'Journal vouchers with sample data'], ['accounting-trial-balance', 'Trial balance with sample data']],
            ],
        ];

        foreach ($projects as $i => $data) {
            $images = $data['images'];
            unset($data['images']);

            $project = Project::firstOrCreate(['slug' => $data['slug']], $data + ['sort_order' => $i + 1]);

            // Only attach screenshots on first creation so admin edits are never overwritten.
            if ($project->wasRecentlyCreated) {
                foreach ($images as $n => [$file, $alt]) {
                    // Copy to the public disk so the admin panel can manage the file like any upload.
                    Storage::disk('public')->put("projects/{$file}.webp", file_get_contents(__DIR__."/images/{$file}.webp"));
                    $project->images()->create(['path' => "projects/{$file}.webp", 'alt' => $alt, 'sort_order' => $n]);
                }
            }
        }
    }
}
