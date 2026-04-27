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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('model_name');
            $table->integer('year'); //  سنه الصنع 
            $table->string('color'); // لون السياره
            $table->decimal('price',12,2); //  (دبل او فلوت  , ، ريال ، decimal ديسيمال) الاعداد العشريه 
            // الدبل او الفلوت << اذا كان ما راح يستعمل في عمليه حسابيه
            //   ديسيمال   << يستعمل في عمليه حسابيه +دقه متناهيه الى 12 صفر يعني المنازل العشره 12 والدقه 12 خانه decimal
            // ريال  >> 
            $table->integer('mileage'); // كيلوممتر 
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
