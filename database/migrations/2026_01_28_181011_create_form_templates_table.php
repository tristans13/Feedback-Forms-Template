<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormTemplatesTable extends Migration
{
    public function up()
    {
        Schema::create('form_templates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('organization_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('questions');
            $table->json('available_tags')->nullable();
            $table->boolean('is_preset')->default(false);
            $table->enum('category', ['government','restaurant','school','healthcare','general'])->nullable();
            $table->boolean('arta_compliant')->default(false);
            $table->timestamps();

            $table->index('organization_id', 'idx_template_org');
        });
    }

    public function down()
    {
        Schema::dropIfExists('form_templates');
    }
}
