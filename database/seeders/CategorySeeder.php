<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'Technology' => 'technology',
            'Learning' => 'learning',
            'Campus Life' => 'campus-life',
            'Design' => 'design',
            'Career' => 'career',
        ] as $name => $slug) {
            Category::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
