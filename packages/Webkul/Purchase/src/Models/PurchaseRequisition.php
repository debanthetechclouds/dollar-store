<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Webkul\Purchase\Contracts\PurchaseRequisition as PurchaseRequisitionContract;

class PurchaseRequisition extends Model implements PurchaseRequisitionContract
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'state',
        'reference',
        'starts_at',
        'ends_at',
        'description',
        'currency_id',
        'supplier_id',
        'user_id',
        'creator_id',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    /**
     * Relationships
     */
    public function lines()
    {
        return $this->hasMany(PurchaseRequisitionLineProxy::modelClass());
    }

    public function supplier()
    {
        return $this->belongsTo(\Webkul\Supplier\Models\SupplierProxy::modelClass());
    }

    public function currency()
    {
        return $this->belongsTo(\Webkul\Core\Models\CurrencyProxy::modelClass());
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
     * Scopes
     */
    public function scopeDraft($query)
    {
        return $query->where('state', 'draft');
    }

    public function scopeApproved($query)
    {
        return $query->where('state', 'approved');
    }
}