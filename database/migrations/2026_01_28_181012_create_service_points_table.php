<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicePointsTable extends Migration
{
    public function up()
    {
        Schema::create('service_points', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('service_points')->nullOnDelete();
            $table->enum('type', ['department', 'counter', 'employee'])->default('counter');
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('ticket_prefix', 10)->default('REG');
            $table->boolean('allows_feedback')->default(true);
            $table->boolean('allows_transactions')->default(false);
            $table->foreignId('form_template_id')->nullable()->constrained('form_templates')->nullOnDelete();
            $table->json('custom_questions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('branch_id', 'idx_sp_branch');
            $table->index(['branch_id','type'], 'idx_sp_branch_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_points');
    }
}
