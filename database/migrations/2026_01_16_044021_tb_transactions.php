<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Migration: create_transactions_table
    public function up(): void
    {
        // A. Pendaftaran Pasien (Antrian)
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('patient_id')->constrained('patients');
            $table->foreignId('doctor_id')->constrained('doctors');
            $table->date('date');
            $table->text('complaint');
            $table->enum('status', ['waiting', 'processed', 'done'])->default('waiting');
            $table->timestamps();
        });

        // B. Rekam Medis (Hasil Diagnosa)
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('registrations')->onDelete('cascade');
            $table->text('diagnosis');
            $table->text('action')->nullable();
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->timestamps();
        });

        // C. Detail Obat
        Schema::create('medical_record_medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medical_record_id')->constrained('medical_records')->onDelete('cascade');
            $table->foreignId('medicine_id')->constrained('medicines');
            $table->integer('qty');
            $table->decimal('price_at_transaction', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('medical_record_medicines');
    }
};
