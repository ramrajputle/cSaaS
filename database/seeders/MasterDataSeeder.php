<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;
use App\Models\State;
use App\Models\City;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        Currency::firstOrCreate(
            ['code' => 'INR'],
            ['name' => 'Indian Rupee', 'symbol' => '₹']
        );

        $gj = State::firstOrCreate(['code' => 'GJ'], ['name' => 'Gujarat']);
        $mh = State::firstOrCreate(['code' => 'MH'], ['name' => 'Maharashtra']);
        $dl = State::firstOrCreate(['code' => 'DL'], ['name' => 'Delhi']);
        
        City::firstOrCreate(['name' => 'Ahmedabad', 'state_id' => $gj->id]);
        City::firstOrCreate(['name' => 'Surat', 'state_id' => $gj->id]);
        City::firstOrCreate(['name' => 'Mumbai', 'state_id' => $mh->id]);
        City::firstOrCreate(['name' => 'Pune', 'state_id' => $mh->id]);
        City::firstOrCreate(['name' => 'New Delhi', 'state_id' => $dl->id]);
    }
}
