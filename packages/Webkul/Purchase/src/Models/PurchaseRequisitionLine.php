<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Purchase\Contracts\PurchaseRequisitionLine as PurchaseRequisitionLineContract;

class PurchaseRequisitionLine extends Model implements PurchaseRequisitionLineContract
{
    protected $fillable = [
        'requisition_id',
        'product_id',
        'product_sku',
        'qty',
        'price_unit',
        'creator_id',
    ];

    protected $casts = [
        'qty' => 'decimal:4',
        'price_unit' => 'decimal:4',
    ];

    /**
     * Relationships
     */
    public function requisition()
    {
        return $this->belongsTo(PurchaseRequisitionProxy::modelClass());
    }

    public function product()
    {
        return $this->belongsTo(\Webkul\Product\Models\ProductProxy::modelClass());
    }

    public function creator()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'creator_id');
    }

    /**
     * Calculate line total
     */
    public function getTotalAttribute()
    {
        return $this->qty * $this->price_unit;
    }
}