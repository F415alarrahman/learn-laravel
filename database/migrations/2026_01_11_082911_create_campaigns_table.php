<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id('id_campaign');

            $table->unsignedBigInteger('user_id'); // creator
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();

            $table->bigInteger('target_donasi')->default(0);
            $table->bigInteger('terkumpul')->default(0);

            $table->date('tanggal_kejadian')->nullable();
            $table->string('lokasi', 255)->nullable(); // contoh: Desa/Kec/Kab

            // status verifikasi AI (nanti)
            $table->string('risk_level', 20)->default('UNVERIFIED'); // LOW/MEDIUM/HIGH/UNVERIFIED
            $table->integer('risk_score')->default(0);
            $table->text('risk_reasons')->nullable(); // simpan JSON string alasan (simple)

            $table->string('thumbnail')->nullable(); // path foto utama
            $table->string('status', 20)->default('DRAFT'); // DRAFT/PUBLISHED/REJECTED

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index('user_id');
            $table->index('status');

            // optional FK (kalau kamu mau strict)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
