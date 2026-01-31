<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQrCodesTable extends Migration
{
    public function up()
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('service_point_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20)->unique();
            $table->string('qr_image_path')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('warning_sent_at')->nullable();
            $table->integer('scan_count')->default(0);
            $table->timestamp('last_scanned_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('code', 'idx_qr_code');
            $table->index('service_point_id', 'idx_qr_sp');
        });
    }

    public function down()
    {
        Schema::dropIfExists('qr_codes');
    }
}
