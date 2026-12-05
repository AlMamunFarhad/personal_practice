<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->bigIncrements('id');

            $table->string('added_by', 191)->nullable();
            $table->bigInteger('user_id')->nullable();

            $table->string('name', 80)->nullable();
            $table->string('slug', 120)->nullable();

            $table->string('product_type', 20)->default('physical');

            $table->string('category_ids', 80)->nullable();
            $table->string('category_id', 191)->nullable();
            $table->string('sub_category_id', 191)->nullable();
            $table->string('sub_sub_category_id', 191)->nullable();

            $table->bigInteger('brand_id')->nullable();

            $table->string('unit', 191)->nullable();

            $table->integer('min_qty')->default(1);
            $table->boolean('refundable')->default(1);

            $table->string('digital_product_type', 30)->nullable();
            $table->string('digital_file_ready', 191)->nullable();

            $table->longText('images');

            $table->text('color_image');

            $table->string('thumbnail', 255)->nullable();
            $table->string('featured', 255)->nullable();
            $table->string('flash_deal', 255)->nullable();

            $table->string('video_provider', 30)->nullable();
            $table->string('video_url', 150)->nullable();

            $table->string('colors', 150)->nullable();

            $table->boolean('variant_product')->default(0);

            $table->string('attributes', 255)->nullable();

            $table->text('choice_options')->nullable();
            $table->text('variation')->nullable();

            $table->boolean('published')->default(0);

            $table->double('unit_price')->default(0);
            $table->double('purchase_price')->default(0);

            $table->string('tax', 191)->default('0.00');
            $table->string('tax_type', 80)->nullable();
            $table->string('tax_model', 20)->default('exclude');

            $table->string('discount', 191)->default('0.00');
            $table->string('discount_type', 80)->nullable();

            $table->integer('current_stock')->nullable();

            $table->integer('minimum_order_qty')->default(1);

            $table->text('details')->nullable();
            $table->text('key_features')->nullable();

            $table->boolean('free_shipping')->default(0);

            $table->string('attachment', 191)->nullable();

            $table->timestamps();

            $table->boolean('status')->default(1);
            $table->boolean('featured_status')->default(1);

            $table->string('meta_title', 191)->nullable();
            $table->string('meta_description', 191)->nullable();
            $table->string('meta_image', 191)->nullable();

            $table->boolean('request_status')->default(0);

            $table->string('denied_note', 191)->nullable();

            $table->double('shipping_cost', 8, 2)->nullable();

            $table->boolean('multiply_qty')->nullable();

            $table->double('temp_shipping_cost', 8, 2)->nullable();

            $table->boolean('is_shipping_cost_updated')->nullable();

            $table->string('code', 191)->nullable();
            $table->string('loyalty_point', 191)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
