<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tabel agar data tidak menduplikat saat di-seed ulang
        DB::table('profiles')->truncate();
        DB::table('educations')->truncate();
        DB::table('projects')->truncate();
        DB::table('skills')->truncate();

        // Data Profile
        DB::table('profiles')->insert([
            'name' => 'Immanuel Theodore',
            'tagline' => 'Web Developer & Student at SMKN 7 Batam',
            'about' => 'Siswa kelas XII SMK Negeri 7 Batam jurusan Pengembangan Perangkat Lunak Dan Gim (PPLG). Memiliki minat dan kemampuan yang kuat di bidang komputer, web development, desain, serta pemanfaatan AI Tools untuk efisiensi pekerjaan.',
            'birth_place' => 'Batam',
            'birth_date' => '2008-04-27',
            'email' => 'immanueltheodore2@gmail.com',
            'phone' => '+62 813-7205-0452',
            'address' => 'Perumahan Bida Garden 1 Blok Flamboyan No. 6, Batam Center, Kota Batam, Kepulauan Riau',
            'instagram' => '@mehxdit',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Data Pendidikan
        DB::table('educations')->insert([
            [
                'institution' => 'SMK Negeri 7 Batam',
                'major' => 'Pengembangan Perangkat Lunak Dan Gim (PPLG)',
                'start_year' => '2023',
                'end_year' => '2026',
            ],
            [
                'institution' => 'SMP Negeri 42 Batam',
                'major' => 'Sekolah Menengah Pertama',
                'start_year' => '2020',
                'end_year' => '2023',
            ],
            [
                'institution' => 'SD EBEN HAEZER',
                'major' => 'Sekolah Dasar',
                'start_year' => '2014',
                'end_year' => '2020',
            ],
        ]);

        // Data Pengalaman / Proyek (Ditambahkan Proyek Berbasis AI & Sistem Sekolah)
        DB::table('projects')->insert([
            [
                'title' => 'Pembuatan Mini Web Forum',
                'tech_stack' => 'PHP, HTML, Tailwind CSS',
                'description' => 'Mengembangkan aplikasi Web App Forum menggunakan bahasa pemrograman dasar PHP dan HTML, serta merancang antarmuka yang responsif dan modern menggunakan Tailwind CSS.',
            ],
            [
                'title' => 'Pemanfaatan AI Tools & Alur Sistem',
                'tech_stack' => 'AI Prompting, Draw.io, Visual Modeling',
                'description' => 'Memanfaatkan teknologi Generative AI untuk akselerasi pembuatan kode, pemecahan masalah bug, serta dokumentasi visual seperti Entity Relationship Diagram (ERD) dan Flowchart sistem.',
            ],
            [
                'title' => 'Sistem Pengaduan Sarana Sekolah',
                'tech_stack' => 'PHP, MySQL, Chart.js, HTML/CSS',
                'description' => 'Mengembangkan sistem pengaduan digital untuk fasilitas sekolah yang dilengkapi dengan dashboard statistik visual interaktif berbasis Chart.js.',
            ]
        ]);

        // Data Keahlian & Sertifikasi
        DB::table('skills')->insert([
            ['category' => 'Web Development', 'name' => 'PHP, Laravel, HTML, CSS, MySQL'],
            ['category' => 'Styling & Design', 'name' => 'Tailwind CSS, Draw.io'],
            ['category' => 'Tools & AI', 'name' => 'AI Assisted Development, MS Office'],
            ['category' => 'Language', 'name' => 'Bahasa Indonesia & Bahasa Inggris (TOEIC Score: 685)'],
            ['category' => 'Certification', 'name' => 'TOEIC Official Score Certificate (Listening: 430 | Reading: 255)'],
        ]);
    }
}