<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        Project::create([
            'title' => 'Portfolio Website',
            'description' => 'A personal portfolio website created using HTML, CSS, and JavaScript.',
            'technology_tags' => 'HTML, CSS, JavaScript',
            'image' => 'portfolio1.jpg',
            'github_link' => 'https://github.com/user/portfolio',
            'live_demo_link' => 'https://portfolio.com',
            'user_id' => 1,
        ]);

        Project::create([
            'title' => 'E-Commerce Website',
            'description' => 'An e-commerce website built using Laravel and Vue.js.',
            'technology_tags' => 'Laravel, Vue.js',
            'image' => 'ecommerce1.jpg',
            'github_link' => 'https://github.com/user/ecommerce',
            'live_demo_link' => 'https://ecommerce.com',
            'user_id' => 2,
        ]);

        Project::create([
            'title' => 'Blog Application',
            'description' => 'A blogging platform built using Laravel and MySQL.',
            'technology_tags' => 'Laravel, MySQL',
            'image' => 'blog1.jpg',
            'github_link' => 'https://github.com/user/blog',
            'live_demo_link' => 'https://blog.com',
            'user_id' => 3,
        ]);
    }
}
