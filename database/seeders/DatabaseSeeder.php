<?php
namespace Database\Seeders;

use App\Models\Podcast;
use App\Models\Post;
use App\Models\User;
use App\Models\Video;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@qahwa.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@qahwa.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create 5 users
         $user = User::factory()->create([
            'email' => 'user@user.com'
         ]);
         
        $users = User::factory()->count(100)->create([
            'password' => Hash::make('password'),
        ]);

        // Seed categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'Education', 'slug' => 'education'],
            ['name' => 'Music', 'slug' => 'music'],
            ['name' => 'Gaming', 'slug' => 'gaming'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'News', 'slug' => 'news'],
            ['name' => 'Comedy', 'slug' => 'comedy'],
            ['name' => 'Travel', 'slug' => 'travel'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );
        }

        // Get all category IDs for assignment
        $allCategoryIds = Category::pluck('id')->toArray();

        foreach ($users as $index => $user) {
            // Every user gets at least one post
            if ($index % 2 === 0) {
                // Add a video post
                $post = Post::create([
                    'user_id' => $user->id,
                    'type' => 'video',
                    'title' => 'Cool Video ' . $index,
                    'description' => 'Sample video by ' . $user->first_name,
                    'duration' => 120,
                ]);

                Video::create([
                    'post_id' => $post->id,
                    'url' => 'seeder/videos/video_2025-05-13_20-46-13.mp4',
                    'thumbnail_url' => 'seeder/thumbnails/Screenshot 2025-05-13 204741.png',
                ]);

                // Assign random categories (e.g., 1 to 3 categories per post)
                $randomCategoryIds = collect($allCategoryIds)->random(rand(1, 3))->toArray();
                $post->categories()->sync($randomCategoryIds);
            }

            if ($index % 2 === 1 || $index === 4) {
                // Add a podcast post
                $post = Post::create([
                    'user_id' => $user->id,
                    'type' => 'podcast',
                    'title' => 'Podcast Episode ' . $index,
                    'description' => 'Podcast episode by ' . $user->first_name,
                    'duration' => 150,
                ]);

                Podcast::create([
                    'post_id' => $post->id,
                    'detailed_description' => 'A thoughtful podcast segment.',
                    'audio_url' => 'seeder/podcast/three-random-tunes-girl-200030.mp3',
                    'image_url' => 'seeder/thumbnails/download.jpeg',
                ]);

                // Assign random categories (1 to 3)
                $randomCategoryIds = collect($allCategoryIds)->random(rand(1, 3))->toArray();
                $post->categories()->sync($randomCategoryIds);
            }
        }
    }
}