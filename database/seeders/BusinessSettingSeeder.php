<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('business_settings')->updateOrInsert([
            'id' => 1,
            'type' => 'admin_login_url',
            'value' => 'admin',
        ]);

        DB::table('business_settings')->updateOrInsert(
            ['type' => 'language'],
            [
                'value' => json_encode([
                    [
                        'id' => '1',
                        'name' => 'english',
                        'code' => 'en',
                        'status' => 1,
                        'default' => true,
                    ],
                ]),
                'updated_at' => now(),
            ]
        );

        DB::table('business_settings')->updateOrInsert(
            ['type' => 'recaptcha'],
            [
                'value' => json_encode([
                    'status' => 0,
                    'site_key' => '',
                    'secret_key' => '',
                ]),
                'updated_at' => now(),
            ]
        );

        DB::table('business_settings')->updateOrInsert(
            ['type' => 'pagination_limit'],
            [
                'value' => '10',
                'updated_at' => now(),
            ]
        );

        DB::table('business_settings')->updateOrInsert(
            ['type' => 'pnc_language'],
            [
                'value' => json_encode(['en']),
                'updated_at' => now(),
            ]
        );

        DB::table('business_settings')->updateOrInsert(
            ['type' => 'system_default_currency'],
            [
                'value' => '2',
            ]
        );

        DB::table('business_settings')->updateOrInsert(
            ['type' => 'digital_product'],
            [
                'value' => '1',
            ]
        );
        DB::table('business_settings')->updateOrInsert(
            ['type' => 'product_brand'],
            [
                'value' => '1',
            ]
        );
        DB::table('business_settings')->updateOrInsert(
            [
                'type' => 'order_pending_message',
            ],
            [
                'value' => json_encode([
                    'status' => '1',
                    'message' => 'order pen message',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

    }
}
