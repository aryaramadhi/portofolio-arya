<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdditionalProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'CAMPUSYNC: Academic Activity Management App',
                'slug' => 'campusync-academic-activity-management-app',
                'category' => 'Mobile Development',
                'summary' => 'Konsep aplikasi mobile untuk membantu mahasiswa mengelola aktivitas akademik dalam satu aplikasi.',
                'description' => "CAMPUSYNC merupakan konsep aplikasi mobile untuk membantu mahasiswa mengelola aktivitas akademik dalam satu aplikasi.\n\nFitur:\n- Manajemen jadwal kuliah.\n- Manajemen tugas dan deadline.\n- Reminder aktivitas akademik.\n- Dashboard aktivitas.\n- Profil pengguna.\n- Pencarian dan filter.",
                'technologies' => ['Kotlin', 'Jetpack Compose', 'Room Database', 'SQLite', 'Retrofit', 'REST API'],
            ],
            [
                'title' => 'Java Object-Oriented Programming Project',
                'slug' => 'java-object-oriented-programming-project',
                'category' => 'Software Development',
                'summary' => 'Proyek pemrograman Java yang dikembangkan untuk menerapkan konsep Object-Oriented Programming dalam pengembangan aplikasi.',
                'description' => "Proyek pemrograman Java yang dikembangkan untuk menerapkan konsep Object-Oriented Programming dalam pengembangan aplikasi.\n\nKonsep yang ditampilkan:\n- Class dan Object.\n- Encapsulation.\n- Inheritance.\n- Polymorphism.\n- Pengorganisasian kode menggunakan konsep OOP.",
                'technologies' => ['Java', 'IntelliJ IDEA'],
            ],
            [
                'title' => 'Manchester United Fan Website',
                'slug' => 'manchester-united-fan-website',
                'category' => 'Frontend Development',
                'summary' => 'Website bertema Manchester United yang dikembangkan sebagai latihan fundamental pengembangan frontend.',
                'description' => "Website bertema Manchester United yang dikembangkan sebagai latihan fundamental pengembangan frontend.\n\nFitur:\n- Struktur halaman website.\n- Navigasi.\n- Konten bertema Manchester United.\n- Implementasi styling website.",
                'technologies' => ['HTML5', 'CSS3'],
            ],
            [
                'title' => 'MBG Queue Management & Algorithm Simulation',
                'slug' => 'mbg-queue-management-algorithm-simulation',
                'category' => 'Programming',
                'summary' => 'Proyek pemrograman yang menggunakan simulasi pengelolaan antrean dalam konteks distribusi makanan bergizi gratis.',
                'description' => "Proyek pemrograman yang menggunakan simulasi pengelolaan antrean dalam konteks distribusi makanan bergizi gratis.\n\nFitur:\n- Implementasi struktur data FIFO.\n- Implementasi Deque.\n- Sorting Algorithm.\n- Dynamic Programming.\n- Penyelesaian permasalahan Coin Change.",
                'technologies' => ['Python'],
            ],
            [
                'title' => 'Electricity Power Consumption Analysis',
                'slug' => 'electricity-power-consumption-analysis',
                'category' => 'Data Analysis',
                'summary' => 'Proyek analisis data konsumsi listrik menggunakan dataset yang diperoleh dari Kaggle.',
                'description' => "Proyek analisis data konsumsi listrik menggunakan dataset yang diperoleh dari Kaggle.\n\nFitur:\n- Eksplorasi dataset.\n- Pengolahan data.\n- Analisis konsumsi listrik.\n- Visualisasi data.",
                'technologies' => ['Python', 'Google Colab', 'Kaggle Dataset'],
            ],
            [
                'title' => 'Clinic Information Website',
                'slug' => 'clinic-information-website',
                'category' => 'Web Development',
                'summary' => 'Proyek website informasi klinik yang dirancang untuk menyajikan informasi layanan dan profil klinik kepada pengunjung.',
                'description' => "Proyek website informasi klinik yang dirancang untuk menyajikan informasi layanan dan profil klinik kepada pengunjung.\n\nFitur:\n- Informasi profil dokter.\n- Informasi layanan klinik.\n- Testimoni.\n- Informasi promosi.",
                'technologies' => [],
            ],
        ];

        foreach ($projects as $item) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($item['category'])],
                ['name' => $item['category']]
            );

            $project = Project::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'title' => $item['title'],
                    'summary' => $item['summary'],
                    'description' => $item['description'],
                    'status' => 'published',
                ]
            );

            if (! empty($item['technologies'])) {
                $techIds = [];
                foreach ($item['technologies'] as $techName) {
                    $tech = Technology::firstOrCreate(
                        ['slug' => Str::slug($techName)],
                        ['name' => $techName]
                    );
                    $techIds[] = $tech->id;
                }
                $project->technologies()->syncWithoutDetaching($techIds);
            }
        }
    }
}