<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $c = config('portfolio.contact');

        $defaults = [
            'site_title' => 'AI Brain Technologies',
            'email' => $c['email'],
            'phone' => $c['phone'],
            'whatsapp' => $c['whatsapp'],
            'github' => $c['github'],
            'linkedin' => $c['linkedin'],
            'show_client_name' => '1',
            'show_current_job' => '0',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
