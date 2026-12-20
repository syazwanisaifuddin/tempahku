<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['General Consultation', 'See our GP for fever, cough, flu, minor injuries or any health concern. Includes basic medication advice.', 15, 3500],
            ['Basic Health Screening', 'Blood pressure, BMI, blood sugar and cholesterol check with a doctor review of your results.', 45, 12000],
            ['Influenza Vaccination', 'Annual flu jab, recommended for adults, the elderly and anyone travelling for Umrah or Hajj.', 15, 8500],
            ['Full Blood Test', 'Comprehensive blood panel (FBC, liver, kidney, lipid). Fasting 8–10 hours recommended.', 30, 18000],
            ['Wound Dressing', 'Cleaning and dressing of cuts, burns or post-surgical wounds by our trained nurses.', 30, 4000],
            ['Pre-Employment Medical Check-up', 'Full medical examination with signed report for new jobs, insurance or visa applications.', 60, 9000],
        ];

        foreach ($services as $i => [$name, $description, $duration, $price]) {
            Service::updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'duration_minutes' => $duration, 'price_cents' => $price, 'is_active' => true, 'sort_order' => $i],
            );
        }
    }
}
