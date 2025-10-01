<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Staffs\Controller\StaffsController;
use Application\Staffs\Controller\AuthController;
use Application\Staffs\Controller\NotificationsController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'login' => [
                        'type' => Segment::class,
                        'label' => 'Login',
                        'group' => 'Staffs',
                        'public' => 'guest',
                        'options' => [
                            'route' => '/login',
                            'defaults' => array(
                                'controller' => AuthController::class,
                                'action' => 'login',
                            ),
                        ],
                    ],
                    'auth' => [
                        'type' => Segment::class,
                        'label' => 'Auth',
                        'group' => 'Staffs',
                        'public' => 'guest',
                        'options' => [
                            'route' => '/auth',
                            'defaults' => array(
                                'controller' => AuthController::class,
                                'action' => 'auth',
                            ),
                        ],
                    ],
                    'logout' => [
                        'type' => Segment::class,
                        'label' => 'Logout',
                        'group' => 'Staffs',
                        'public' => 'guest',
                        'options' => [
                            'route' => '/logout',
                            'defaults' => array(
                                'controller' => AuthController::class,
                                'action' => 'logout',
                            ),
                        ],
                    ],
                    'staffs' => [
                        'type' => Segment::class,
                        'label' => 'Staffs',
                        'group' => 'Staffs',
                        'menu' => ['left'],
                        'parent' => '',
                        'icon' => 'fa fa-user-secret',
                        'position' => 2,
                        'level' => 0,
                        'options' => [
                            'route' => '/staffs',
                            'defaults' => [
                                'controller' => StaffsController::class,
                                'action' => 'list',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
//                            'import' => [
//                                'type' => Segment::class,
//                                'label' => 'Import',
//                                'group' => 'Staffs',
//                                'options' => [
//                                    'route' => '/import',
//                                    'defaults' => array(
//                                        'controller' => StaffsController::class,
//                                        'action' => 'import',
//                                    ),
//                                ],
//                            ],
//                            'export' => [
//                                'type' => Segment::class,
//                                'label' => 'Export',
//                                'group' => 'Staffs',
//                                'options' => [
//                                    'route' => '/export',
//                                    'defaults' => array(
//                                        'controller' => StaffsController::class,
//                                        'action' => 'export',
//                                    ),
//                                ],
//                            ],
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Staffs',
                                'menu' => ['left'],
                                'icon' => 'fa fa-user-plus',
                                'parent' => 'home/staffs',
                                'position' => 2,
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Staffs',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'edit-profile' => [
                                'type' => Segment::class,
                                'label' => 'Update Profile',
                                'group' => 'Staffs',
                                'public' => 'user',
                                'options' => [
                                    'route' => '/edit-profile[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'edit-profile',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Staffs',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                            'change-password' => [
                                'type' => Segment::class,
                                'label' => 'Change password',
                                'group' => 'Staffs',
                                'public' => 'user',
                                'options' => [
                                    'route' => '/change-password',
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'change-password',
                                    ),
                                ],
                            ],
                            'email-forgot-password' => [
                                'type' => Segment::class,
                                'label' => 'Forgot password',
                                'group' => 'Staffs',
                                'public' => 'guest',
                                'options' => [
                                    'route' => '/email-forgot-password',
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'email-forgot-password',
                                    ),
                                ],
                            ],
                            'forgot-password' => [
                                'type' => Segment::class,
                                'label' => 'Forgot password',
                                'group' => 'Staffs',
                                'public' => 'guest',
                                'options' => [
                                    'route' => '/forgot-password',
                                    'defaults' => array(
                                        'controller' => StaffsController::class,
                                        'action' => 'forgot-password',
                                    ),
                                ],
                            ]
                        ]
                    ],
                    'notifications' => [
                        'type' => Segment::class,
                        'label' => 'Notifications',
                        'group' => 'Notifications',
                        'menu' => ['left'],
                        'icon' => 'fa fa-bullhorn',
                        'parent' => 'home/staffs',
                        'public'=>'user',
                        'position' => 3,
                        'level' => 1,
                        'options' => [
                            'route' => '/notifications',
                            'defaults' => [
                                'controller' => NotificationsController::class,
                                'action' => 'list',
                                'label' => 'Notifications',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Notifications',
                                'position' => 2,
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => NotificationsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Notifications',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => NotificationsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'read' => [
                                'type' => Segment::class,
                                'label' => 'Read',
                                'group' => 'Notifications',
                                'public' => 'user',
                                'options' => [
                                    'route' => '/read',
                                    'defaults' => array(
                                        'controller' => NotificationsController::class,
                                        'action' => 'read',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Notifications',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => NotificationsController::class,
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
