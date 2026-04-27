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
        Schema::table('cars', function (Blueprint $table) {
            //
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
             // onDelete('cascade') طالما ان الحقل ينتمي جدول البراند 
             // اذا لو حذفت سجل من هذا السجلات الموجودة رح تنحذف كل السجيلات المرتبطه 
             // constrained('brands') يعني مرتبط بجدول البراند
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            //

        });
    }
};
