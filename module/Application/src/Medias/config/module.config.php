<?php
declare(strict_types=1);

use Laminas\Router\Http\Segment;
use AppKernel\Controller\Factory\DefaultControllerFactory;
use Application\Medias\Controller\MediasController;
$path = realpath(__DIR__ . '/../');
return [
    'view_manager' => [
        'template_path_stack' => [
            realpath(__DIR__ . '/../') . '/view',
            realpath(__DIR__ . '/../') . '/view/' . TEMPLATE_FOLDER
        ],
    ],
    'controllers' => [
        'factories' => [
            MediasController::class => DefaultControllerFactory::class,
        ],
        'initializers' => [],
    ],
    // The following section is new and should be added to your file
    'router' => [
        // Replace the default router with the Translator aware TreeRouteStack
        'router_class' => Laminas\Mvc\I18n\Router\TranslatorAwareTreeRouteStack::class,
        'routes' => [
            'home' => [
                'child_routes' => [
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
                                'controller' => MediasController::class,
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
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => MediasController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Medias',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => MediasController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Medias',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => MediasController::class,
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
