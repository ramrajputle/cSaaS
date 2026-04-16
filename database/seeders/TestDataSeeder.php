<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institute;
use App\Models\CourseCategory;
use App\Models\Subject;
use App\Models\BatchType;
use App\Models\TaxSlab;
use App\Models\DiscountCategory;
use App\Models\FeeHead;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Fallback to 1 just in case, but Institute::first() will get "Global Academy"
        $instituteId = Institute::first()->id ?? 1;

        // Academic Test Data
        CourseCategory::firstOrCreate(['name' => 'K-12 Education', 'institute_id' => $instituteId], ['description' => 'Standard schooling up to 12th grade']);
        CourseCategory::firstOrCreate(['name' => 'Higher Education', 'institute_id' => $instituteId], ['description' => 'College and University levels']);
        CourseCategory::firstOrCreate(['name' => 'Vocational Training', 'institute_id' => $instituteId]);

        Subject::firstOrCreate(['name' => 'Mathematics', 'code' => 'MATH101', 'institute_id' => $instituteId]);
        Subject::firstOrCreate(['name' => 'Physics', 'code' => 'PHY101', 'institute_id' => $instituteId]);
        Subject::firstOrCreate(['name' => 'Chemistry', 'code' => 'CHEM101', 'institute_id' => $instituteId]);
        Subject::firstOrCreate(['name' => 'Computer Science', 'code' => 'CS101', 'institute_id' => $instituteId]);

        BatchType::firstOrCreate(['name' => 'Morning Batch', 'institute_id' => $instituteId]);
        BatchType::firstOrCreate(['name' => 'Evening Batch', 'institute_id' => $instituteId]);
        BatchType::firstOrCreate(['name' => 'Weekend Special', 'institute_id' => $instituteId]);

        // Financial Test Data
        TaxSlab::firstOrCreate(['name' => 'GST 18%', 'percentage' => 18.00, 'institute_id' => $instituteId]);
        TaxSlab::firstOrCreate(['name' => 'Tax Free 0%', 'percentage' => 0.00, 'institute_id' => $instituteId]);

        DiscountCategory::firstOrCreate(['name' => 'Early Bird', 'percentage' => 10.00, 'institute_id' => $instituteId]);
        DiscountCategory::firstOrCreate(['name' => 'Sibling Discount', 'percentage' => 15.00, 'institute_id' => $instituteId]);
        DiscountCategory::firstOrCreate(['name' => 'Merit Scholarship', 'amount' => 5000.00, 'institute_id' => $instituteId]);

        FeeHead::firstOrCreate(['name' => 'Tuition Fee', 'institute_id' => $instituteId]);
        FeeHead::firstOrCreate(['name' => 'Library Fee', 'institute_id' => $instituteId]);
        FeeHead::firstOrCreate(['name' => 'Transport Fee', 'institute_id' => $instituteId]);
        FeeHead::firstOrCreate(['name' => 'Admission Fee', 'institute_id' => $instituteId]);
    }
}
