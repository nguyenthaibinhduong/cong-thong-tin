<?php
declare(strict_types = 1);

use Laminas\Router\Http\Segment;

use Application\Blocks\Controller\BlocksController;
use Application\Blocks\Controller\WidgetController;
return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'blocks' => [
                        'type' => Segment::class,
                        'label' => 'Blocks',
                        'group' => 'Blocks',
                        'menu' => ['left'],
                        'icon' => 'fa fa-tasks',
                        'parent' => '',
                        'level' => 0,
                        'position' => 2,
                        'options' => [
                            'route' => '/blocks',
                            'defaults' => array(
                                'controller' => BlocksController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Blocks',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => BlocksController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                             'translate' => [
                                'type' => Segment::class,
                                'label' => 'Translate',
                                'group' => 'Posts',
                                'public' => 'user',
                                'options' => [
                                    'route' => '/translate/:id/:lang',
                                    'defaults' => array(
                                        'controller' => BlocksController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Blocks',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => BlocksController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Blocks',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => BlocksController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
//                    'widgets' => [
//                        'type' => Segment::class,
//                        'label' => 'Widget',
//                        'group' => 'Widget',
//                        'menu' => ['left'],
//                        'icon' => 'fa fa-tasks',
//                        'parent' => 'home/blocks',
//                        'level' => 1,
//                        'position' => 2,
//                        'options' => [
//                            'route' => '/widgets',
//                            'defaults' => array(
//                                'controller' => WidgetController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => Segment::class,
//                                'label' => 'Add',
//                                'group' => 'Widget',
//                                'options' => [
//                                    'route' => '/add',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => WidgetController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            
//                            'edit' => [
//                                'type' => Segment::class,
//                                'label' => 'Edit',
//                                'group' => 'Widget',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => WidgetController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => Segment::class,
//                                'label' => 'Delete',
//                                'group' => 'Widget',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => WidgetController::class,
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
