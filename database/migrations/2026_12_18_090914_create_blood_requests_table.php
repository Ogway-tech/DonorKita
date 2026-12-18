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
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('patient_name');
            $table->string('blood_type', 2);
            $table->string('rhesus', 1);
            $table->unsignedSmallInteger('bags_needed');
            $table->string('hospital_name');
            $table->string('hospital_address')->nullable();
            $table->dateTime('deadline');
            $table->string('urgency', 20)->default('normal');
            $table->string('contact_name');
            $table->string('contact_phone', 30);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('needed');
            $table->timestamps();

            $table->index('blood_type');
            $table->index('rhesus');
            $table->index('status');
            $table->index('urgency');
            $table->index('deadline');
            $table->index(['status', 'deadline']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
