<?php

// return [
//     [
//         'key'   => 'purchase',
//         'name'  => 'Purchase',
//         'route' => 'admin.purchase.orders.index',
//         'sort'  => 2,
//         'icon'  => 'icon-sales',
//     ]
// ];


return [
    [
        'key'   => 'purchase',
        'name'  => 'purchase::app.menu.purchase',
        'route' => 'admin.purchase.orders.index',
        'sort'  => 5,
        'icon'  => 'icon-sales',
    ],
    [
        'key'   => 'purchase.orders',
        'name'  => 'purchase::app.menu.orders',
        'route' => 'admin.purchase.orders.index',
        'sort'  => 1,
        'icon'  => '',
    ],
    [
        'key'   => 'purchase.requisitions',
        'name'  => 'purchase::app.menu.requisitions',
        'route' => 'admin.purchase.requisitions.index',
        'sort'  => 2,
        'icon'  => '',
    ],
];

