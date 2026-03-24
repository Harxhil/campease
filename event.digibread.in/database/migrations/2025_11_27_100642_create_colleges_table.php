<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colleges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('logo')->nullable();
            $table->string('contact_email');
            $table->string('contact_phone', 20);
            $table->text('address')->nullable();
            $table->foreignId('admin_user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('commission_percentage', 5, 2)->default(3.00);
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamp('subscription_expires_at')->nullable();
            $table->timestamps();
            
            $table->index('admin_user_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colleges');
    }
};