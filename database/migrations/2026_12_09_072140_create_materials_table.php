<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->decimal('quantity', 10, 2);
            $table->string('unit', 30);

            $table->string('condition', 30);
            $table->text('location');

            // free, barter, paid
            $table->string('method', 20);

            $table->decimal('price', 12, 2)->nullable();
            $table->text('barter_description')->nullable();

            // available, reserved, completed
            $table->string('status', 30)->default('available');

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index('name');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};