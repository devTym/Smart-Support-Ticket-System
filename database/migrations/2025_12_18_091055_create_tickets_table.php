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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('status')->default(\App\Enums\TicketStatus::OPEN);
            $table->string('category')->nullable();
            $table->string('sentiment')->nullable();
            $table->text('suggested_reply')->nullable();
            $table->string('urgency')->nullable();
            $table->string('ai_status')->default(\App\Enums\TicketAiStatus::PENDING);
            $table->text('ai_error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
