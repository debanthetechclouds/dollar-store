<?php

namespace Webkul\Supplier\Providers;

use Konekt\Concord\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
          \Webkul\Supplier\Models\Supplier::class,
        \Webkul\Supplier\Models\SupplierContact::class,
        \Webkul\Supplier\Models\SupplierBankAccount::class,
    ];
}