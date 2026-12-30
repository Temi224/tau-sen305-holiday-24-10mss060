<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $author = User::factory()->create();
        $categories = Category::query()->get();

        foreach (range(1, 5) as $index) {
            $post = Post::factory()
                ->published()
                ->for($author)
                ->for($categories[($index - 1) % $categories->count()])
                ->create();

            Comment::factory()->count(2)->for($post)->create();
        }
    }
}
