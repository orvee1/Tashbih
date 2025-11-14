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
        Schema::create('tasbih_duas', function (Blueprint $table) {
            $table->id();
            $table->integer('tasbih_category_id');

            $table->string('title_dua');
            $table->unsignedInteger('target_count')->default(0);
            $table->text('fajilot')->nullable();
            $table->text('arabic_dua');
            $table->text('bangla_translation')->nullable();
            $table->string('reference')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasbih_duas');
    }
};
