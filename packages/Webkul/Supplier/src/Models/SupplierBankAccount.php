<?php

namespace Webkul\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\Supplier\Contracts\SupplierBankAccount as SupplierBankAccountContract;

class SupplierBankAccount extends Model implements SupplierBankAccountContract
{
    protected $fillable = [
        'supplier_id',
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'swift_code',
        'branch',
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