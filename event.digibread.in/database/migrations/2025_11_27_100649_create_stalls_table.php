<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stalls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained('stall_categories')->onDelete('cascade');
            $table->string('position');
            $table->integer('row');
            $table->integer('column');
            $table->enum('status', ['available', 'booked', 'blocked'])->default('available');
            $table->timestamps();
            
            $table->index('event_id');
            $table->index('status');
            $table->unique(['event_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stalls');
    }
};