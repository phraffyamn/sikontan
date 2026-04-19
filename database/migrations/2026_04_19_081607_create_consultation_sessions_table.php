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
        Schema::create('consultation_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('consultant_id')->nullable()->constrained('consultants')->nullOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('consultation_packages')->nullOnDelete();
            $table->string('topic');
            $table->enum('status', ['waiting', 'active', 'completed', 'cancelled', 'expired'])->default('waiting');
            $table->string('payment_status')->default('unpaid'); // unpaid, paid, refunded
            $table->string('payment_token')->nullable();
            $table->string('payment_method')->nullable();
            $table->integer('duration_minutes')->default(0);
            $table->integer('price_paid')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->integer('rating')->nullable();
            $table->text('review')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_sessions');
    }
};
