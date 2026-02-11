<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->string('increment_id')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('priority')->default('normal');
            $table->string('origin')->nullable();
            $table->string('supplier_reference')->nullable();
            $table->string('state')->default('draft');
            $table->string('invoice_status')->default('no');
            $table->string('receipt_status')->default('no');
            
            // Amount fields
            $table->decimal('sub_total', 15, 4)->default(0);
            $table->decimal('tax_amount', 15, 4)->default(0);
            $table->decimal('discount_amount', 15, 4)->default(0);
            $table->decimal('grand_total', 15, 4)->default(0);
            $table->decimal('currency_rate', 15, 6)->default(1);
            
            $table->integer('invoice_count')->default(0);
            
            // Dates
            $table->datetime('ordered_at');
            $table->datetime('approved_at')->nullable();
            $table->datetime('expected_delivery_date')->nullable();
            $table->datetime('effective_date')->nullable();
            
            // Terms
            $table->string('payment_terms')->nullable();
            $table->string('delivery_terms')->nullable();
            $table->text('terms_conditions')->nullable();
            
            // Flags
            $table->boolean('is_active')->default(1);
            
            // Foreign Keys
            $table->unsignedInteger('requisition_id')->nullable();
            $table->foreign('requisition_id')->references('id')->on('purchase_requisitions')->onDelete('set null');
            
            $table->unsignedInteger('group_id')->nullable();
            $table->foreign('group_id')->references('id')->on('purchase_order_groups')->onDelete('set null');
            
            $table->unsignedInteger('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('restrict');
            
            $table->unsignedInteger('currency_id');
            $table->foreign('currency_id')->references('id')->on('currencies')->onDelete('restrict');
            
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('admins')->onDelete('set null');
            
            $table->unsignedInteger('creator_id')->nullable();
            $table->foreign('creator_id')->references('id')->on('admins')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index(['increment_id', 'state', 'ordered_at']);
            $table->index(['supplier_id', 'state']);
            $table->index('ordered_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};