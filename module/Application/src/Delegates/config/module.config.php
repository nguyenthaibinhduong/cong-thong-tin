<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Delegates\Controller\DelegatesController;
use Application\Delegates\Controller\TermsController;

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
                            'label' => 'Thư viện ảnh',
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
                ],
            ],
        ],
    ],
];
