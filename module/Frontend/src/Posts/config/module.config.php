<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Frontend\Posts\Controller\PostsController;
use Frontend\Posts\Controller\VideosController;
use Frontend\Posts\Controller\PhotosController;
use Frontend\Posts\Controller\InfographicsController;
use Frontend\Posts\Controller\EmagazinesController;
return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'blogs' => [
                        'type' => Segment::class,
                        'priority' => 2,
                        'options' => [
                            'route' => 'tin-tuc[/:cate][/]',
                            'defaults' => array(
                                'controller' => PostsController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'blog' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => ':alias',
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'detail',
                                    ),
                                ]
                            ],
                        ]
                    ],
                    'videos' => [
                        'type' => Segment::class,
                        'priority' => 2,
                        'options' => [
                            'route' => 'videos[/:cate][/]',
                            'defaults' => array(
                                'controller' => VideosController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'video' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => ':alias',
                                    'defaults' => array(
                                        'controller' => VideosController::class,
                                        'action' => 'detail',
                                    ),
                                ]
                            ],
                        ]
                    ],
                    'photos' => [
                        'type' => Segment::class,
                        'priority' => 2,
                        'options' => [
                            'route' => 'photos[/:cate][/]',
                            'defaults' => array(
                                'controller' => PhotosController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'photo' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => ':alias',
                                    'defaults' => array(
                                        'controller' => PhotosController::class,
                                        'action' => 'detail',
                                    ),
                                ]
                            ],
                        ]
                    ],
                    'infographics' => [
                        'type' => Segment::class,
                        'priority' => 2,
                        'options' => [
                            'route' => 'infographics[/:cate][/]',
                            'defaults' => array(
                                'controller' => InfographicsController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'infographic' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => ':alias[/:layout]',
                                    'defaults' => array(
                                        'controller' => InfographicsController::class,
                                        'action' => 'detail',
                                        'layout'=>'infographic'
                                    ),
                                ]
                            ],
                        ]
                    ],
                    'emagazines' => [
                        'type' => Segment::class,
                        'priority' => 2,
                        'options' => [
                            'route' => 'emagazines[/:cate][/]',
                            'defaults' => array(
                                'controller' => EmagazinesController::class,
                                'action' => 'list',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'emagazine' => [
                                'type' => Segment::class,
                                'priority' => 1,
                                'options' => [
                                    'route' => ':alias',
                                    'defaults' => array(
                                        'controller' => EmagazinesController::class,
                                        'action' => 'detail',
                                    ),
                                ]
                            ],
                        ]
                    ],
                    'feeds' => [
                        'type' => Segment::class,
                        'priority' => 2,
                        'options' => [
                            'route' => 'feeds[/:cate][/]',
                            'defaults' => array(
                                'controller' => PostsController::class,
                                'action' => 'feeds',
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => []
                    ],
                    'get-post-comments' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => 'get-post-comments',
                            'defaults' => array(
                                'controller' => PostsController::class,
                                'action' => 'get-post-comments',
                            ),
                        ],
                    ],
                ],
            ],
        ],
    ],
];
