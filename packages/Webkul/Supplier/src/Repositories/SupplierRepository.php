<?php

namespace Webkul\Supplier\Repositories;

use Webkul\Core\Eloquent\Repository;

class SupplierRepository extends Repository
{
    /**
     * Specify Model class name
     */
    function model()
    {
        return 'Webkul\Supplier\Contracts\Supplier';
    }

    /**
     * Get active suppliers
     */
    public function getActiveSuppliers()
    {
        return $this->findWhere(['is_active' => 1]);
    }
}