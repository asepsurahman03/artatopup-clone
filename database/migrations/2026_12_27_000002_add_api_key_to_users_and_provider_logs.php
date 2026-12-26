<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('api_key', 80)->nullable()->unique()->after('points');
            $table->string('api_whitelist_ip')->nullable()->after('api_key');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('provider_ref')->nullable()->after('sn');
            $table->text('provider_response')->nullable()->after('provider_ref');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['api_key', 'api_whitelist_ip']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['provider_ref', 'provider_response']);
        });
    }
};
