<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('vendor_applications')->onDelete('cascade');
            $table->string('document_type');
            $table->string('file_path');
            $table->string('original_name');
            $table->integer('file_size');
            $table->enum('verified_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            $table->index('application_id');
            $table->index('verified_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};