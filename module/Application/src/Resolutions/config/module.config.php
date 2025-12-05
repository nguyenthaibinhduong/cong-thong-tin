<?php

declare(strict_types = 1);

use Laminas\Router\Http\Segment;

use Application\Resolutions\Controller\OrganizationsController;
use Application\Resolutions\Controller\ResolutionsController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'resolutions' => [
                        'type' => Segment::class,
                        'label' => 'Resolutions',
                        'group' => 'Resolutions',
                        'menu' => ['left'],
                        'icon' => 'fa fa-file-pdf-o',
                        'parent' => '',
                        'level' => 0,
                        'position' => 10,
                        'options' => [
                            'route' => '/resolutions',
                            'defaults' => array(
                                'controller' => ResolutionsController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Resolutions',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ResolutionsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Resolutions',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ResolutionsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'import' => [
                                'type' => Segment::class,
                                'label' => 'Import',
                                'group' => 'Resolutions',
                                'options' => [
                                    'route' => '/import',
                                    'defaults' => array(
                                        'controller' => ResolutionsController::class,
                                        'action' => 'import',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Resolutions',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => ResolutionsController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'resolution-organizations' => [
                        'type' => Segment::class,
                        'label' => 'Resolution Organizations',
                        'group' => 'Resolution Organizations',
                        'menu' => ['left'],
                        'icon' => 'fa fa-hospital-o',
                        'parent' => 'home/resolutions',
                        'level' => 1,
                        'position' => 1,
                        'options' => [
                            'route' => '/resolution-organizations',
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
                                'group' => 'Resolution Organizations',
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
                                'group' => 'Resolution Organizations',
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
                                'group' => 'Resolution Organizations',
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
