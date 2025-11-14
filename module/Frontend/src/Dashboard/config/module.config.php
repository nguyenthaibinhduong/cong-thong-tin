<?php

declare(strict_types = 1);

use Laminas\Router\Http\Segment;
use Frontend\Dashboard\Controller\IndexController;
return [
    'router' => [
        'translator_text_domain' => 'dashboard',
        'routes' => [
            'home' => [
                'type' => Segment::class,
                'priority' => 1,
                'options' => [
                    'route' => '/',
                    'defaults' => [
                        'controller' =>IndexController::class,
                        'action' => 'index',
                    ],
                ],
                'may_terminate' => true,
                'child_routes' => [
                    'contact' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'lien-he',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'contact',
                            ],
                        ],
                    ],
                   
//                    'reflect' => [
//                        'type' => Segment::class,
////                        'priority' => 2,
//                        'options' => [
//                            'route' => 'hoi-dap',
//                            'defaults' => [
//                                'controller' =>IndexController::class,
//                                'action' => 'reflect',
//                            ],
//                        ],
//                    ],
//                    'comments' => [
//                        'type' => Segment::class,
////                        'priority' => 2,
//                        'options' => [
//                            'route' => 'gop-y',
//                            'defaults' => [
//                                'controller' =>IndexController::class,
//                                'action' => 'comments',
//                            ],
//                        ],
//                    ],
                   
                    'search' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'search',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'search',
                            ],
                        ],
                    ],
                    'ever-callback' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'ever-callback',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'ever-callback',
                            ],
                        ],
                    ],
                    'test' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'test',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'test',
                            ],
                        ],
                    ],
                    'send-reply' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'gui-tra-loi',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'send-reply',
                            ],
                        ],
                    ],
                    'create-lead' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'create-lead',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'create-lead',
                            ],
                        ],
                    ],
                    'sitemap' => [
                        'type' => 'Segment',
                        'options' => [
                            'route' => 'sitemap[/:type][.xml]',
                            'defaults' => array(
                                'controller' =>IndexController::class,
                                'action' => 'sitemap',
                                'type' => ''
                            ),
                        ],
                    ],
                    'switch-language' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'switch-language/:lang',
                            'defaults' => array(
                                'lang' => 'vi', //default
                            ),
                            'constraints' => array(
                                'lang' => '(vi|en)?',
                            ),
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'switch-language',
                            ],
                        ],
                    ],
                    'statistic' => [
                        'type' => Segment::class,
//                        'priority' => 2,
                        'options' => [
                            'route' => 'statistic',
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'statistic',
                            ],
                        ],
                    ],
                    'page' => [
                        'type' => Segment::class,
                        'priority' => -100,
                        'options' => [
                            'route' => '[:pagealias][/]',
//                            'constraints' => array(
//                                'pagealias' => '[a-zA-Z][a-zA-Z0-9_-]*',
//                            ),
                            'defaults' => [
                                'controller' =>IndexController::class,
                                'action' => 'index',
                                'pagealias' => ''
                            ],
                        ],
                    ],
                ]
            ],
        ],
    ],
];
