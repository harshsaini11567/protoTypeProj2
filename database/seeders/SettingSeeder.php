<?php

namespace Database\Seeders;

use App\Domains\Core\Setting\Models\Setting;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->delete();
        $settings = [
            [
                'key'           => 'site_logo',
                'value'         => null,
                'type'          => 'image',
                'details'       => null,
                'display_name'  => 'Site Logo',
                'group'         => 'web',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'favicon',
                'value'         => null,
                'type'          => 'image',
                'details'       => null,
                'display_name'  =>'Favicon Icon',
                'group'         => 'web',
                'status'        => 1,
                'position'      => 3,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'site_about',
                'value'         => null,
                'type'          => 'pdf',
                'details'       => null,
                'display_name'  => 'About',
                'group'         => 'content',
                'status'        => 1,
                'position'      => 1,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'site_privacy_policy',
                'value'         => null,
                'type'          => 'pdf',
                'details'       => null,
                'display_name'  => 'Privacy Policy',
                'group'         => 'content',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'site_term_and_condition',
                'value'         => null,
                'type'          => 'pdf',
                'details'       => null,
                'display_name'  => 'Terms & Conditions',
                'group'         => 'content',
                'status'        => 1,
                'position'      => 6,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
             // 💬 Support settings
            [
                'key'           => 'support_email',
                'value'         => null,
                'type'          => 'text',
                'details'       => null,
                'display_name'  => 'Support Email',
                'group'         => 'support',
                'status'        => 1,
                'position'      => 1,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'support_contact',
                'value'         => null,
                'type'          => 'text',
                'details'       => null,
                'display_name'  => 'Support Contact',
                'group'         => 'support',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],

            [
                'key'           => 'member_event_attend_gap',
                'value'         =>  120,
                'type'          => 'number',
                'details'       => null,
                'display_name'  => 'Minimum Time Gap Between Events ( In Minutes)',
                'group'         => 'web',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],

            [
                'key'           => 'early_access_title',
                'value'         =>  'This is just the beginning.',
                'type'          => 'text',
                'details'       => null,
                'display_name'  => 'Early Access Section Title',
                'group'         => 'early_access',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'early_access_body',
                'value'         => "You’ve joined The Velvet Room before its doors fully open.\nExperiences are being prepared behind the scenes — carefully, intentionally.\n\nWhen the first events go live, you’ll hear from us first.",
                'type'          => 'text',
                'details'       => null,
                'display_name'  => 'Early Access Section Body',
                'group'         => 'early_access',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ],
            [
                'key'           => 'early_access_footer',
                'value'         => 'No action required. We’ll notify you.',
                'type'          => 'text',
                'details'       => null,
                'display_name'  => 'Early Access Section Footer',
                'group'         => 'early_access',
                'status'        => 1,
                'position'      => 2,
                'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                'created_by'    => 1,
            ]


        ];
        Setting::insert($settings);
    }
}