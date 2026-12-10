<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->updateOrInsert(
            [
                'order_group_id' => 'ORDER-GROUP-001',
            ],
            [
                'customer_id' => '10001',
                'is_guest' => 0,
                'customer_type' => 'customer',
                'payment_status' => 'paid',
                'order_status' => 'pending',
                'payment_method' => 'cash_on_delivery',
                'transaction_ref' => null,
                'payment_by' => 'customer',
                'payment_note' => null,
                'order_amount' => 2500.00,
                'admin_commission' => 125.00,
                'is_pause' => '0',
                'cause' => null,
                'shipping_address' => 'Dhaka, Bangladesh',
                'discount_amount' => 100.00,
                'discount_type' => 'amount',
                'coupon_code' => 'WELCOME100',
                'coupon_discount_bearer' => 'inhouse',
                'shipping_responsibility' => 'seller',
                'shipping_method_id' => 1,
                'shipping_cost' => 60.00,
                'is_shipping_free' => 0,
                'verification_code' => '123456',
                'verification_status' => 1,
                'seller_id' => null,
                'seller_is' => 'admin',
                'shipping_address_data' => null,
                'delivery_man_id' => null,
                'deliveryman_charge' => 0,
                'expected_delivery_date' => '2026-12-15',
                'order_note' => 'Please deliver carefully.',
                'billing_address' => null,
                'billing_address_data' => null,
                'order_type' => 'default_type',
                'extra_discount' => 0.00,
                'extra_discount_type' => null,
                'free_delivery_bearer' => null,
                'checked' => 0,
                'shipping_type' => 'order_wise',
                'delivery_type' => 'self_delivery',
                'delivery_service_name' => null,
                'third_party_delivery_tracking_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
