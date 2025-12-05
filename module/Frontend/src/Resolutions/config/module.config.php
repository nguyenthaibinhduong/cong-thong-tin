<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Frontend\Resolutions\Controller\ResolutionsController;
return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'resolutions' => [
                        'type' => Segment::class,
                        'priority' => 3,
                        'options' => [
                            'route' => 'nghi-quyet[/]',
                            'defaults' => array(
                                'controller' => ResolutionsController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'download' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => 'tai-xuong/:alias',
                                    'defaults' => array(
                                        'controller' => ResolutionsController::class,
                                        'action' => 'download',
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
