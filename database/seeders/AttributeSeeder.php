<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            'size',
            'weight',
            'Pic',
            'Ram Size',
            'Fabric',
        ];

        foreach ($attributes as $index => $name) {
            DB::table('attributes')->updateOrInsert(
                ['name' => $name],
                [
                    'id' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
