<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_services')) {
            Schema::create('order_services', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('service_catalog_id')->constrained('service_catalogs')->cascadeOnDelete();
                $table->string('service_name');
                $table->unsignedBigInteger('price')->default(0);
                $table->unsignedInteger('estimated_duration_minutes')->default(60);
                $table->timestamps();

                $table->unique(['order_id', 'service_catalog_id'], 'order_services_unique');
            });
        }

        if (!Schema::hasColumn('orders', 'parent_order_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('parent_order_id')
                    ->nullable()
                    ->after('nurse_id')
                    ->constrained('orders')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'parent_order_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('parent_order_id');
            });
        }

        Schema::dropIfExists('order_services');
    }
};
