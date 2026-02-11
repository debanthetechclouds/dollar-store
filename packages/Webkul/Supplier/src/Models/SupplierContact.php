<?php

namespace Webkul\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Supplier\Contracts\SupplierContact as SupplierContactContract;

class SupplierContact extends Model implements SupplierContactContract
{
    protected $fillable = [
        'supplier_id',
        'name',
        'designation',
        'email',
        'phone',
        'mobile',
        'is_primary',
        'is_active',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function supplier()
    {
        return $this->belongsTo(SupplierProxy::modelClass());
    }
}