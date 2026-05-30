<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $grades = [
            'الرابع الابتدائي',
            'الخامس الابتدائي',
            'السادس الابتدائي',
            'الأول الإعدادي',
            'الثاني الإعدادي',
            'الثالث الإعدادي',
        ];

        $subjects = [
            'اللغة العربية',
            'اللغة الإنجليزية',
            'الرياضيات',
            'العلوم',
            'الدراسات الاجتماعية'
        ];

        foreach ($grades as $gradeName) {
            $grade = Grade::create(['name' => $gradeName]);

            foreach ($subjects as $subjectName) {
                Subject::create([
                    'name' => $subjectName,
                    'grade_id' => $grade->id
                ]);
            }
        }

        // Create default admin
        if (\App\Models\Admin::count() === 0) {
            \App\Models\Admin::create([
                'name' => 'مدير النظام',
                'email' => 'admin@exam.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]);
        }
    }
}
