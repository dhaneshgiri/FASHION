<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institution;

class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        $colleges = [
            [
                'institution_type' => 'college',
                'name' => 'Namuna College of Fashion Technology',
                'welcome_note' => 'Nepal\'s renowned fashion design school offering cutting-edge curriculums and facilities for fashion business and creative specializations.',
                'founder' => 'Dr. Rajesh Shrestha',
                'address' => 'Hattiban/Lalitpur, Satdobato, Kathmandu',
                'phone' => '+977-1-5550123',
                'college' => 1,
                'website' => 'https://namuna.edu.np',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.123456789!2d85.3245!3d27.7172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0x894b8a3e8b3c4d5e!2sHattiban%2FLalitpur%2C%20Satdobato%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890123!5m2!1sen!2snp',
                'image' => '/images/namuna.png',
            ],
            [
                'institution_type' => 'college',
                'name' => 'IEC College of Art & Fashion',
                'welcome_note' => 'Internationally benchmarked curricula with modern studios and job-oriented programs in fashion and interior design.',
                'founder' => 'Prof. Anita Sharma',
                'address' => 'Minbhawan, near Mitrapark, Kathmandu',
                'phone' => '+977-1-5550456',
                'college' => 1,
                'website' => 'https://iec.edu.np',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.234567890!2d85.3456!3d27.7283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1a2b4c5d6e7f%3A0x8a9b0c1d2e3f4g5h!2sMinbhawan%2C%20near%20Mitrapark%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890124!5m2!1sen!2snp',
                'image' => '/images/iec-college.jpg',
            ],
            [
                'institution_type' => 'college',
                'name' => 'WLC College Nepal',
                'welcome_note' => 'Comprehensive fashion education blending creativity, strategy, and entrepreneurship for future leaders.',
                'founder' => 'Mr. Suresh Thapa',
                'address' => 'Bagmati, Kathmandu',
                'phone' => '+977-1-5550789',
                'college' => 1,
                'website' => 'https://wlc.edu.np',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.345678901!2d85.3567!3d27.7394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb2b3c4d5e6f7g%3A0x9a0b1c2d3e4f5g6h!2sBagmati%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890125!5m2!1sen!2snp',
                'image' => '/images/wlc-college.jpg',
            ],
        ];

        $institutions = [
            [
                'institution_type' => 'academy',
                'name' => 'Fashion Institute of Nepal',
                'welcome_note' => 'Professional training programs, short courses and workshops for aspiring designers and stylists.',
                'founder' => 'Ms. Priya Gurung',
                'address' => 'Putalisadak, Kathmandu',
                'phone' => '+977-1-5550321',
                'college' => 0,
                'website' => 'https://fin.edu.np',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.456789012!2d85.3678!3d27.7505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb3c4d5e6f7g8h%3A0x0a1b2c3d4e5f6g7h!2sPutalisadak%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890126!5m2!1sen!2snp',
                'image' => '/images/fashion-institute.jpg',
            ],
            [
                'institution_type' => 'academy',
                'name' => 'Kathmandu Fashion Academy',
                'welcome_note' => 'Hands-on courses in pattern making, draping, and fashion illustration with industry mentors.',
                'founder' => 'Mr. Deepak Maharjan',
                'address' => 'Thapathali, Kathmandu',
                'phone' => '+977-1-5550654',
                'college' => 0,
                'website' => 'https://kfa.edu.np',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.567890123!2d85.3789!3d27.7616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb4d5e6f7g8h9i%3A0x1a2b3c4d5e6f7g8h!2sThapathali%2C%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890127!5m2!1sen!2snp',
                'image' => '/images/kathmandu-academy.jpg',
            ],
            [
                'institution_type' => 'training_center',
                'name' => 'Nepal Textile & Apparel Center',
                'welcome_note' => 'Technical skill development in textile production, quality, and merchandising.',
                'founder' => 'Dr. Meera Joshi',
                'address' => 'Lalitpur, Nepal',
                'phone' => '+977-1-5550987',
                'college' => 0,
                'website' => 'https://ntac.edu.np',
                'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.678901234!2d85.3900!3d27.7727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb5e6f7g8h9i0j%3A0x2a3b4c5d6e7f8g9h!2sLalitpur%2C%20Nepal!5e0!3m2!1sen!2snp!4v1234567890128!5m2!1sen!2snp',
                'image' => '/images/textile-center.jpg',
            ],
        ];

        foreach ($colleges as $data) {
            Institution::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        foreach ($institutions as $data) {
            Institution::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}


