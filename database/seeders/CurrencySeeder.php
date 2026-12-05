<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('currencies')->insert([
            [
                'id' => 1,
                'name' => 'USD',
                'symbol' => '$',
                'code' => 'USD',
                'exchange_rate' => '130',
                'status' => 0,
                'created_at' => null,
                'updated_at' => '2024-12-30 22:53:30',
            ],
            [
                'id' => 2,
                'name' => 'BDT',
                'symbol' => '৳',
                'code' => 'BDT',
                'exchange_rate' => '1',
                'status' => 1,
                'created_at' => null,
                'updated_at' => '2026-01-22 22:31:42',
            ],
            [
                'id' => 3,
                'name' => 'Indian Rupi',
                'symbol' => '₹',
                'code' => 'INR',
                'exchange_rate' => '1',
                'status' => 0,
                'created_at' => '2020-10-15 23:23:04',
                'updated_at' => '2024-12-30 22:53:32',
            ],
            [
                'id' => 4,
                'name' => 'Euro',
                'symbol' => '€',
                'code' => 'EUR',
                'exchange_rate' => '140',
                'status' => 0,
                'created_at' => '2021-05-26 03:00:23',
                'updated_at' => '2024-12-30 22:53:34',
            ],
            [
                'id' => 5,
                'name' => 'YEN',
                'symbol' => '¥',
                'code' => 'JPY',
                'exchange_rate' => '110',
                'status' => 0,
                'created_at' => '2021-06-11 04:08:31',
                'updated_at' => '2024-12-30 22:53:35',
            ],
            [
                'id' => 6,
                'name' => 'Ringgit',
                'symbol' => 'RM',
                'code' => 'MYR',
                'exchange_rate' => '4.16',
                'status' => 0,
                'created_at' => '2021-07-03 17:08:33',
                'updated_at' => '2024-12-30 22:53:37',
            ],
            [
                'id' => 7,
                'name' => 'Rand',
                'symbol' => 'R',
                'code' => 'ZAR',
                'exchange_rate' => '14.26',
                'status' => 0,
                'created_at' => '2021-07-03 17:12:38',
                'updated_at' => '2024-12-30 22:53:40',
            ],
        ]);
    }
}
