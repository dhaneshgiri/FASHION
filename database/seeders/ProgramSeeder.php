<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\Institution;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        // Get all institutions
        $institutions = Institution::all();
        
        foreach ($institutions as $institution) {
            // Fashion Design Programs
            Program::create([
                'institution_id' => $institution->id,
                'program_name' => 'Bachelor in Fashion Design',
                'program_detail' => 'Comprehensive 4-year program covering fashion design principles, pattern making, textile science, and industry practices.'
            ]);
            
            Program::create([
                'institution_id' => $institution->id,
                'program_name' => 'Diploma in Fashion Design',
                'program_detail' => '2-year intensive program focusing on practical skills in fashion design, garment construction, and styling.'
            ]);
            
            Program::create([
                'institution_id' => $institution->id,
                'program_name' => 'Certificate in Textile Design',
                'program_detail' => '6-month specialized course in textile design, fabric manipulation, and surface decoration techniques.'
            ]);
            
            Program::create([
                'institution_id' => $institution->id,
                'program_name' => 'Master in Fashion Technology',
                'program_detail' => 'Advanced 2-year program covering fashion technology, sustainable fashion, and digital design tools.'
            ]);
            
            Program::create([
                'institution_id' => $institution->id,
                'program_name' => 'Fashion Styling & Merchandising',
                'program_detail' => '1-year program focusing on fashion styling, visual merchandising, and retail management.'
            ]);
        }
    }
}
