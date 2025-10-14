<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'BAP',  'name' => 'Business Administration Program'],
            ['code' => 'ASP',  'name' => 'Arts and Sciences Program'],
            ['code' => 'CSP',  'name' => 'Computer Studies Program'],
            ['code' => 'CJEP', 'name' => 'Criminal Justice Education Program'],
            ['code' => 'AP',   'name' => 'Accountancy Program'],
            ['code' => 'NP',   'name' => 'Nursing Program'],
            ['code' => 'THMP', 'name' => 'Tourism and Hospitality Management Program'],
            ['code' => 'ETP',  'name' => 'Engineering and Technology Program'],
            ['code' => 'TEP',  'name' => 'Teacher Education Program'],
        ];
        foreach ($items as $i) {
            Department::updateOrCreate(['code' => $i['code']], ['name' => $i['name']]);
        }
    }
}
