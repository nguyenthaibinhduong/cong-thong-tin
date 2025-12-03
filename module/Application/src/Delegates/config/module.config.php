<?php
declare(strict_types=1);

use Laminas\Router\Http\Segment;
use AppKernel\Controller\Factory\DefaultControllerFactory;
use Application\Delegates\Controller\DelegatesController; // Controller mới
use Application\Delegates\Controller\TermsController; // Controller mới cho Nhiệm kỳ

// Giả sử $path đã được định nghĩa đúng cách (hoặc bạn có thể xóa nó nếu không dùng)
// $path = realpath(__DIR__ . '/../');

return [
    'view_manager' => [
        'template_path_stack' => [
            // Cần đảm bảo đường dẫn template đúng với module mới
            realpath(__DIR__ . '/../') . '/view',
            realpath(__DIR__ . '/../') . '/view/' . TEMPLATE_FOLDER
        ],
    ],
    
    // --- 1. Cấu hình Controller Factories ---
    'controllers' => [
        'factories' => [
            // Định nghĩa factory cho các Controller mới
            DelegatesController::class => DefaultControllerFactory::class,
            TermsController::class => DefaultControllerFactory::class,
        ],
        'initializers' => [],
    ],
    
    // --- 2. Cấu hình Routes (Đường dẫn) ---
    'router' => [
        // Giữ nguyên TranslatorAwareTreeRouteStack cho I18n
        'router_class' => Laminas\Mvc\I18n\Router\TranslatorAwareTreeRouteStack::class,
        'routes' => [
            'home' => [
                'child_routes' => [
                    
                    // =======================================================
                    // ROUTE CHO QUẢN LÝ NHIỆM KỲ (AppTerms)
                    // =======================================================
                    'terms' => [
                        'type' => Segment::class,
                        'label' => 'Quản lý Nhiệm kỳ',
                        'group' => 'Delegates',
                        'menu' => ['left'], // Hiển thị trong menu trái
                        'icon' => 'fa fa-calendar-check-o',
                        'level' => 0,
                        'position' => 15, // Vị trí sau Medias (11)
                        'options' => [
                            'route' => '/terms',
                            'defaults' => array(
                                'controller' => TermsController::class,
                                'action' => 'list', // Mặc định là listAction
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => ['action' => 'add'],
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => ['action' => 'edit'],
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => ['action' => 'delete'],
                                ],
                            ],
                        ],
                    ],
                    
                    // =======================================================
                    // ROUTE CHO QUẢN LÝ ĐẠI BIỂU (AppDelegates)
                    // =======================================================
                    'delegates' => [
                        'type' => Segment::class,
                        'label' => 'Quản lý Đại biểu',
                        'group' => 'Delegates',
                        'menu' => ['left'], // Hiển thị trong menu trái
                        'icon' => 'fa fa-users',
                        'level' => 0,
                        'position' => 16,
                        'options' => [
                            'route' => '/delegates',
                            'defaults' => array(
                                'controller' => DelegatesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => ['action' => 'add'],
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => ['action' => 'edit'],
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => ['id' => '[0-9]+'],
                                    'defaults' => ['action' => 'delete'],
                                ],
                            ],
                        ],
                    ],

                    // Giữ nguyên Route Medias (hoặc di chuyển sang file config của module Medias)
                    'medias' => [
                        'type' => Segment::class,
                        'label' => 'Medias',
                        'group' => 'Medias',
                        'menu' => ['left'],
                        'icon' => 'fa fa-picture-o',
                        'level' => 0,
                        'position' => 11,
                        'options' => [
                            'route' => '/medias',
                            'defaults' => array(
                                'controller' => Application\Medias\Controller\MediasController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Medias',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => ['id' => '[0-9]*'],
                                    'defaults' => ['action' => 'add'],
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Medias',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => ['id' => '[0-9]*'],
                                    'defaults' => ['action' => 'edit'],
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Medias',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => ['id' => '[0-9]*'],
                                    'defaults' => ['action' => 'delete'],
                                ],
                            ],
                        ],
                    ],
                    
                ],
            ],
        ],
    ],
];