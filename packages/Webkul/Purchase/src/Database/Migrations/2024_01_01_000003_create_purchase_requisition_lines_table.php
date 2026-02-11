<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requisition_lines', function (Blueprint $table) {
            $table->increments('id');
            $table->decimal('qty', 15, 4)->default(0);
            $table->decimal('price_unit', 15, 4)->default(0);
            
            $table->unsignedInteger('requisition_id');
            $table->foreign('requisition_id')->references('id')->on('purchase_requisitions')->onDelete('cascade');
            
            $table->unsignedInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('restrict');
            
            $table->string('product_sku')->nullable();
            
            $table->unsignedInteger('creator_id')->nullable();
            $table->foreign('creator_id')->references('id')->on('admins')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requisition_lines');
    }
};