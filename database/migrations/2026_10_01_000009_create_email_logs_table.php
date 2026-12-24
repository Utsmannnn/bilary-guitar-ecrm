<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('recipient_email', 120);
            $table->string('subject', 150);
            $table->enum('event_type', ['welcome', 'order', 'ticket', 'tier_up', 'promo']);
            $table->enum('status', ['sent', 'failed'])->default('sent');
            $table->timestamp('sent_at')->useCurrent();
            $table->index(['event_type', 'sent_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};
