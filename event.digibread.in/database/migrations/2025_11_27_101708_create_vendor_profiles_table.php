<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->string('gst_number')->nullable();
            $table->string('business_type');
            $table->text('address');
            $table->string('city');
            $table->string('state');
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            $table->unique('user_id');
            $table->index('business_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_profiles');
    }
};