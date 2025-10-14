<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class MetadataController extends Controller
{
    public function courses(): JsonResponse
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('courses')) {
                $rows = \App\Models\Course::query()->orderBy('department_code')->orderBy('name')->get()
                    ->map(fn($c)=>['code'=>$c->code,'name'=>$c->name,'department'=>$c->department_code]);
                return response()->json(['data' => $rows]);
            }
        } catch (\Throwable $e) {}
        // Fallback static data
        return response()->json(['data' => [
            ['code'=>'BSBA-FM','name'=>'BSBA Major in Financial Management','department'=>'BAP'],
            ['code'=>'BSBA-MM','name'=>'BSBA Major in Marketing Management','department'=>'BAP'],
            ['code'=>'BA-PSY','name'=>'BA Psychology','department'=>'ASP'],
            ['code'=>'BA-POLS','name'=>'BA Political Science','department'=>'ASP'],
            ['code'=>'BA-COMM','name'=>'BA Communication','department'=>'ASP'],
            ['code'=>'BSIT','name'=>'BSIT (Information Technology)','department'=>'CSP'],
            ['code'=>'BSCS','name'=>'BSCS (Computer Science)','department'=>'CSP'],
            ['code'=>'BSEMC','name'=>'BSEMC (Multimedia Computing)','department'=>'CSP'],
            ['code'=>'BSCrim','name'=>'BS Criminology','department'=>'CJEP'],
            ['code'=>'BSA','name'=>'BS Accountancy','department'=>'AP'],
            ['code'=>'BSMA','name'=>'BS Management Accounting','department'=>'AP'],
            ['code'=>'BSN','name'=>'BS Nursing','department'=>'NP'],
            ['code'=>'BSHM','name'=>'BS Hospitality Management (BSHM)','department'=>'THMP'],
            ['code'=>'BSTM','name'=>'BS Tourism Management (BSTM)','department'=>'THMP'],
            ['code'=>'BSCE','name'=>'BS Civil Engineering (BSCE)','department'=>'ETP'],
            ['code'=>'BSEE','name'=>'BS Electrical Engineering (BSEE)','department'=>'ETP'],
            ['code'=>'BSME','name'=>'BS Mechanical Engineering (BSME)','department'=>'ETP'],
            ['code'=>'BSEd-ENG','name'=>'BSEd (Secondary Education) - English','department'=>'TEP'],
            ['code'=>'BSEd-MATH','name'=>'BSEd (Secondary Education) - Math','department'=>'TEP'],
            ['code'=>'BSEd-SCI','name'=>'BSEd (Secondary Education) - Science','department'=>'TEP'],
            ['code'=>'BSEd-Soc','name'=>'BSEd (Secondary Education) - Social Studies','department'=>'TEP'],
            ['code'=>'BEEd','name'=>'BEEd (Elementary Education)','department'=>'TEP'],
        ]]);
    }

    public function departments(): JsonResponse
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('departments')) {
                $rows = \App\Models\Department::query()->orderBy('name')->get()
                    ->map(fn($d)=>['id'=>$d->id,'code'=>$d->code,'name'=>$d->name]);
                return response()->json(['data' => $rows]);
            }
        } catch (\Throwable $e) {}
        // Fallback static data
        return response()->json(['data' => [
            ['id'=>1,'code'=>'BAP','name'=>'Business Administration Program'],
            ['id'=>2,'code'=>'ASP','name'=>'Arts and Sciences Program'],
            ['id'=>3,'code'=>'CSP','name'=>'Computer Studies Program'],
            ['id'=>4,'code'=>'CJEP','name'=>'Criminal Justice Education Program'],
            ['id'=>5,'code'=>'AP','name'=>'Accountancy Program'],
            ['id'=>6,'code'=>'NP','name'=>'Nursing Program'],
            ['id'=>7,'code'=>'THMP','name'=>'Tourism and Hospitality Management Program'],
            ['id'=>8,'code'=>'ETP','name'=>'Engineering and Technology Program'],
            ['id'=>9,'code'=>'TEP','name'=>'Teacher Education Program'],
        ]]);
    }

    public function sexes(): JsonResponse
    {
        return response()->json(['data' => ['Male', 'Female']]);
    }

    public function positions(): JsonResponse
    {
        return response()->json(['data' => ['Instructor', 'Assistant Professor', 'Associate Professor', 'Professor', 'Versa Top']]);
    }
}
