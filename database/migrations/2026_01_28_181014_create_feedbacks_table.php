<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbacksTable extends Migration
{
    public function up()
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('service_point_id')->constrained()->cascadeOnDelete();
            $table->foreignId('qr_code_id')->nullable()->constrained('qr_codes')->nullOnDelete();
            $table->string('ticket_code', 20)->unique();

            // Optional client info
            $table->string('client_name')->nullable();
            $table->date('client_date')->nullable();
            $table->string('client_sex', 10)->nullable();
            $table->unsignedTinyInteger('client_age')->nullable();
            $table->string('client_region')->nullable();
            $table->string('service_availed')->nullable();


            // Ratings & Content
            $table->integer('rating')->nullable();
            $table->json('answers')->nullable();
            $table->json('tags')->nullable();

            // For the government office (ARTA feedback)
            $table->text('comment')->nullable();

            // For ScanServe (system feedback)
            $table->text('system_comment')->nullable();

            // Impact Feature
            $table->boolean('is_impactful')->default(false);
            $table->timestamp('acknowledged_at')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('impact_notes')->nullable();

            // Status
            $table->enum('status', ['pending', 'read', 'replied', 'resolved', 'reopened', 'spam'])->default('pending');

            // Offline Submission
            $table->timestamp('client_timestamp')->nullable();

            // Anti-spam
            $table->string('ip_address', 45)->nullable();
            $table->string('session_hash', 64)->nullable();

            $table->timestamps();

            $table->index(['service_point_id', 'created_at'], 'idx_fb_sp_date');
            $table->index('ticket_code', 'idx_fb_ticket');
        });
    }

    public function down()
    {
        Schema::dropIfExists('feedbacks');
    }
}
