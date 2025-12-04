<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Frontend\Delegates\Controller\DelegatesController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'delegates' => [
                        'type' => Segment::class,
                        'priority' => 3,
                        'options' => [
                            // Thay đổi route để nhận alias của Committee và Term
                            // Route: bo-may-to-chuc[/alias-committee/alias-term]
                            'route' => 'bo-may-to-chuc[/:committee_alias[/:term_alias]]',
                            'defaults' => array(
                                'controller' => DelegatesController::class,
                                // Đổi action thành 'delegates' để xử lý danh sách đại biểu
                                'action' => 'list', 
                                'cate' => 'c'
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            // Existing download route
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