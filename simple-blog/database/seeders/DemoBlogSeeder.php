<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoBlogSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => bcrypt('password'), // change later
                'is_admin' => true,
            ]
        );

        // Categories with external image URLs (no manual upload)
        $categoriesData = [
            [
                'name'        => 'Laravel',
                'description' => 'Articles about Laravel framework, tips, and best practices.',
                'image'       => 'https://images.pexels.com/photos/2706379/pexels-photo-2706379.jpeg?auto=compress&cs=tinysrgb&w=800',
            ],
            [
                'name'        => 'PHP',
                'description' => 'General PHP programming tutorials and deep dives.',
                'image'       => 'https://images.pexels.com/photos/270404/pexels-photo-270404.jpeg?auto=compress&cs=tinysrgb&w=800',
            ],
            [
                'name'        => 'Web Development',
                'description' => 'Frontend, backend, and full-stack web development topics.',
                'image'       => 'https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=800',
            ],
            [
                'name'        => 'DevOps',
                'description' => 'Deployment, automation, CI/CD pipelines, and monitoring.',
                'image'       => 'https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=800',
            ],
        ];

        $categories = [];

        foreach ($categoriesData as $data) {
            $slug = Str::slug($data['name']);
            $originalSlug = $slug;
            $counter = 1;

            while (Category::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $categories[] = Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name'        => $data['name'],
                    'description' => $data['description'],
                    'image'       => $data['image'],
                ]
            );
        }

        // 3 posts per category
        foreach ($categories as $category) {
            for ($i = 1; $i <= 3; $i++) {
                $title = $category->name . " Insights #" . $i;

                $slug = Str::slug($title);
                $originalSlug = $slug;
                $counter = 1;

                while (Post::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter++;
                }

                Post::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'title'       => $title,
                        'category_id' => $category->id,
                        'user_id'     => $admin->id,
                        'content'     => $this->demoContent($category->name, $i),
                        'status'      => 'published',
                        'published_at'=> now()->subDays(rand(0, 10)),
                    ]
                );
            }
        }
    }

    protected function demoContent(string $categoryName, int $index): string
    {
        return
            "This is a demo article #{$index} in the {$categoryName} category.\n\n" .
            "Replace this with real content later. Right now it exists so you can test:\n" .
            "- Landing page featured post\n" .
            "- Category-wise listing\n" .
            "- Blog detail page\n\n" .
            "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus euismod nisl at odio " .
            "tristique, at dapibus risus porttitor.";
    }
}
