<?php
// app/DataGrids/Purchase/PurchaseOrderDataGrid.php

namespace Webkul\Purchase\DataGrids;

use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class PurchaseOrderDataGrid extends DataGrid
{
    protected $primaryColumn = 'purchase_order_id';

    public function prepareQueryBuilder()
    {
        $queryBuilder = DB::table('purchase_orders')
            ->leftJoin('suppliers', 'purchase_orders.supplier_id', '=', 'suppliers.id')
            ->leftJoin('currencies', 'purchase_orders.currency_id', '=', 'currencies.id')
            ->select(
                'purchase_orders.id as purchase_order_id',
                'purchase_orders.increment_id',
                'purchase_orders.name',
                'purchase_orders.state',
                'purchase_orders.grand_total',
                'purchase_orders.ordered_at',
                'purchase_orders.expected_delivery_date',
                'suppliers.name as supplier_name',
                'currencies.code as currency_code'
            );

        return $queryBuilder;
    }

    public function prepareColumns()
    {
        $this->addColumn([
            'index'      => 'increment_id',
            'label'      => trans('Order #'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'name',
            'label'      => trans('Order Name'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'supplier_name',
            'label'      => trans('Supplier'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'state',
            'label'      => trans('Status'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
            'closure'    => function ($row) {
                $statusMap = [
                    'draft'     => ['class' => 'secondary', 'label' => 'Draft'],
                    'sent'      => ['class' => 'info', 'label' => 'Sent'],
                    'confirmed' => ['class' => 'success', 'label' => 'Confirmed'],
                    'received'  => ['class' => 'primary', 'label' => 'Received'],
                    'canceled'  => ['class' => 'danger', 'label' => 'Canceled'],
                ];

                $status = $statusMap[$row->state] ?? ['class' => 'secondary', 'label' => ucfirst($row->state)];

                return '<span class="badge badge-md badge-' . $status['class'] . '">' . trans($status['label']) . '</span>';
            },
        ]);

        $this->addColumn([
            'index'      => 'grand_total',
            'label'      => trans('Total Amount'),
            'type'       => 'string',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => false,
            'closure'    => function ($row) {
                return core()->formatPrice($row->grand_total, $row->currency_code);
            },
        ]);

        $this->addColumn([
            'index'      => 'ordered_at',
            'label'      => trans('Order Date'),
            'type'       => 'datetime',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'expected_delivery_date',
            'label'      => trans('Expected Delivery'),
            'type'       => 'datetime',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => true,
        ]);
    }

    public function prepareActions()
    {
        $this->addAction([
            'icon'   => 'icon-view',
            'title'  => trans('View'),
            'method' => 'GET',
            'url'    => function ($row) {
                return route('admin.purchase.orders.view', $row->purchase_order_id);
            },
        ]);

        if (bouncer()->hasPermission('purchase.orders.edit')) {
            $this->addAction([
                'icon'   => 'icon-edit',
                'title'  => trans('Edit'),
                'method' => 'GET',
                'url'    => function ($row) {
                    return route('admin.purchase.orders.edit', $row->purchase_order_id);
                },
            ]);
        }

        if (bouncer()->hasPermission('purchase.orders.delete')) {
            $this->addAction([
                'icon'   => 'icon-delete',
                'title'  => trans('Delete'),
                'method' => 'DELETE',
                'url'    => function ($row) {
                    return route('admin.purchase.orders.delete', $row->purchase_order_id);
                },
            ]);
        }
    }

    public function prepareMassActions()
    {
        if (bouncer()->hasPermission('purchase.orders.delete')) {
            $this->addMassAction([
                'icon'   => 'icon-delete',
                'title'  => trans('Delete'),
                'method' => 'POST',
                'url'    => route('admin.purchase.orders.mass_delete'),
            ]);
        }
    }
}