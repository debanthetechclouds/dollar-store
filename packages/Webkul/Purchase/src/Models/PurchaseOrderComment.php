<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Purchase\Contracts\PurchaseOrderComment as PurchaseOrderCommentContract;

class PurchaseOrderComment extends Model implements PurchaseOrderCommentContract
{
    protected $fillable = [
        'purchase_order_id',
        'comment',
        'is_customer_notified',
        'is_visible_on_front',
        'creator_id',
    ];

    protected $casts = [
        'is_customer_notified' => 'boolean',
        'is_visible_on_front' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrderProxy::modelClass());
    }

    public function creator()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'creator_id');
    }
}