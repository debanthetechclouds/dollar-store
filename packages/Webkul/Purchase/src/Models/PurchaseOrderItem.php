<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Purchase\Contracts\PurchaseOrderItem as PurchaseOrderItemContract;

class PurchaseOrderItem extends Model implements PurchaseOrderItemContract
{
    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'type',
        'sku',
        'name',
        'description',
        'sort_order',
        'qty_ordered',
        'qty_received',
        'qty_invoiced',
        'qty_canceled',
        'price',
        'discount_percent',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total',
        'expected_delivery_at',
        'creator_id',
    ];

    protected $casts = [
        'qty_ordered' => 'decimal:4',
        'qty_received' => 'decimal:4',
        'qty_invoiced' => 'decimal:4',
        'qty_canceled' => 'decimal:4',
        'price' => 'decimal:4',
        'discount_percent' => 'decimal:4',
        'discount_amount' => 'decimal:4',
        'tax_percent' => 'decimal:4',
        'tax_amount' => 'decimal:4',
        'total' => 'decimal:4',
        'expected_delivery_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrderProxy::modelClass());
    }

    public function product()
    {
        return $this->belongsTo(\Webkul\Product\Models\ProductProxy::modelClass());
    }

    public function creator()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'creator_id');
    }
}