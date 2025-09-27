<?php
declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Menus\Controller\MenusController;
return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'menus' => [
                        'type' => Segment::class,
                        'label' => 'Menu',
                        'group' => 'Menus',
                        'menu' => ['left'],
                        'icon' => 'fa fa-indent',
                        'level' => 0,
                        'position' => 11,
                        'options' => [
                            'route' => '/menus',
                            'defaults' => array(
                                'controller' => MenusController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Menus',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => MenusController::class,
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
                                        'controller' =>MenusController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Menus',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => MenusController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Menus',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => MenusController::class,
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
