<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_items', function (Blueprint $table) {
            $table->decimal('rental_price', 10, 2)->default(0)->after('capacity');
            $table->boolean('is_purchasable')->default(false)->after('rental_price');
            $table->decimal('purchase_price', 10, 2)->nullable()->after('is_purchasable');
            $table->unsignedInteger('stock_quantity')->default(0)->after('purchase_price');
            $table->boolean('is_installable')->default(true)->after('stock_quantity');
            $table->decimal('installation_price', 10, 2)->default(0)->after('is_installable');
        });

        Schema::table('rental_requests', function (Blueprint $table) {
            $table->string('request_type', 20)->default('rental')->after('equipment_item_id'); // rental | purchase
            $table->boolean('needs_installation')->default(false)->after('request_type');
            $table->string('installation_address', 255)->nullable()->after('needs_installation');
            $table->decimal('total_price', 10, 2)->default(0)->after('installation_address');
        });
    }

    public function down(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            $table->dropColumn([
                'request_type',
                'needs_installation',
                'installation_address',
                'total_price',
            ]);
        });

        Schema::table('equipment_items', function (Blueprint $table) {
            $table->dropColumn([
                'rental_price',
                'is_purchasable',
                'purchase_price',
                'stock_quantity',
                'is_installable',
                'installation_price',
            ]);
        });
    }
};