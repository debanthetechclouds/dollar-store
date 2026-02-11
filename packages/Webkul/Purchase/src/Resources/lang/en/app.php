<?php

return [
    'menu' => [
        'purchase'      => 'Purchase',
        'orders'        => 'Purchase Orders',
        'requisitions'  => 'Requisitions',
    ],

    'acl' => [
        'purchase'      => 'Purchase',
        'orders'        => 'Orders',
        'requisitions'  => 'Requisitions',
        'create'        => 'Create',
        'edit'          => 'Edit',
        'delete'        => 'Delete',
    ],

    'orders' => [
        'index-title'         => 'Purchase Orders',
        'create-title'        => 'Create Purchase Order',
        'edit-title'          => 'Edit Purchase Order',
        'view-title'          => 'Purchase Order Details',
        'create-success'      => 'Purchase order created successfully.',
        'update-success'      => 'Purchase order updated successfully.',
        'delete-success'      => 'Purchase order deleted successfully.',
        'confirm-success'     => 'Purchase order confirmed successfully.',
        'cancel-success'      => 'Purchase order canceled successfully.',
        'confirm-error'       => 'Only draft orders can be confirmed.',
        'error'               => 'An error occurred.',
        'delete-error'        => 'Cannot delete purchase order.',
        'select-error'        => 'Please select purchase orders to delete.',
        'mass-delete-success' => 'Purchase orders deleted successfully.',
        'mass-delete-error'   => 'Cannot delete some purchase orders.',
        'comment-success'     => 'Comment added successfully.',
        'create-purchase-btn' => 'Save Purchase Order'
    ],

    'requisitions' => [
        'index-title'         => 'Purchase Requisitions',
        'create-title'        => 'Create Purchase Requisition',
        'edit-title'          => 'Edit Purchase Requisition',
        'create-success'      => 'Purchase requisition created successfully.',
        'update-success'      => 'Purchase requisition updated successfully.',
        'delete-success'      => 'Purchase requisition deleted successfully.',
        'delete-error'        => 'Cannot delete purchase requisition.',
        'select-error'        => 'Please select purchase requisitions to delete.',
        'mass-delete-success' => 'Purchase requisitions deleted successfully.',
        'mass-delete-error'   => 'Cannot delete some purchase requisitions.',
        'convert-success'     => 'Purchase requisition converted to order successfully.',
        'convert-failed'      => 'Failed to convert purchase requisition.',
        'convert-error'       => 'Only approved requisitions can be converted.',
        'approve-success'     => 'Purchase requisition approved successfully.',
        'approve-error'       => 'Only draft requisitions can be approved.',
        'reject-success'      => 'Purchase requisition rejected successfully.',
        'reject-error'        => 'Only draft requisitions can be rejected.',
        'error'               => 'An error occurred.',
    ],
];