<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Web Development',
            'Mobile Development',
            'Frontend Development',
            'Software Development',
            'Data Analysis',
            'Programming',
        ];

        $categoryModels = [];
        foreach ($categories as $name) {
            $categoryModels[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $techNames = ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Kotlin', 'Jetpack Compose', 'Java', 'Python', 'HTML5', 'CSS3', 'JavaScript', 'Git'];
        $techModels = [];
        foreach ($techNames as $name) {
            $techModels[$name] = Technology::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $items = [
            ['TP Laboratory Web Platform', 'Web Development', ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS']],
            ['TP Laboratory Android CMS', 'Mobile Development', ['Kotlin', 'Jetpack Compose']],
            ['Personal Portfolio & CMS', 'Web Development', ['Laravel', 'Tailwind CSS', 'MySQL']],
            ['Hospital Patient Billing OOP', 'Software Development', ['Java']],
            ['2D Adventure Game AroundUs', 'Software Development', ['Java', 'Git']],
            ['Swing GUI Calculator', 'Software Development', ['Java']],
            ['MU Merchandise & News Web', 'Web Development', ['PHP', 'MySQL', 'HTML5', 'CSS3']],
            ['Student Attendance Tracker', 'Web Development', ['Laravel', 'MySQL']],
            ['Campus Event Calendar UI', 'Frontend Development', ['HTML5', 'CSS3', 'JavaScript']],
            ['Notes & Task Mobile App', 'Mobile Development', ['Kotlin', 'Jetpack Compose']],
            ['Sorting Algorithm Visualizer', 'Programming', ['Python']],
            ['Binary Search Tree Lab', 'Programming', ['Java']],
            ['Huffman Coding Compression', 'Programming', ['Python']],
            ['0/1 Knapsack Solver', 'Programming', ['Python']],
            ['Sales Data Exploratory Notebook', 'Data Analysis', ['Python']],
            ['Weather Trend Analysis', 'Data Analysis', ['Python']],
            ['E-Commerce Landing Page', 'Frontend Development', ['HTML5', 'CSS3', 'Tailwind CSS']],
            ['Library Book Catalog API', 'Web Development', ['Laravel', 'PHP', 'MySQL']],
            ['Habit Tracker Dashboard', 'Frontend Development', ['HTML5', 'CSS3', 'JavaScript']],
            ['Budget Planner CLI', 'Programming', ['Python']],
        ];

        foreach ($items as $index => [$title, $catName, $techs]) {
            $project = Project::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'category_id' => $categoryModels[$catName]->id,
                    'title' => $title,
                    'summary' => "Proyek {$title} yang dikembangkan untuk mengasah kemampuan di bidang {$catName}.",
                    'description' => "Deskripsi lengkap proyek {$title}. Dikembangkan sebagai bagian dari portofolio dan latihan teknis pada bidang {$catName}.",
                    'status' => 'published',
                    'is_featured' => $index < 3,
                ]
            );

            $ids = collect($techs)->map(fn ($t) => $techModels[$t]->id)->all();
            $project->technologies()->syncWithoutDetaching($ids);
        }
    }
}