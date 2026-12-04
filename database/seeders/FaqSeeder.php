<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['How long does a project take?', 'A company website usually takes 2 to 4 weeks. A custom web application or CRM takes 6 to 12 weeks depending on scope. After we discuss your requirements, you get a clear timeline in writing.'],
            ['How much does it cost?', 'Every project is quoted by scope. Tell us what you need on the contact page and we will send a fixed quote after a short discovery call, with no hidden charges.'],
            ['Do you provide support after launch?', 'Yes. Every project includes a free support window after launch for bug fixes, and we offer monthly support plans for updates, backups and new features.'],
            ['Who handles hosting and the domain?', 'We can set up and manage hosting, SSL and your domain for you, or deploy to the hosting you already own. Domain and hosting accounts always stay in your name.'],
            ['Who owns the source code?', 'You do. Once the project is paid for, you own the source code and the data, and we hand over everything needed to run and maintain it.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'sort_order' => $i + 1]);
        }
    }
}
