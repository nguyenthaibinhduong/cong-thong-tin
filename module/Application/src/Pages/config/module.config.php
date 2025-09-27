<?php
declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Pages\Controller\PagesController;
return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'pages' => [
                        'type' => Segment::class,
                        'label' => 'Pages',
                        'group' => 'Pages',
                        'menu' => ['left'],
                        'icon' => 'fa fa-file-text-o',
                        'parent' => '',
                        'level' => 0,
                        'position' => 2,
                        'options' => [
                            'route' => '/pages',
                            'defaults' => array(
                                'controller' => PagesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Pages',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PagesController::class,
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
                                        'controller' => PagesController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Pages',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PagesController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Pages',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PagesController::class,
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
