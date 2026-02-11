<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Purchase\Contracts\PurchaseOrder as PurchaseOrderContract;

class PurchaseOrder extends Model implements PurchaseOrderContract
{
    protected $fillable = [
        'increment_id',
        'name',
        'description',
        'priority',
        'origin',
        'supplier_reference',
        'state',
        'invoice_status',
        'receipt_status',
        'sub_total',
        'tax_amount',
        'discount_amount',
        'grand_total',
        'currency_rate',
        'invoice_count',
        'ordered_at',
        'approved_at',
        'expected_delivery_date',
        'effective_date',
        'payment_terms',
        'delivery_terms',
        'terms_conditions',
        'is_active',
        'requisition_id',
        'group_id',
        'supplier_id',
        'currency_id',
        'user_id',
        'creator_id',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'approved_at' => 'datetime',
        'expected_delivery_date' => 'datetime',
        'effective_date' => 'datetime',
        'is_active' => 'boolean',
        'sub_total' => 'decimal:4',
        'tax_amount' => 'decimal:4',
        'discount_amount' => 'decimal:4',
        'grand_total' => 'decimal:4',
        'currency_rate' => 'decimal:6',
    ];

    /**
     * Relationships
     */
    public function supplier()
    {
        return $this->belongsTo(\Webkul\Supplier\Models\SupplierProxy::modelClass());
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItemProxy::modelClass());
    }

    public function addresses()
    {
        return $this->hasMany(PurchaseOrderAddressProxy::modelClass());
    }

    public function comments()
    {
        return $this->hasMany(PurchaseOrderCommentProxy::modelClass());
    }

    public function currency()
    {
        return $this->belongsTo(\Webkul\Core\Models\CurrencyProxy::modelClass());
    }

    public function requisition()
    {
        return $this->belongsTo(PurchaseRequisitionProxy::modelClass());
    }

    public function creator()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'creator_id');
    }

    public function user()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'user_id');
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->increment_id)) {
                $order->increment_id = 'PO-' . date('Y') . '-' . str_pad(
                    static::whereYear('created_at', date('Y'))->count() + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }
            if (empty($order->ordered_at)) {
                $order->ordered_at = now();
            }
        });
    }

    /**
     * Scopes
     */
    public function scopeDraft($query)
    {
        return $query->where('state', 'draft');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('state', 'confirmed');
    }
}