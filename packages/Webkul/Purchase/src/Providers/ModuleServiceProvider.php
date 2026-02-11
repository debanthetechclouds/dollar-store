<?php

namespace Webkul\Purchase\Providers;

use Konekt\Concord\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Webkul\Purchase\Models\PurchaseOrder::class,
        \Webkul\Purchase\Models\PurchaseOrderItem::class,
        \Webkul\Purchase\Models\PurchaseOrderAddress::class,
        \Webkul\Purchase\Models\PurchaseOrderComment::class,
        \Webkul\Purchase\Models\PurchaseRequisition::class,
        \Webkul\Purchase\Models\PurchaseRequisitionLine::class,
        \Webkul\Purchase\Models\PurchaseOrderGroup::class,
    ];
}