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
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('blood_type', 2);
            $table->string('rhesus', 1);
            $table->string('contact_phone', 30);
            $table->string('city');
            $table->string('availability', 20)->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('blood_type');
            $table->index('rhesus');
            $table->index('city');
            $table->index('availability');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
