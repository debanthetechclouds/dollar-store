<?php
// app/DataGrids/Purchase/SupplierDataGrid.php

namespace Webkul\Supplier\DataGrids;;

use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class SupplierDataGrid extends DataGrid
{
    protected $primaryColumn = 'supplier_id';

    public function prepareQueryBuilder()
    {
        $queryBuilder = DB::table('suppliers')
            ->select(
                'suppliers.id as supplier_id',
                'suppliers.code',
                'suppliers.name',
                'suppliers.email',
                'suppliers.phone',
                'suppliers.city',
                'suppliers.country',
                'suppliers.is_active',
                'suppliers.created_at'
            )
            ->whereNull('suppliers.deleted_at');

        return $queryBuilder;
    }

    public function prepareColumns()
    {
        $this->addColumn([
            'index'      => 'code',
            'label'      => trans('Code'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'name',
            'label'      => trans('Supplier Name'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'email',
            'label'      => trans('Email'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'phone',
            'label'      => trans('Phone'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => false,
            'filterable' => false,
        ]);

        $this->addColumn([
            'index'      => 'city',
            'label'      => trans('City'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'country',
            'label'      => trans('Country'),
            'type'       => 'string',
            'searchable' => true,
            'sortable'   => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index'      => 'is_active',
            'label'      => trans('Status'),
            'type'       => 'boolean',
            'searchable' => false,
            'sortable'   => true,
            'filterable' => true,
            'closure'    => function ($row) {
                if ($row->is_active) {
                    return '<span class="badge badge-md badge-success">' . trans('Active') . '</span>';
                }

                return '<span class="badge badge-md badge-danger">' . trans('Inactive') . '</span>';
            },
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
        if (bouncer()->hasPermission('.suppliers.edit')) {
            $this->addAction([
                'icon'   => 'icon-edit',
                'title'  => trans('Edit'),
                'method' => 'GET',
                'url'    => function ($row) {
                    return route('admin.suppliers.edit', $row->supplier_id);
                },
            ]);
        }

        if (bouncer()->hasPermission('.suppliers.delete')) {
            $this->addAction([
                'icon'   => 'icon-delete',
                'title'  => trans('Delete'),
                'method' => 'DELETE',
                'url'    => function ($row) {
                    return route('admin.suppliers.delete', $row->supplier_id);
                },
            ]);
        }
    }

    public function prepareMassActions()
    {
        if (bouncer()->hasPermission('suppliers.delete')) {
            $this->addMassAction([
                'icon'   => 'icon-delete',
                'title'  => trans('Delete'),
                'method' => 'POST',
                'url'    => route('admin.suppliers.mass_delete'),
            ]);
        }
    }
}