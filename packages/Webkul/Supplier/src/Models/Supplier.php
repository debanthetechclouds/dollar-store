<?php

namespace Webkul\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Webkul\Supplier\Contracts\Supplier as SupplierContract;

class Supplier extends Model implements SupplierContract
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'mobile',
        'website',
        'tax_id',
        'company_registry',
        'description',
        'address1',
        'address2',
        'city',
        'state',
        'postcode',
        'country',
        'payment_terms',
        'credit_days',
        'credit_limit',
        'is_active',
        'creator_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'credit_limit' => 'decimal:4',
        'credit_days' => 'integer',
    ];

    /**
     * Relationships
     */
    public function contacts()
    {
        return $this->hasMany(SupplierContact::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(SupplierBankAccount::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(\Webkul\Purchase\Models\PurchaseOrder::class);
    }

    public function creator()
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'creator_id');
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($supplier) {
            if (empty($supplier->code)) {
                $supplier->code = 'SUP-' . str_pad(static::max('id') + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Scope for active suppliers
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}