<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Fetch users
        $john = User::where('email', 'john@gmail.com')->first();
        $jane = User::where('email', 'jane@gmail.com')->first();
        $alice = User::where('email', 'alice@gmail.com')->first();

        // Blog posts
        $blogs = [
            [
                'user_id' => $john->id,
                'title' => 'My First Portfolio Case Study',
                'category' => 'Portfolio',
                'content' => "This is a detailed case study for my first portfolio project.\nIt includes background, process, and results.\nTechniques and tools used are explained.\nClient feedback and future improvement notes included.\nHighlights design and development skills."
            ],
            [
                'user_id' => $john->id,
                'title' => 'UX Research Findings',
                'category' => 'UX',
                'content' => "An extensive report on UX research for the latest web app.\nDetails include methodology, insights, and user personas.\nPain points are analyzed.\nRecommendations provided for future iterations.\nEmphasizes user-centric design approach."
            ],
            [
                'user_id' => $jane->id,
                'title' => 'Branding Project Insights',
                'category' => 'Design',
                'content' => "Explains the process behind my recent branding project.\nCovers client brief, mood boards, iterations, colors, and typography.\nHighlights design thinking process.\nShows final deliverables.\nDiscusses collaboration and feedback loops."
            ],
            [
                'user_id' => $jane->id,
                'title' => 'Illustration Techniques',
                'category' => 'Art',
                'content' => "Discusses illustration techniques used in projects.\nIncludes sketching, vector art, digital painting, and rendering workflows.\nShares shortcuts and tips.\nLessons learned and common pitfalls noted.\nHelps improve speed and workflow efficiency."
            ],
            [
                'user_id' => $alice->id,
                'title' => 'Frontend Optimization Tips',
                'category' => 'Development',
                'content' => "A blog describing frontend performance optimization techniques.\nIncludes code splitting, lazy loading, image optimization.\nCSS best practices explained.\nReal-world examples and metrics included.\nHelps improve page load speed and UX."
            ],
            [
                'user_id' => $alice->id,
                'title' => 'React Component Patterns',
                'category' => 'Development',
                'content' => "Explains building reusable React components.\nFolder structure, props, state management, performance considerations.\nBest practices and anti-patterns discussed.\nTips for maintainability and scalability.\nIdeal for intermediate React developers."
            ],
        ];

        // Insert blogs
        
    }
}
