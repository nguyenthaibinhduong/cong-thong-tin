<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Frontend\Delegates\Controller\DelegatesController;

return [
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'delegates' => [
                        'type' => Segment::class,
                        'priority' => 3,
                        'options' => [

                            'route' => 'bo-may-to-chuc[/:committee_alias[/:term_alias]]',
                            'defaults' => array(
                                'controller' => DelegatesController::class,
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
                                        'controller' => DelegatesController::class,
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