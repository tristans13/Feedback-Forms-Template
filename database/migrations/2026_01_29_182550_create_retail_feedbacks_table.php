<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRetailFeedbacksTable extends Migration
{
    public function up()
    {
        Schema::create('retail_feedbacks', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Foreign keys
            $table->foreignId('service_point_id')->constrained()->cascadeOnDelete();
            $table->foreignId('qr_code_id')->nullable()->constrained('qr_codes')->nullOnDelete();

            // Ticket
            $table->string('ticket_code', 20)->unique();

            // Customer info
            $table->string('customer_name')->nullable(); 
            $table->date('visit_date'); 
            $table->string('sex', 10);
            $table->unsignedTinyInteger('age');
            $table->string('region');
            $table->string('customer_type');
            $table->string('store_department');

            // Ratings & content
            $table->json('answers')->nullable();
            $table->json('tags')->nullable();
            $table->integer('rating')->nullable(); 
            $table->text('comments')->nullable();
            $table->text('system_comment')->nullable();

            // Impact / admin tracking
            $table->boolean('is_impactful')->default(false);
            $table->timestamp('acknowledged_at')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('impact_notes')->nullable();

            // Status
            $table->enum('status', ['pending', 'read', 'replied', 'resolved', 'reopened', 'spam'])->default('pending');

            // Offline submission / anti-spam
            $table->timestamp('client_timestamp')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('session_hash', 64)->nullable();

            $table->timestamps();

            $table->index(['service_point_id', 'created_at'], 'idx_rfb_sp_date');
            $table->index('ticket_code', 'idx_rfb_ticket');
        });
    }

    public function down()
    {
        Schema::dropIfExists('retail_feedbacks');
    }
}
