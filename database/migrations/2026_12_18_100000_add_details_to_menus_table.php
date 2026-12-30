<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('unit', 30)->default('porsi')->after('price');
            $table->enum('price_type', ['fixed', 'flexible'])->default('fixed')->after('unit');
            $table->string('photo')->nullable()->after('description');
            $table->boolean('is_featured')->default(false)->after('is_available');
            $table->unsignedInteger('sort_order')->default(0)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['unit', 'price_type', 'photo', 'is_featured', 'sort_order']);
        });
    }
};
