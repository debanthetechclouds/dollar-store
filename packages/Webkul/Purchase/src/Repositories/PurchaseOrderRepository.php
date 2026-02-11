<?php

namespace Webkul\Purchase\Repositories;

use Webkul\Core\Eloquent\Repository;

class PurchaseOrderRepository extends Repository
{
    function model()
    {
        return 'Webkul\Purchase\Contracts\PurchaseOrder';
    }
}