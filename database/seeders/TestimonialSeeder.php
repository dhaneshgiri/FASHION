<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;
use App\Models\Institution;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        // Get all institutions
        $institutions = Institution::all();
        
        foreach ($institutions as $institution) {
            // Only create testimonials if none exist for this institution
            if ($institution->testimonials()->count() == 0) {
                // Create exactly 3 testimonials for each institution
                Testimonial::create([
                    'institution_id' => $institution->id,
                    'testimonial_by' => 'Sarah Maharjan',
                    'testimonial' => 'The fashion design program here transformed my creative vision into professional skills. The faculty is exceptional and the hands-on approach really prepared me for the industry.'
                ]);
                
                Testimonial::create([
                    'institution_id' => $institution->id,
                    'testimonial_by' => 'Kiran Bhatta',
                    'testimonial' => 'Outstanding curriculum and state-of-the-art facilities. I learned everything from basic sketching to advanced pattern making. Highly recommend this institution!'
                ]);
                
                Testimonial::create([
                    'institution_id' => $institution->id,
                    'testimonial_by' => 'Hari Khadka',
                    'testimonial' => 'The internship opportunities and industry connections provided here are invaluable. I landed my dream job right after graduation!'
                ]);
            }
        }
    }
}
