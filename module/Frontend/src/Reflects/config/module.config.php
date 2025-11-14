<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Frontend\Reflects\Controller\ReflectsController;
return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'reflects' => [
                        'type' => Segment::class,
                        'priority' => 3,
                        'options' => [
                            'route' => 'hoi-dap[/]',
                            'defaults' => array(
                                'controller' => ReflectsController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'reflect' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => ':alias',
                                    'defaults' => array(
                                        'controller' => ReflectsController::class,
                                        'action' => 'detail',
                                    ),
                                ]
                            ],
                            'form' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => 'form',
                                    'defaults' => array(
                                        'controller' => ReflectsController::class,
                                        'action' => 'form',
                                    ),
                                ]
                            ],
                        ]
                    ],
                ],
            ],
        ],
    ],
];
