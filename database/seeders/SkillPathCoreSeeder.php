<?php

namespace Database\Seeders;

// V3.0.0 M0 — seeder: akun + master data inti (dari fresh-install V2.6.6 terverifikasi)
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SkillPathCoreSeeder extends \Illuminate\Database\Seeder
{
    public function run(): void
    {
        // ===== Akun =====
        // ID 1 = Alex, 2 = Admin, 3-12 = 10 demo (id eksplisit agar attempt naratif konsisten)
        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Alex', 'email' => 'alex@gmail.com',
             'password' => Hash::make('alex12345'),
             'university' => 'Universitas Multimedia Nusantara', 'study_program' => 'Sistem Informasi',
             'email_verified_at' => now(), 'role' => 'user', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'SkillPath Admin', 'email' => 'admin@skillpath.local',
             'password' => Hash::make('AdminSkillPath123'),
             'university' => null, 'study_program' => null,
             'email_verified_at' => now(), 'role' => 'admin', 'created_at' => now(), 'updated_at' => now()],
        ]);
        $demoRows = [];
        $demoNames = ['Nadia Putri','Raka Pratama','Alya Maharani','Bima Saputra','Citra Anindya',
                      'Farhan Aditya','Dina Maharani','Kevin Arya','Maya Kirana','Fadli Ramadhan'];
        foreach ($demoNames as $i => $name) {
            $nn = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
            $demoRows[] = [
                'name' => $name, 'email' => "skillpath.demo{$nn}@gmail.com",
                'password' => Hash::make('SkillPathDemo2026!'),
                'university' => 'Universitas Multimedia Nusantara', 'study_program' => 'Sistem Informasi',
                'email_verified_at' => now(), 'role' => 'user',
                'created_at' => now(), 'updated_at' => now(),
            ];
        }
        // id 3..12
        DB::table('users')->insert($demoRows);

        // role column pada Laravel users adalah enum/bool default; simpan role di kolom is_admin? 
        // Laravel Breeze tidak punya role — kita gunakan kolom tambahan "role" (migration users default).
        // Untuk M0, role disimpan via update kolom 'role' jika ada, else skip.

        // ===== Master data inti =====
        DB::table('profession_categories')->insert([
            ['category_id' => 1, 'name' => 'Data', 'description' => 'Profesi berbasis analisis dan pengolahan data.'],
            ['category_id' => 2, 'name' => 'Business', 'description' => 'Profesi analisis dan pengelolaan proses bisnis.'],
            ['category_id' => 3, 'name' => 'Design', 'description' => 'Profesi perancangan pengalaman dan antarmuka pengguna.'],
            ['category_id' => 4, 'name' => 'Technology', 'description' => 'Profesi pengembangan dan kualitas perangkat lunak.'],
        ]);

        DB::table('professions')->insert([
            ['profession_id' => 1, 'category_id' => 1, 'title' => 'Data Analyst',
             'description' => 'Mengolah dan menafsirkan data menjadi informasi melalui query, statistik, visualisasi, dan komunikasi hasil.',
             'source' => 'SkillsCommons', 'last_updated' => '2026-11-10', 'created_at' => now(), 'updated_at' => now()],
            ['profession_id' => 2, 'category_id' => 2, 'title' => 'Business Analyst',
             'description' => 'Menganalisis masalah proses bisnis, kebutuhan pihak terkait, serta alternatif perbaikan yang dapat dijalankan.',
             'source' => 'SkillsCommons', 'last_updated' => '2026-11-10', 'created_at' => now(), 'updated_at' => now()],
            ['profession_id' => 3, 'category_id' => 3, 'title' => 'UX Designer',
             'description' => 'Merancang pengalaman pengguna melalui riset, alur, wireframe, dan pengujian usability.',
             'source' => 'SkillsCommons', 'last_updated' => '2026-11-10', 'created_at' => now(), 'updated_at' => now()],
            ['profession_id' => 7, 'category_id' => 4, 'title' => 'Software QA Analyst',
             'description' => 'Merancang skenario pengujian, memeriksa kualitas sistem, dan mencatat hasil serta masalah software.',
             'source' => 'SkillsCommons', 'last_updated' => '2026-11-10', 'created_at' => now(), 'updated_at' => now()],
            ['profession_id' => 11, 'category_id' => 4, 'title' => 'Web Developer',
             'description' => 'Membangun dan menguji halaman web interaktif dengan HTML, CSS, dan JavaScript.',
             'source' => 'SkillsCommons', 'last_updated' => '2026-11-10', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('assessment_professions')->insert([
            ['profession_id' => 1, 'is_active' => 1, 'curriculum_provider' => 'SkillsCommons (CC BY)',
             'curriculum_url' => 'https://www.skillscommons.org/discover?query=Data+Analyst'],
            ['profession_id' => 2, 'is_active' => 1, 'curriculum_provider' => 'SkillsCommons (CC BY)',
             'curriculum_url' => 'https://www.skillscommons.org/discover?query=Business+Analyst'],
            ['profession_id' => 3, 'is_active' => 1, 'curriculum_provider' => 'SkillsCommons (CC BY)',
             'curriculum_url' => 'https://www.skillscommons.org/discover?query=UX+Designer'],
            ['profession_id' => 7, 'is_active' => 1, 'curriculum_provider' => 'SkillsCommons (CC BY)',
             'curriculum_url' => 'https://www.skillscommons.org/discover?query=Software+QA+Analyst'],
            ['profession_id' => 11, 'is_active' => 1, 'curriculum_provider' => 'SkillsCommons (CC BY)',
             'curriculum_url' => 'https://www.skillscommons.org/discover?query=Web+Developer'],
        ]);

        // 15 kompetensi (3 per profesi) — judul ringkas
        $comps = [
            ['DA01', 1, 'Data Preparation & Quality', 1],
            ['DA02', 1, 'Basic Data Analysis', 2],
            ['DA03', 1, 'Data Visualization & Communication', 3],
            ['BA01', 2, 'Problem Framing & Data Analysis Planning', 1],
            ['BA02', 2, 'Solution Design & Feasibility', 2],
            ['BA03', 2, 'Solution Monitoring & Adjusting', 3],
            ['UX01', 3, 'Conducting UX Research', 1],
            ['UX02', 3, 'Story-based Design & Wireframing', 2],
            ['UX03', 3, 'Usability Testing & Feedback', 3],
            ['QA01', 7, 'Website Testing Fundamentals', 1],
            ['QA02', 7, 'Web App Testing & Debugging', 2],
            ['QA03', 7, 'Retest & Release Readiness', 3],
            ['WD01', 11, 'HTML & CSS Semantik', 1],
            ['WD02', 11, 'JavaScript Dasar & Interaksi', 2],
            ['WD03', 11, 'Operasi CRUD & Troubleshooting', 3],
        ];
        foreach ($comps as $c) {
            DB::table('assessment_competencies')->insert([
                'competency_code' => $c[0], 'profession_id' => $c[1],
                'title' => $c[2], 'sort_order' => $c[3],
            ]);
        }

        // 30 materi ringkas (2 per kompetensi) — konten placeholder M0, diganti di M2
        $lessonRows = [];
        foreach ($comps as $c) {
            foreach ([1, 2] as $seq) {
                $lessonRows[] = [
                    'lesson_code' => "{$c[0]}-L{$seq}",
                    'competency_code' => $c[0],
                    'sequence_no' => $seq,
                    'title' => ($seq === 1 ? 'Dasar ' : 'Praktik ') . $c[2],
                    'overview' => 'Materi pembelajaran internal SkillPath untuk kompetensi ' . $c[2] . '.',
                    'worked_example' => 'Contoh penerapan akan dilengkapi pada tahap porting konten (M2).',
                    'practice_prompt' => 'Latihan mandiri akan dilengkapi pada tahap porting konten (M2).',
                    'practice_guidance' => 'Panduan pembahasan akan dilengkapi pada tahap porting konten (M2).',
                    'created_at' => now(), 'updated_at' => now(),
                ];
            }
        }
        DB::table('assessment_lessons')->insert($lessonRows);

        // Onboarding Alex (sudah selesai)
        DB::table('user_onboarding')->insert([
            'user_id' => 1, 'status' => 'completed', 'current_step' => 4,
            'started_at' => '2026-11-10 08:00:00', 'completed_at' => '2026-11-10 08:05:00',
            'last_seen_at' => '2026-11-10 09:00:00',
        ]);

        // Attempt seed naratif Alex (skor rendah 22.01) — 24 item di-generate dari questions
        // (dilakukan di QuestionSeeder setelah bank soal diimpor)
    }
}
