<?php

declare(strict_types = 1);

use Laminas\Router\Http\Segment;

use Application\Contact\Controller\ContactController;
use Application\Contact\Controller\BranchController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'contact' => [
                        'type' => Segment::class,
                        'label' => 'Contact',
                        'group' => 'Contact',
                        'menu' => ['left'],
                        'icon' => 'fa fa-phone',
                        'parent' => '',
                        'level' => 0,
                        'position' => 2,
                        'options' => [
                            'route' => '/contact',
                            'defaults' => array(
                                'controller' => ContactController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Contact',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ContactController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Contact',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ContactController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'view' => [
                                'type' => Segment::class,
                                'label' => 'View',
                                'group' => 'Contact',
                                'options' => [
                                    'route' => '/view[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ContactController::class,
                                        'action' => 'view',
                                    ),
                                ],
                            ],
                            'reply' => [
                                'type' => Segment::class,
                                'label' => 'Reply',
                                'group' => 'Contact',
                                'options' => [
                                    'route' => '/reply[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ContactController::class,
                                        'action' => 'reply',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Contact',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ContactController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
//                    'branches' => [
//                        'type' => Segment::class,
//                        'label' => 'Branch',
//                        'group' => 'Branch',
//                        'menu' => ['left'],
//                        'icon' => 'fa fa-sitemap',
//                        'parent' => 'home/contact',
//                        'level' => 1,
//                        'position' => 2,
//                        'options' => [
//                            'route' => '/branches',
//                            'defaults' => array(
//                                'controller' => BranchController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => Segment::class,
//                                'label' => 'Add',
//                                'group' => 'Contact',
//                                'options' => [
//                                    'route' => '/add',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BranchController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => Segment::class,
//                                'label' => 'Edit',
//                                'group' => 'Contact',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BranchController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => Segment::class,
//                                'label' => 'Delete',
//                                'group' => 'Contact',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => BranchController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
                ],
            ],
        ],
    ],
];
