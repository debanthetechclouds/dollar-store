<?php

// return [
//     [
//         'key'   => 'supplier',
//         'name'  => 'Supplier',
//         'route' => 'admin.supplier.index',
//         'sort'  => 2
//     ]
// ];
return [
    [
        'key'   => 'suppliers',
        'name'  => 'supplier::app.acl.suppliers',
        'route' => 'admin.suppliers.index',
        'sort'  => 6,
    ],
    [
        'key'   => 'suppliers.create',
        'name'  => 'supplier::app.acl.create',  
        'route' => 'admin.suppliers.create',
        'sort'  => 1,
    ],
    [
        'key'   => 'suppliers.edit',
        'name'  => 'supplier::app.acl.edit',
        'route' => 'admin.suppliers.edit',
        'sort'  => 2,
    ],
    [
        'key'   => 'suppliers.delete',
        'name'  => 'supplier::app.acl.delete',
        'route' => 'admin.suppliers.delete',
        'sort'  => 3,
    ],
];