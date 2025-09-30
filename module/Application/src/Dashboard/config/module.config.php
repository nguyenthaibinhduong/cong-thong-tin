<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Dashboard\Controller\IndexController;

return [
    'router' => [
        'translator_text_domain' => 'dashboard-admin',
        'routes' => [
            'home' => [
                'may_terminate' => true,
                'type' => Segment::class,
                'label' => 'Dashboard',
                'public' => 'guest',
                'menu' => ['left'],
                'parent' => '',
                'position' => 1,
                'level' => 1,
                'icon' => 'fa fa-dashboard',
                'options' => [
                    'route' => '/admin',
                    'defaults' => [
                        'module' => 'Dashboard',
                        'controller' => IndexController::class,
                        'action' => 'index',
                        'homeroute' => 'admin',
                    ],
                ],
                'child_routes' => [
//                    'import-post' => [
//                        'type' => Segment::class,
//                        'label' => 'Nhập bài viết từ wordpress',
//                        'options' => [
//                            'route' => '/import-post',
//                            'defaults' => [
//                                'module' => 'Dashboard',
//                                'controller' => IndexController::class,
//                                'action' => 'import-post',
//                            ],
//                        ],
//                    ],
//                    'add-ex' => [
//                        'type' => Segment::class,
//                        'label' => 'Thêm post exceprt',
//                        'options' => [
//                            'route' => '/add-ex',
//                            'defaults' => [
//                                'module' => 'Dashboard',
//                                'controller' => IndexController::class,
//                                'action' => 'add-ex',
//                            ],
//                        ],
//                    ],
                    'switch-language' => [
                        'type' => Segment::class,
                        'public' => 'guest',
//                        'priority' => 2,
                        'options' => [
                            'route' => 'switch-language/:lang',
                            'defaults' => [
                                'controller' => IndexController::class,
                                'action' => 'switch-language',
                            ],
                        ],
                    ],
                    'visitor-statistic' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'label' => 'Thống kê truy cập',
                        'public' => 'user',
                        'menu' => ['left'],
                        'parent' => 'home',
                        'position' => 1,
                        'level' => 2,
                        'options' => [
                            'route' => '/visitor-statistic',
                            'defaults' => [
                                'controller' => IndexController::class,
                                'action' => 'visitor-statistic',
                            ],
                        ],
                    ],
//                    'orders-statistic' => [
//                        'type' => Segment::class,
////                        'priority' => 2,
//                        'label' => 'Thống kê đơn hàng',
//                        'menu' => ['left'],
//                        'parent' => 'home',
//                        'position' => 1,
//                        'level' => 2,
//                        'options' => [
//                            'route' => '/orders-statistic',
//                            'defaults' => [
//                                'controller' => IndexController::class,
//                                'action' => 'orders-statistic',
//                            ],
//                        ],
//                    ],
//                    'add-ex' => [
//                        'type' => Segment::class,
//                        'label' => 'Thêm post exceprt',
//                        'options' => [
//                            'route' => '/add-ex',
//                            'defaults' => [
//                                'module' => 'Dashboard',
//                                'controller' => IndexController::class,
//                                'action' => 'add-ex',
//                            ],
//                        ],
//                    ]
                ]
            ],
        ],
    ],
];

