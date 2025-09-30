<?php
declare(strict_types = 1);

use Laminas\Router\Http\Segment;
use Application\Customers\Controller\CustomersController;
use Application\Customers\Controller\CityController;
use Application\Customers\Controller\WardsController;
use Application\Customers\Controller\BankController;
use Application\Customers\Controller\BankAccountController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'customers' => [
                        'type' => Segment::class,
                        'label' => 'Customer Accounts',
                        'group' => 'Customer Accounts',
                        'menu' => ['left'],
                        'icon' => 'fa fa-address-book',
                        'level' => 0,
                        'parent' => '',
                        'position' => 11,
                        'options' => [
                            'route' => '/customers',
                            'defaults' => array(
                                'controller' => CustomersController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Customer Accounts',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => CustomersController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Customer Accounts',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CustomersController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Customer Accounts',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CustomersController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                           
                        ]
                    ],
//                     'transactions' => [
//                        'type' => Segment::class,
//                        'label' => 'Transactions',
//                        'group' => 'Transactions',
//                        'menu' => ['left'],
//                        'parent' => 'home/customers',
//                        'icon' => 'fa fa-th-list',
//                        'level' => 1,
//                        'position' => 4,
//                        'options' => [
//                            'route' => '/transactions',
//                            'defaults' => array(
//                                'controller' => TransactionController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => Segment::class,
//                                'label' => 'Add',
//                                'group' => 'Transactions',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => TransactionController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => Segment::class,
//                                'label' => 'Edit',
//                                'group' => 'Transactions',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => TransactionController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => Segment::class,
//                                'label' => 'Delete',
//                                'group' => 'Transactions',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => TransactionController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
//                     'bank-accounts' => [
//                        'type' => Segment::class,
//                        'label' => 'Bank Accounts',
//                        'group' => 'Bank Accounts',
//                        'menu' => ['left'],
//                        'parent' => 'home/customers',
//                        'icon' => 'fa fa-th-list',
//                        'level' => 1,
//                        'position' => 3,
//                        'options' => [
//                            'route' => '/bank-accounts',
//                            'defaults' => array(
//                                'controller' => BankAccountController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => Segment::class,
//                                'label' => 'Add',
//                                'group' => 'Bank Accounts',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => BankAccountController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => Segment::class,
//                                'label' => 'Edit',
//                                'group' => 'Bank Accounts',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BankAccountController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => Segment::class,
//                                'label' => 'Delete',
//                                'group' => 'Bank Accounts',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BankAccountController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
//                     'banks' => [
//                        'type' => Segment::class,
//                        'label' => 'Banks',
//                        'group' => 'Banks',
//                        'menu' => ['left'],
//                        'parent' => 'home/customers',
//                        'icon' => 'fa fa-th-list',
//                        'level' => 1,
//                        'position' => 4,
//                        'options' => [
//                            'route' => '/banks',
//                            'defaults' => array(
//                                'controller' => BankController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => Segment::class,
//                                'label' => 'Add',
//                                'group' => 'Banks',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => BankController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => Segment::class,
//                                'label' => 'Edit',
//                                'group' => 'Banks',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BankController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => Segment::class,
//                                'label' => 'Delete',
//                                'group' => 'Banks',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BankController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
                     'cities' => [
                        'type' => Segment::class,
                        'label' => 'Cities',
                        'group' => 'Cities',
                        'menu' => ['left'],
                        'parent' => 'home/customers',
                        'icon' => 'fa fa-th-list',
                        'level' => 1,
                        'position' => 5,
                        'options' => [
                            'route' => '/cities',
                            'defaults' => array(
                                'controller' => CityController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Cities',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => CityController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Cities',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CityController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Cities',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CityController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'wards' => [
                        'type' => Segment::class,
                        'label' => 'Wards',
                        'group' => 'Wards',
                        'menu' => ['left'],
                        'parent' => 'home/customers',
                        'icon' => 'fa fa-th-list',
                        'level' => 1,
                        'position' => 6,
                        'options' => [
                            'route' => '/wards',
                            'defaults' => array(
                                'controller' => WardsController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Wards',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => WardsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Wards',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => WardsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Wards',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => WardsController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                ],
            ],
        ],
    ],
];
