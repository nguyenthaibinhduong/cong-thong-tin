<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Systems\Controller\SystemsController;
use Application\Systems\Controller\RolesController;
use Application\Systems\Controller\LanguagesController;
use Application\Systems\Controller\SystemLogsController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'translator_text_domain' => 'systems-admin-route',
        'routes' => [
            'home' => [
                'child_routes' => [
                    'systems' => [
                        'type' => Segment::class,
                        'label' => 'General Configuration',
                        'group' => 'Systems',
                        'menu' => ['top'],
                        'position' => 1,
                        'parent' => '',
                        'level' => 1,
                        'icon' => 'fa fa-cogs',
                        'options' => [
                            'route' => '/systems',
                            'defaults' => [
                                'controller' => SystemsController::class,
                                'action' => 'general',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'media' => [
                                'type' => Segment::class,
                                'label' => 'Media Configuration',
                                'group' => 'Systems',
                                'menu' => ['top'],
                                'parent' => 'home/systems',
                                'position' => 1,
                                'icon' => 'fa fa-picture-o',
                                'options' => [
                                    'route' => '/media',
                                    'defaults' => [
                                        'controller' => SystemsController::class,
                                        'action' => 'media',
                                    ],
                                ],
                            ],
                            'security' => [
                                'type' => Segment::class,
                                'label' => 'Security Configuration',
                                'group' => 'Systems',
                                'menu' => ['top'],
                                'parent' => 'home/systems',
                                'position' => 2,
                                'icon' => 'fa fa-shield',
                                'options' => [
                                    'route' => '/security',
                                    'defaults' => [
                                        'controller' => SystemsController::class,
                                        'action' => 'security',
                                    ],
                                ],
                            ],
                            'languages' => [
                                'type' => Segment::class,
                                'label' => 'Languages Configuration',
                                'group' => 'Systems',
                                'menu' => ['top'],
                                'parent' => 'home/systems',
                                'position' => 1,
                                'icon' => 'fa fa-language',
                                'options' => [
                                    'route' => '/languages',
                                    'defaults' => [
                                        'controller' => SystemsController::class,
                                        'action' => 'languages',
                                    ],
                                ],
                            ],
                            'send-test-email' => [
                                'type' => Segment::class,
                                'label' => 'Flush cache',
                                'group' => 'Systems',
                                'public' => [],
                                'parent' => 'home/systems',
                                'position' => 1,
                                'level' => 2,
                                'icon' => 'fa fa-microchip',
                                'options' => [
                                    'route' => '/send-test-email',
                                    'defaults' => array(
                                        'controller' => SystemsController::class,
                                        'action' => 'send-test-email',
                                    ),
                                ],
                                'may_terminate' => true,
                                'child_routes' => []
                            ],
                            'flush-cache' => [
                                'type' => Segment::class,
                                'label' => 'Flush cache',
                                'group' => 'Systems',
                                'menu' => ['top'],
                                'public' => [],
                                'parent' => 'home/systems',
                                'position' => 1,
                                'level' => 2,
                                'icon' => 'fa fa-microchip',
                                'options' => [
                                    'route' => '/flush-cache',
                                    'defaults' => array(
                                        'controller' => SystemsController::class,
                                        'action' => 'flush-cache',
                                    ),
                                ],
                                'may_terminate' => true,
                                'child_routes' => []
                            ],
                            'backup' => [
                                'type' => Segment::class,
                                'label' => 'Backup and restore',
                                'group' => 'Systems',
                                'menu' => ['top'],
                                'parent' => 'home/systems',
                                'position' => 1,
                                'level' => 2,
                                'icon' => 'fa fa-save',
                                'options' => [
                                    'route' => '/backup',
                                    'defaults' => array(
                                        'controller' => SystemsController::class,
                                        'action' => 'backup',
                                    ),
                                ],
                                'may_terminate' => true,
                                'child_routes' => [
                                    'delete-backup' => [
                                        'type' => Segment::class,
                                        'label' => 'Delete backup file',
                                        'group' => 'Systems',
                                        'options' => [
                                            'route' => '/delete-backup[/:file]',
                                            'defaults' => array(
                                                'controller' => SystemsController::class,
                                                'action' => 'delete-backup',
                                            ),
                                        ],
                                        'may_terminate' => true,
                                        'child_routes' => []
                                    ],
                                    'download' => [
                                        'type' => Segment::class,
                                        'label' => 'Download backup file',
                                        'group' => 'Systems',
                                        'options' => [
                                            'route' => '/download[/:file]',
                                            'defaults' => array(
                                                'controller' => SystemsController::class,
                                                'action' => 'download',
                                            ),
                                        ],
                                        'may_terminate' => true,
                                        'child_routes' => []
                                    ],
                                    'create-backup' => [
                                        'type' => Segment::class,
                                        'label' => 'Create backup file',
                                        'group' => 'Systems',
                                        'options' => [
                                            'route' => '/create-backup',
                                            'defaults' => array(
                                                'controller' => SystemsController::class,
                                                'action' => 'create-backup',
                                            ),
                                        ],
                                        'may_terminate' => true,
                                        'child_routes' => []
                                    ],
                                    'create-backup-media' => [
                                        'type' => Segment::class,
                                        'label' => 'Create backup file',
                                        'group' => 'Systems',
                                        'options' => [
                                            'route' => '/create-backup-media',
                                            'defaults' => array(
                                                'controller' => SystemsController::class,
                                                'action' => 'create-backup-media',
                                            ),
                                        ],
                                        'may_terminate' => true,
                                        'child_routes' => []
                                    ],
                                    'restore' => [
                                        'type' => Segment::class,
                                        'label' => 'Restore',
                                        'group' => 'Systems',
                                        'options' => [
                                            'route' => '/restore[/:file]',
                                            'defaults' => array(
                                                'controller' => SystemsController::class,
                                                'action' => 'restore',
                                            ),
                                        ],
                                        'may_terminate' => true,
                                        'child_routes' => []
                                    ],
                                    
                                ]
                            ],
                        ],
                    ],
                    'roles' => [
                        'type' => Segment::class,
                        'label' => 'Roles',
                        'group' => 'Roles',
                        'menu' => ['top'],
                        'parent' => 'home/systems',
                        'position' => 1,
                        'level' => 2,
                        'icon' => 'fa fa-sitemap',
                        'options' => [
                            'route' => '/roles',
                            'defaults' => array(
                                'controller' => RolesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Roles',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => RolesController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Roles',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => RolesController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Roles',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => RolesController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'languages' => [
                        'type' => Segment::class,
                        'label' => 'Translation',
                        'group' => 'Translation',
                        'menu' => ['top'],
                        'parent' => 'home/systems',
                        'position' => 1,
                        'level' => 2,
                        'icon' => 'fa fa-language',
                        'options' => [
                            'route' => '/translations',
                            'defaults' => array(
                                'controller' => LanguagesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Roles',
                                'options' => [
                                    'route' => '/edit/:id',
                                    'defaults' => array(
                                        'controller' => LanguagesController::class,
                                        'action' => 'edit',
                                        'id' => ''
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'system-logs' => [
                        'type' => Segment::class,
                        'label' => 'System logs',
                        'group' => 'System logs',
                        'menu' => ['top'],
                        'parent' => 'home/systems',
                        'position' => 1,
                        'level' => 4,
                        'icon' => 'fa fa-file',
                        'options' => [
                            'route' => '/system-logs',
                            'defaults' => array(
                                'controller' => SystemLogsController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'view' => [
                                'type' => Segment::class,
                                'label' => 'view',
                                'group' => 'System logs',
                                'options' => [
                                    'route' => '/view/:id',
                                    'defaults' => array(
                                        'controller' => SystemLogsController::class,
                                        'action' => 'view',
                                        'id' => ''
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'file-logs' => [
                        'type' => Segment::class,
                        'label' => 'File logs',
                        'group' => 'System logs',
                        'menu' => ['top'],
                        'parent' => 'home/systems',
                        'position' => 1,
                        'level' => 5,
                        'icon' => 'fa fa-file-text-o',
                        'options' => [
                            'route' => '/file-logs',
                            'defaults' => array(
                                'controller' => SystemLogsController::class,
                                'action' => 'filelog',
                            ),
                        ],
                    ],
                ],
            ],
        ],
    ],
];
