<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('product_url', 2048)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('price_cents')->nullable();
            $table->string('priority', 12);
            $table->string('occasion', 12);
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table): void {
            $table->foreignId('wish_id')->primary()->constrained()->cascadeOnDelete();
            $table->foreignId('reserved_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('wishes');
    }
};
