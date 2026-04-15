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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->dateTime('date_time');
            $table->enum('status', ['requested', 'scheduled', 'confirmed', 'attended', 'missed', 'negotiating'])->default('requested');
            $table->text('notes')->nullable();
            $table->string('confirmation_token', 64)->nullable()->unique();
            $table->timestamp('confirmed_at')->nullable();
            $table->string('payment_link')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('reminder_sent')->default(false);
            $table->boolean('confirmation_sent')->default(false);
            $table->timestamp('confirmation_last_sent_at')->nullable();
            $table->unsignedSmallInteger('confirmation_attempts')->default(0);
            $table->timestamp('pre_consultation_sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
