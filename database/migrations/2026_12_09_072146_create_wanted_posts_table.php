<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wanted_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('material_name', 150);
            $table->text('description')->nullable();

            $table->decimal('quantity', 10, 2);
            $table->string('unit', 30);

            $table->text('location');

            // active, fulfilled, closed
            $table->string('status', 30)->default('active');

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wanted_posts');
    }
};