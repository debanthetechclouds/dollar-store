<?php

namespace Webkul\Purchase\Repositories;

use Webkul\Core\Eloquent\Repository;

class PurchaseRequisitionRepository extends Repository
{
    function model()
    {
        return 'Webkul\Purchase\Contracts\PurchaseRequisition';
    }
}