<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (menggunakan updateOrCreate agar tidak duplikat jika dijalankan ulang)
        User::updateOrCreate(
            ['email' => 'admin@aryaramadhi.test'],
            [
                'name' => 'Arya Ramadhi',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Categories
        $web = Category::firstOrCreate(
            ['slug' => 'web-development'],
            ['name' => 'Web Development']
        );
        $mobile = Category::firstOrCreate(
            ['slug' => 'mobile-development'],
            ['name' => 'Mobile Development']
        );
        $desktop = Category::firstOrCreate(
            ['slug' => 'desktop-app'],
            ['name' => 'Desktop App']
        );

        // 3. Technologies
        $techNames = [
            'PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'Alpine.js',
            'Kotlin', 'Jetpack Compose', 'Java', 'HTML', 'CSS', 'Git',
        ];

        $techs = [];
        foreach ($techNames as $name) {
            $slug = Str::slug($name);
            $techs[$slug] = Technology::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        // 4. Projects (beserta relasi Many-to-Many technologies)
        $project1 = Project::updateOrCreate(
            ['slug' => 'tp-laboratory-web-platform'],
            [
                'category_id' => $web->id,
                'title' => 'TP Laboratory Research Group Web Platform',
                'summary' => 'Platform web dan RESTful API untuk manajemen konten serta informasi riset laboratorium.',
                'description' => "Website resmi TP Laboratory Research Group yang dibangun menggunakan Laravel Blade, RESTful API, dan MySQL.\n\nFitur utama mencakup manajemen artikel, publikasi riset, profil anggota, serta integrasi API untuk kebutuhan aplikasi mobile.",
                'github_url' => 'https://github.com/aryaramadhi',
                'demo_url' => null,
                'is_featured' => true,
                'status' => 'published',
            ]
        );
        $project1->technologies()->sync([
            $techs['php']->id,
            $techs['laravel']->id,
            $techs['mysql']->id,
            $techs['tailwind-css']->id,
        ]);

        $project2 = Project::updateOrCreate(
            ['slug' => 'tp-laboratory-android-cms'],
            [
                'category_id' => $mobile->id,
                'title' => 'TP Laboratory Android CMS',
                'summary' => 'Aplikasi mobile Android berbasis Kotlin dan Jetpack Compose dengan arsitektur MVVM.',
                'description' => "Aplikasi CMS mobile yang terhubung dengan RESTful API Laravel untuk mengelola konten laboratorium secara praktis dari perangkat Android.\n\nMengimplementasikan Material Design 3, Repository Pattern, Retrofit, Room Database, dan DataStore.",
                'github_url' => 'https://github.com/aryaramadhi',
                'demo_url' => null,
                'is_featured' => true,
                'status' => 'published',
            ]
        );
        $project2->technologies()->sync([
            $techs['kotlin']->id,
            $techs['jetpack-compose']->id,
            $techs['laravel']->id,
        ]);

        $project3 = Project::updateOrCreate(
            ['slug' => 'aroundus-2d-java-game'],
            [
                'category_id' => $desktop->id,
                'title' => 'Project AroundUs (2D Java Game)',
                'summary' => 'Game 2D berbasis Java dengan sistem audio, level, dan mekanika pertarungan.',
                'description' => "Proyek kolaborasi pengembangan game 2D menggunakan Java. Berfokus pada implementasi subsistem audio/sound effects menggunakan javax.sound.sampled serta dokumentasi teknis proyek.",
                'github_url' => 'https://github.com/aryaramadhi',
                'demo_url' => null,
                'is_featured' => true,
                'status' => 'published',
            ]
        );
        $project3->technologies()->sync([
            $techs['java']->id,
            $techs['git']->id,
        ]);

        // 5. Skills
        $skills = [
            // Language
            ['name' => 'PHP', 'category' => 'language', 'level' => 85],
            ['name' => 'Kotlin', 'category' => 'language', 'level' => 80],
            ['name' => 'Java', 'category' => 'language', 'level' => 80],
            ['name' => 'HTML & CSS', 'category' => 'language', 'level' => 90],
            // Framework
            ['name' => 'Laravel', 'category' => 'framework', 'level' => 85],
            ['name' => 'Tailwind CSS', 'category' => 'framework', 'level' => 85],
            ['name' => 'Jetpack Compose', 'category' => 'framework', 'level' => 78],
            ['name' => 'Alpine.js', 'category' => 'framework', 'level' => 75],
            // Database
            ['name' => 'MySQL', 'category' => 'database', 'level' => 85],
            ['name' => 'Oracle SQL', 'category' => 'database', 'level' => 75],
            // Tool
            ['name' => 'Git & GitHub', 'category' => 'tool', 'level' => 88],
            ['name' => 'VS Code & IntelliJ IDEA', 'category' => 'tool', 'level' => 88],
            ['name' => 'Laragon', 'category' => 'tool', 'level' => 90],
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(
                ['name' => $skill['name'], 'category' => $skill['category']],
                ['level' => $skill['level']]
            );
        }

        // 6. Education
        Education::firstOrCreate(
            ['institution' => 'Universitas Gadjah Mada'],
            [
                'degree' => 'D-IV',
                'field_of_study' => 'Teknologi Rekayasa Perangkat Lunak (Sekolah Vokasi)',
                'start_year' => 2025,
                'end_year' => null,
                'description' => 'Mempelajari rekayasa perangkat lunak full-stack web & mobile, struktur data & algoritma, pemrograman berorientasi objek, serta sistem basis data.',
            ]
        );

        // 7. Experience
        Experience::firstOrCreate(
            ['role' => 'Project Manager', 'company' => 'TP Laboratory Research Group Project'],
            [
                'location' => 'Yogyakarta',
                'start_date' => '2026-08-01',
                'end_date' => '2026-12-31',
                'description' => 'Mengelola penjadwalan proyek, koordinasi tim developer & UI/UX, penyusunan dokumen SRS, serta pelaporan akhir pengembangan platform web dan aplikasi Android CMS.',
            ]
        );
    }
}