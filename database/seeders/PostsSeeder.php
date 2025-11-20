<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            [
                'id' => 1,
                'user_id' => 101,
                'user_name' => 'Ali Hassan',
                'title' => 'Introduction to Laravel',
                'description' => 'Learn the basics of Laravel framework and how to create a simple web app.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'user_id' => 102,
                'user_name' => 'Sara Ahmed',
                'title' => 'Best Practices for Building REST APIs',
                'description' => 'REST API development requires clean routing, proper request validation, resource controllers, and consistent JSON responses.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'user_id' => 103,
                'user_name' => 'Mohamed Salah',
                'title' => 'Understanding Eloquent ORM',
                'description' => 'Eloquent makes database interactions simple and elegant using models and relationships.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'user_id' => 104,
                'user_name' => 'Mona Farouk',
                'title' => 'Laravel Blade Templates',
                'description' => 'Blade is Laravel’s powerful templating engine. Learn how to create dynamic views with it.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
