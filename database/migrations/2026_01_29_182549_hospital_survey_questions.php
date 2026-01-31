<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospital_survey_questions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20);
            $table->string('label');
            $table->enum('group', ['CC','SQD']); 
            $table->integer('sort_order')->default(0);
            $table->json('options')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_survey_questions');  
    }
};
