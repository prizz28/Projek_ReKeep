<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barter_transactions', function (Blueprint $table) {
            $table->id();

            // User yang mengirim penawaran
            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // User yang menerima penawaran
            $table->foreignId('receiver_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Material yang diminta
            $table->foreignId('requested_material_id')
                ->constrained('materials')
                ->cascadeOnDelete();

            // Material milik pengirim yang ditawarkan
            $table->foreignId('offered_material_id')
                ->constrained('materials')
                ->cascadeOnDelete();

            // pending, accepted, rejected, cancelled, completed
            $table->string('status', 30)->default('pending');

            $table->text('message')->nullable();

            $table->timestamps();

            $table->index(['sender_id', 'status']);
            $table->index(['receiver_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barter_transactions');
    }
};