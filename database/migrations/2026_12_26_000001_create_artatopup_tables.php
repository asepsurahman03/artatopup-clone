<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image');
            $table->string('target_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('sub_name')->default('Diamonds');
            $table->string('slug')->unique();
            $table->string('thumbnail');
            $table->string('banner')->nullable();
            $table->string('guide_image')->nullable();
            $table->string('app_icon')->nullable();
            $table->text('description')->nullable();
            $table->longText('seo_content')->nullable();
            $table->json('input_config')->nullable();
            $table->string('info_form')->nullable();
            $table->boolean('check_id_enabled')->default(false);
            $table->json('popup_notice')->nullable();
            $table->json('service_badges')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->integer('popular_order')->default(99);
            $table->boolean('is_new_release')->default(false);
            $table->integer('new_release_order')->default(99);
            $table->decimal('rating_avg', 3, 1)->default(5.0);
            $table->integer('rating_count')->default(1250);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_group_id')->constrained()->cascadeOnDelete();
            $table->string('pid')->unique();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->bigInteger('price_member');
            $table->bigInteger('price_silver');
            $table->bigInteger('price_gold');
            $table->bigInteger('price_pro');
            $table->bigInteger('original_price')->nullable();
            $table->boolean('is_flash_sale')->default(false);
            $table->integer('flash_sale_stock')->nullable();
            $table->integer('flash_sale_sold')->default(0);
            $table->integer('reward_points')->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('group_name');
            $table->string('code')->unique();
            $table->string('name');
            $table->string('logo');
            $table->decimal('fee_percent', 5, 2)->default(0);
            $table->bigInteger('fee_flat')->default(0);
            $table->bigInteger('min_amount')->default(0);
            $table->string('info')->default('Dicek Otomatis');
            $table->boolean('is_maintenance')->default(false);
            $table->boolean('requires_login')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('discount_type')->default('percent'); // percent, flat
            $table->integer('discount_value');
            $table->bigInteger('max_discount')->nullable();
            $table->bigInteger('min_purchase')->default(0);
            $table->integer('quota')->default(100);
            $table->integer('used_count')->default(0);
            $table->boolean('is_public')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_method_id')->constrained()->cascadeOnDelete();
            $table->string('promo_code')->nullable();
            $table->string('target_user_id');
            $table->string('target_zone_id')->nullable();
            $table->string('target_nickname')->nullable();
            $table->text('target_notes')->nullable();
            $table->string('whatsapp');
            $table->bigInteger('price');
            $table->bigInteger('fee')->default(0);
            $table->bigInteger('discount')->default(0);
            $table->integer('unique_code')->default(0);
            $table->bigInteger('total_amount');
            $table->string('payment_reference')->nullable();
            $table->string('sn')->nullable();
            $table->string('status')->default('pending'); // pending, paid, processing, success, cancelled
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('masked_phone');
            $table->string('product_name');
            $table->tinyInteger('rating')->default(5);
            $table->text('comment')->nullable();
            $table->string('avatar')->default('https://is3.cloudhost.id/nextopupcdn/p/1694875834.gif');
            $table->string('reviewed_label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_groups');
        Schema::dropIfExists('games');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('sliders');
        Schema::dropIfExists('site_settings');
    }
};
