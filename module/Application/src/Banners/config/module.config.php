<?php

declare(strict_types = 1);

use Laminas\Router\Http\Segment;

use Application\Banners\Controller\BannersController;
use Application\Banners\Controller\CategoriesController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'banners' => [
                        'type' => Segment::class,
                        'label' => 'Banners',
                        'group' => 'Banners',
                        'menu' => ['left'],
                        'icon' => 'fa fa-picture-o',
                        'parent' => '',
                        'level' => 0,
                        'position' => 2,
                        'options' => [
                            'route' => '/banners',
                            'defaults' => array(
                                'controller' => BannersController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Banners',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => BannersController::class,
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
                                        'controller' => BannersController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Banners',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => BannersController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Banners',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => BannersController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'banner-positions' => [
                        'type' => Segment::class,
                        'label' => 'Banner positions',
                        'group' => 'Banner positions',
                        'menu' => ['left'],
                        'parent' => 'home/banners',
                        'icon' => 'fa fa-bars',
                        'level' => 1,
                        'position' => 2,
                        'options' => [
                            'route' => '/banner-positions',
                            'defaults' => array(
                                'controller' => CategoriesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                             'translate' => [
                                'type' => Segment::class,
                                'label' => 'Translate',
                                'group' => 'Posts',
                                'public' => 'user',
                                'options' => [
                                    'route' => '/translate/:id/:lang',
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Banner positions',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Banner positions',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Banner positions',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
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
