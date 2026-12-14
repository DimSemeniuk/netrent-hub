<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            $table->dateTime('rent_starts_at')->nullable()->after('request_type');
            $table->dateTime('rent_ends_at')->nullable()->after('rent_starts_at');
        });
    }

    public function down(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            $table->dropColumn([
                'rent_starts_at',
                'rent_ends_at',
            ]);
        });
    }
};