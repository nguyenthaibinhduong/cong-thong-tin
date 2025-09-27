<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Api\V1\Dashboard\Controller\IndexController;

return [
    'router' => [
        'routes' => [
            'api' => [
                'may_terminate' => true,
                'type' => Segment::class,
                'options' => [
                    'route' => '/api/:version',
                    'defaults' => [
                        'module' => 'Dashboard',
                        'controller' => IndexController::class,
                        'action' => 'index',
                        'version'=>'v1',
                        'homeroute' => 'api',
                    ],
                ],
                'child_routes' => [
                    'home' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/home',
                            'defaults' => array(
                                'controller' => IndexController::class,
                                'action' => 'home',
                            ),
                        ],
                    ],
                    'g' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/g/:action',
                            'defaults' => array(
                                'controller' => IndexController::class,
                                'action' => 'home',
                            ),
                        ],
                    ],
                ]
            ],
        ],
    ],
];
