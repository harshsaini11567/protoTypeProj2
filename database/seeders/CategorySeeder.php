<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Domains\Core\Category\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'New Requirements' => [
                'Initial details review',
                'Provided documentation review',
                'Existing codebase setup & review',
                'Reviewing reference platforms',
                'Creating & sharing queries',
                'Client meetings',
            ],

            'Assigned Projects' => [
                'Planning',
                'Core development',
                'Bug fixing',
                'Server setup & deployment',
                'Production issues handling',
                'Developer support',
            ],

            'Office Activities' => [
                'Office meetings',
                'Birthday celebrations',
                'Festival celebrations',
                'HICL',
            ],

            'Work Disruptions' => [
                'Power cuts',
            ],
        ];

        foreach ($data as $parent => $children) {

            $parentCat = Category::create([
                'uuid' => Str::uuid(),
                'name' => $parent,
                'parent_id' => null,
            ]);

            foreach ($children as $child) {
                Category::create([
                    'uuid' => Str::uuid(),
                    'name' => $child,
                    'parent_id' => $parentCat->id,
                ]);
            }
        }
    }
}