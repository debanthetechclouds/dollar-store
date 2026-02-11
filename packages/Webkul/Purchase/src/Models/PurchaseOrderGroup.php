<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Purchase\Contracts\PurchaseOrderGroup as PurchaseOrderGroupContract;

class PurchaseOrderGroup extends Model implements PurchaseOrderGroupContract
{
    protected $fillable = [
        'name',
        'description',
        'creator_id',
    ];

    /**
     * Relationships
     */
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrderProxy::modelClass(), 'group_id');
    }

    public function creator()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'creator_id');
    }
}