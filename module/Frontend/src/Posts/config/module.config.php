<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Frontend\Posts\Controller\PostsController;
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
