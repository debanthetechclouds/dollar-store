<?php
// app/DataGrids/Purchase/PurchaseRequisitionDataGrid.php

namespace Webkul\Purchase\DataGrids;

use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class PurchaseRequisitionDataGrid extends DataGrid
{
    protected $primaryColumn = 'requisition_id';

    public function prepareQueryBuilder()
    {
        $queryBuilder = DB::table('purchase_requisitions')
            ->leftJoin('suppliers', 'purchase_requisitions.supplier_id', '=', 'suppliers.id')
            ->select(
                'purchase_requisitions.id as requisition_id',
                'purchase_requisitions.name',
                'purchase_requisitions.type',
                'purchase_requisitions.state',
                'purchase_requisitions.reference',
                'purchase_requisitions.starts_at',
                'purchase_requisitions.ends_at',
                'suppliers.name as supplier_name',
                'purchase_requisitions.created_at'
            )
            ->whereNull('purchase_requisitions.deleted_at');

        return $queryBuilder;
    }

    public function prepareColumns()
    {
        $this->addColumn([
            'index'      => 'name',
            'label'      => trans('Requisition Name'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'reference',
            'label'      => trans('Reference'),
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
                    'submitted' => ['class' => 'info', 'label' => 'Submitted'],
                    'approved'  => ['class' => 'success', 'label' => 'Approved'],
                    'converted' => ['class' => 'primary', 'label' => 'Converted'],
                    'rejected'  => ['class' => 'danger', 'label' => 'Rejected'],
                ];

                $status = $statusMap[$row->state] ?? ['class' => 'secondary', 'label' => ucfirst($row->state)];

                return '<span class="badge badge-md badge-' . $status['class'] . '">' . trans($status['label']) . '</span>';
            },
        ]);

        $this->addColumn([
            'index'      => 'starts_at',
            'label'      => trans('Start Date'),
            'type'       => 'date',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'ends_at',
            'label'      => trans('End Date'),
            'type'       => 'date',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'created_at',
            'label'      => trans('Created At'),
            'type'       => 'datetime',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => true,
        ]);
    }

    public function prepareActions()
    {
        if (bouncer()->hasPermission('purchase.requisitions.edit')) {
            $this->addAction([
                'icon'   => 'icon-edit',
                'title'  => trans('Edit'),
                'method' => 'GET',
                'url'    => function ($row) {
                    return route('admin.purchase.requisitions.edit', $row->requisition_id);
                },
            ]);
        }

        if (bouncer()->hasPermission('purchase.requisitions.delete')) {
            $this->addAction([
                'icon'   => 'icon-delete',
                'title'  => trans('Delete'),
                'method' => 'DELETE',
                'url'    => function ($row) {
                    return route('admin.purchase.requisitions.delete', $row->requisition_id);
                },
            ]);
        }
    }

    public function prepareMassActions()
    {
        if (bouncer()->hasPermission('purchase.requisitions.delete')) {
            $this->addMassAction([
                'icon'   => 'icon-delete',
                'title'  => trans('Delete'),
                'method' => 'POST',
                'url'    => route('admin.purchase.requisitions.mass_delete'),
            ]);
        }
    }
}