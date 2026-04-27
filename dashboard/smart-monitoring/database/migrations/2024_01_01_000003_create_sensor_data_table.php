<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plant_id')->constrained()->onDelete('cascade');
            $table->float('soil_moisture');
            $table->float('temperature');
            $table->float('humidity');
            $table->float('light_intensity');
            $table->enum('plant_status', ['healthy', 'water_stress', 'nutrient_stress', 'temperature_stress'])->default('healthy');
            $table->enum('classification_method', ['ml_model', 'rule_based'])->default('rule_based');
            $table->float('confidence_score')->nullable();
            $table->timestamps();
            
            $table->index(['plant_id', 'created_at']);
            $table->index('plant_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_data');
    }
};
