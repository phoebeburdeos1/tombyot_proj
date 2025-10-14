<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CoursesTableSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // BAP
            ['code' => 'BSBA-FM',  'name' => 'BSBA Major in Financial Management',   'department_code' => 'BAP'],
            ['code' => 'BSBA-MM',  'name' => 'BSBA Major in Marketing Management',   'department_code' => 'BAP'],
            // ASP
            ['code' => 'BA-PSY',   'name' => 'BA Psychology',                        'department_code' => 'ASP'],
            ['code' => 'BA-POLS',  'name' => 'BA Political Science',                 'department_code' => 'ASP'],
            ['code' => 'BA-COMM',  'name' => 'BA Communication',                     'department_code' => 'ASP'],
            // CSP
            ['code' => 'BSIT',     'name' => 'BSIT (Information Technology)',        'department_code' => 'CSP'],
            ['code' => 'BSCS',     'name' => 'BSCS (Computer Science)',              'department_code' => 'CSP'],
            ['code' => 'BSEMC',    'name' => 'BSEMC (Multimedia Computing)',         'department_code' => 'CSP'],
            // CJEP
            ['code' => 'BSCrim',   'name' => 'BS Criminology',                       'department_code' => 'CJEP'],
            // AP
            ['code' => 'BSA',      'name' => 'BS Accountancy',                       'department_code' => 'AP'],
            ['code' => 'BSMA',     'name' => 'BS Management Accounting',             'department_code' => 'AP'],
            // NP
            ['code' => 'BSN',      'name' => 'BS Nursing',                           'department_code' => 'NP'],
            // THMP
            ['code' => 'BSHM',     'name' => 'BS Hospitality Management (BSHM)',     'department_code' => 'THMP'],
            ['code' => 'BSTM',     'name' => 'BS Tourism Management (BSTM)',         'department_code' => 'THMP'],
            // ETP
            ['code' => 'BSCE',     'name' => 'BS Civil Engineering (BSCE)',          'department_code' => 'ETP'],
            ['code' => 'BSEE',     'name' => 'BS Electrical Engineering (BSEE)',     'department_code' => 'ETP'],
            ['code' => 'BSME',     'name' => 'BS Mechanical Engineering (BSME)',     'department_code' => 'ETP'],
            // TEP
            ['code' => 'BSEd-ENG', 'name' => 'BSEd (Secondary Education) - English', 'department_code' => 'TEP'],
            ['code' => 'BSEd-MATH','name' => 'BSEd (Secondary Education) - Math',    'department_code' => 'TEP'],
            ['code' => 'BSEd-SCI', 'name' => 'BSEd (Secondary Education) - Science', 'department_code' => 'TEP'],
            ['code' => 'BSEd-Soc', 'name' => 'BSEd (Secondary Education) - Social Studies','department_code' => 'TEP'],
            ['code' => 'BEEd',     'name' => 'BEEd (Elementary Education)',          'department_code' => 'TEP'],
        ];
        foreach ($items as $i) {
            Course::updateOrCreate(['code' => $i['code']], [
                'name' => $i['name'],
                'department_code' => $i['department_code'],
            ]);
        }
    }
}
