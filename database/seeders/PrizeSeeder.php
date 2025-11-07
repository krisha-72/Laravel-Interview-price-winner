<?php

namespace Database\Seeders;

use App\Models\Prize;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prizes')->truncate();

        $prizes = [
            [
                'name' => 'Car',
                'description' => 'Brand new luxury car',
                // 'quantity' => null,
                'probability' => 5.0,
                'is_active' => true,
            ],
            [
                'name' => 'Bike',
                'description' => 'High-end bicycle',
                // 'quantity' => null,
                'probability' => 10.0,
                'is_active' => true,
            ],
            [
                'name' => 'Gift Voucher',
                'description' => '$100 gift voucher',
                // 'quantity' => null,
                'probability' => 22.35,
                'is_active' => true,
            ],
            [
                'name' => 'No Prize',
                'description' => 'Better luck next time',
                // 'quantity' => null,
                'probability' => 62.65,
                'is_active' => true,
            ],
        ];

        foreach ($prizes as $prize) {
            Prize::create($prize);
        }
    }
}
