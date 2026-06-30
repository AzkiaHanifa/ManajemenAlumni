<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\Job;
use App\Models\LegalizationRequest;
use App\Models\News;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Database\Seeder;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja'];
        $jurusanList = ['Teknik Informatika', 'Manajemen', 'Akuntansi', 'Teknik Elektro', 'Ilmu Komunikasi'];
        $years = [2020, 2021, 2022, 2023, 2024, 2025];

        $alumniUser = User::where('email', 'alumni@alumni.test')->first();

        for ($i = 1; $i <= 50; $i++) {
            $alumni = Alumni::create([
                'user_id' => $i === 1 && $alumniUser ? $alumniUser->id : null,
                'nama' => "Alumni {$i}",
                'jurusan' => $jurusanList[array_rand($jurusanList)],
                'nisn' => str_pad($i, 10, '0', STR_PAD_LEFT),
                'tahun_lulus' => $years[array_rand($years)],
                'status' => $statuses[array_rand($statuses)],
                'total_legalisir' => rand(0, 5),
            ]);

            if ($alumni->status === 'bekerja' || $alumni->status === 'wirausaha') {
                TracerStudy::create([
                    'alumni_id' => $alumni->id,
                    'current_job' => $alumni->status === 'wirausaha' ? 'Business Owner' : 'Software Engineer',
                    'company' => $alumni->status === 'wirausaha' ? 'Self Employed' : 'Tech Company Inc.',
                    'salary_range' => rand(3000000, 15000000),
                    'status' => $alumni->status,
                    'notes' => 'Sample tracer study data.',
                ]);
            }
        }

        $sampleAlumni = Alumni::inRandomOrder()->limit(15)->get();
        $docTypes = ['Ijazah', 'Transkrip Nilai', 'SKL', 'Surat Keterangan Lulus'];
        $lrStatuses = ['pending', 'approved', 'completed', 'rejected'];

        foreach ($sampleAlumni as $alumni) {
            LegalizationRequest::create([
                'alumni_id' => $alumni->id,
                'document_type' => $docTypes[array_rand($docTypes)],
                'quantity' => rand(1, 3),
                'status' => $lrStatuses[array_rand($lrStatuses)],
                'notes' => 'Sample legalization request.',
            ]);
        }

        $jobs = [
            ['title' => 'Software Engineer', 'company' => 'Tech Corp', 'description' => 'Develop web applications using modern frameworks.', 'location' => 'Jakarta', 'salary_range' => '8-15 juta'],
            ['title' => 'Data Analyst', 'company' => 'Data Solutions', 'description' => 'Analyze business data and create reports.', 'location' => 'Bandung', 'salary_range' => '6-10 juta'],
            ['title' => 'Marketing Manager', 'company' => 'Marketing Plus', 'description' => 'Manage marketing campaigns and strategies.', 'location' => 'Surabaya', 'salary_range' => '10-18 juta'],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }

        $newsItems = [
            ['title' => 'Alumni Gathering 2026', 'content' => 'Join our annual alumni gathering event this December.', 'is_published' => true],
            ['title' => 'New Career Portal Launch', 'content' => 'We are launching a new career portal for alumni.', 'is_published' => true],
            ['title' => 'Scholarship Announcement', 'content' => 'Scholarship opportunities available for alumni children.', 'is_published' => true],
        ];

        foreach ($newsItems as $item) {
            News::create($item);
        }
    }
}
