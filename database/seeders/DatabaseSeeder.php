<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private function getCategories(): array
    {
        $path = database_path('seeders/data/categories.json');
        if (!file_exists($path)) {
            return [];
        }
        $jsonContent = File::get($path);
        $data = json_decode($jsonContent, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command->error('Invalid JSON format: ' . json_last_error_msg());
            return [];
        }
        return $data['categories'] ?? [];
    }

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create an admin user first
        $admin = User::factory()
            ->state([
                'name' => config('credentials.admin.name'),
                'email' => config('credentials.admin.email'),
                'password' => config('credentials.admin.password'),
                'bio' => config('credentials.admin.bio'),
                'website' => config('credentials.admin.website'),
                'image' => config('credentials.admin.image'),
                'role' => 'admin',
            ])
            ->create();

        // 2. Create tags
        $tags = Tag::factory(10)->create();

        // 3. Create categories and posts for each category
        collect($this->getCategories())->each(function($categoryData) use ($admin, $tags) {
            $category = Category::factory()->state([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
            ])->create();

            // Create 10 posts for this category
            Post::factory()
                ->count(10)
                ->state(['user_id' => $admin->id, 'category_id' => $category->id])
                ->create()
                ->each(fn($post) => $post->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id')
                ));
        });

        // 4. Create additional regular users
        User::factory()->state(['role' => 'user'])->count(10)->create();
    }
}
