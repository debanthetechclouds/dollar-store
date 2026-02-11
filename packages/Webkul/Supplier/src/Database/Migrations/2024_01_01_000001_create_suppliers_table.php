<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('website')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('company_registry')->nullable();
            $table->text('description')->nullable();
            
            // Address
            $table->string('address1')->nullable();
            $table->string('address2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postcode')->nullable();
            $table->string('country')->nullable();
            
            // Payment terms
            $table->string('payment_terms')->nullable();
            $table->integer('credit_days')->default(0);
            $table->decimal('credit_limit', 15, 4)->default(0);
            
            // Status
            $table->boolean('is_active')->default(1);
            
            // Foreign key - FIXED
            $table->unsignedInteger('creator_id')->nullable();
            $table->foreign('creator_id')->references('id')->on('admins')->onDelete('set null');
            
            $table->softDeletes();
            $table->timestamps();
            
            $table->index(['code', 'name', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};