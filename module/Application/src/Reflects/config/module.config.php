<?php

declare(strict_types = 1);

use Laminas\Router\Http\Segment;

use Application\Reflects\Controller\ReflectsController;
use Application\Reflects\Controller\OrganizationsController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'reflects' => [
                        'type' => Segment::class,
                        'label' => 'Reflects',
                        'group' => 'Reflects',
                        'menu' => ['left'],
                        'icon' => 'fa fa-comments',
                        'parent' => '',
                        'level' => 0,
                        'position' => 10,
                        'options' => [
                            'route' => '/reflects',
                            'defaults' => array(
                                'controller' => ReflectsController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Reflects',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ReflectsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Reflects',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ReflectsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'reply' => [
                                'type' => Segment::class,
                                'label' => 'Reply',
                                'group' => 'Reflects',
                                'options' => [
                                    'route' => '/reply/:id',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ReflectsController::class,
                                        'action' => 'reply',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Reflects',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ReflectsController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'reflect-organizations' => [
                        'type' => Segment::class,
                        'label' => 'Reflect Organizations',
                        'group' => 'Reflect Organizations',
                        'menu' => ['left'],
                        'icon' => 'fa fa-hospital-o',
                        'parent' => 'home/reflects',
                        'level' => 1,
                        'position' => 1,
                        'options' => [
                            'route' => '/reflect-organizations',
                            'defaults' => array(
                                'controller' => OrganizationsController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Reflect Organizations',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => OrganizationsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Reflect Organizations',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => OrganizationsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Reflect Organizations',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => OrganizationsController::class,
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
