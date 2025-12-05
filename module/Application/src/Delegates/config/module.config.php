<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Delegates\Controller\DelegatesController;
use Application\Delegates\Controller\TermsController;
use Application\Delegates\Controller\CommitteesController;

return [
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'delegates' => [
                        'type' => Segment::class,
                        'label' => 'List Delegates',
                        'group' => 'List Delegates',
                        'menu' => ['left'],
                        'icon' => 'fa fa-users',
                        'level' => 0,
                        'position' => 1,
                        'parent' => '',
                        'options' => [
                            'route' => '/delegates',
                            'label' => 'Thư viện ảnh', // Có thể cần đổi lại thành 'Quản lý Đại biểu'
                            'defaults' => [
                                'controller' => DelegatesController::class,
                                'action' => 'list',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'List Delegates',

                                'options' => [
                                    'route' => '/add',
                                    'defaults' => [
                                        'controller' => DelegatesController::class,
                                        'action' => 'add'
                                    ],
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'List Delegates',

                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => [
                                        'controller' => DelegatesController::class,
                                        'action' => 'edit'
                                    ],
                                ],
                            ],

                            'import' => [
                                'type' => Segment::class,
                                'label' => 'Import',
                                'group' => 'List Delegates',
                                'options' => [
                                    'route' => '/import',
                                    'defaults' => array(
                                        'controller' => DelegatesController::class,
                                        'action' => 'import',
                                    ),
                                ],
                            ],

                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'List Delegates',

                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => [
                                        'controller' => DelegatesController::class,
                                        'action' => 'delete'
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'terms' => [
                        'type' => Segment::class,
                        'label' => 'List Terms',
                        'group' => 'List Terms',
                        'menu' => ['left'],
                        'icon' => 'fa fa-calendar-check-o',
                        'parent' => 'home/delegates',
                        'level' => 1,
                        'position' => 2,
                        'options' => [
                            'route' => '/terms',
                            'defaults' => [
                                'controller' => TermsController::class,
                                'action' => 'list',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'List Terms',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => [
                                        'controller' => TermsController::class,
                                        'action' => 'add'
                                    ],
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'List Terms',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => [
                                        'controller' => TermsController::class,
                                        'action' => 'edit'
                                    ],
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'List Terms',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => [
                                        'controller' => TermsController::class,
                                        'action' => 'delete'
                                    ],
                                ],
                            ],
                        ],
                    ],
                    // Thêm route cho Committees
                    'committees' => [
                        'type' => Segment::class,
                        'label' => 'List Committees',
                        'group' => 'List Committees',
                        'menu' => ['left'],
                        'icon' => 'fa fa-sitemap', // Icon cho Ban/Ủy ban
                        'parent' => 'home/delegates', // Menu parent: Nhóm dưới Delegates
                        'level' => 1,
                        'position' => 3, // Sau Terms
                        'options' => [
                            'route' => '/committees',
                            'label' => 'Quản lý Ban/Ủy ban',
                            'defaults' => [
                                'controller' => CommitteesController::class,
                                'action' => 'list',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'List Committees',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => [
                                        'controller' => CommitteesController::class,
                                        'action' => 'add'
                                    ],
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'List Committees',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => [
                                        'controller' => CommitteesController::class,
                                        'action' => 'edit'
                                    ],
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'List Committees',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => [
                                        'controller' => CommitteesController::class,
                                        'action' => 'delete'
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
