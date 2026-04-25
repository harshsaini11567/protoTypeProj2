<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;

class SubscriptionPlansTableSeeder extends Seeder
{
    public function run(): void
    {

        $plans = [
            [
                'name' => 'Partner',
                'price' => 99.00,
                'currency' => 'EUR',
                'interval' => 'month',
                'interval_count' => 1,
                'event_per_month' => 1,
                'plan_type' => 'basic',
                'features' => [
                    'events_per_month' => '1',
                    'placement' => 'Standard listing in Host Directory',
                    'access' => 'Events visible to general members',
                    'support' => 'Standard support',
                ],
            ],
            [
                'name' => 'Premium Partner',
                'price' => 199.00,
                'currency' => 'EUR',
                'interval' => 'month',
                'interval_count' => 1,
                'event_per_month' => null,
                'plan_type' => 'premium',
                'features' => [
                    'events_offers' => 'Unlimited events & offers',
                    'placement' => 'Priority placement in search results',
                    'access' => 'Access to VIP members',
                    'invitations' => 'Search, select & invite members directly',
                    'analytics' => 'Advanced insights & analytics',
                    'support' => 'Premium support',
                ],
            ],
        ];

        DB::beginTransaction();

        try {
            foreach ($plans as $p) {
                // Local DB create/update
                $plan = SubscriptionPlan::updateOrCreate(
                    ['name' => $p['name']],
                    [
                        'price'    => $p['price'],
                        'currency' => $p['currency'],
                        'features' => $p['features'],
                    ]
                );

                $plan->save();
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
