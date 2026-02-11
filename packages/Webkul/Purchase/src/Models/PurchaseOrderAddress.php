<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Purchase\Contracts\PurchaseOrderAddress as PurchaseOrderAddressContract;

class PurchaseOrderAddress extends Model implements PurchaseOrderAddressContract
{
    protected $fillable = [
        'purchase_order_id',
        'address_type',
        'company_name',
        'first_name',
        'last_name',
        'address1',
        'address2',
        'city',
        'state',
        'postcode',
        'country',
        'phone',
        'email',
    ];

    /**
     * Relationships
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrderProxy::modelClass());
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}