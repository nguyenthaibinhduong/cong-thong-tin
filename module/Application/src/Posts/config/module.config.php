<?php

declare(strict_types=1);

use Laminas\Router\Http\Segment;
use Application\Posts\Controller\PostsController;
use Application\Posts\Controller\CategoriesController;
//use Application\Posts\Controller\CommentsController;
//use Application\Posts\Controller\TestimonialsController;
use Application\Posts\Controller\RssCategoriesController;
use Application\Posts\Controller\YoutubeRssCategoriesController;
use Application\Posts\Controller\PostVideoController;
use Application\Posts\Controller\PostPhotoController;
use Application\Posts\Controller\PostInfographicController;
use Application\Posts\Controller\PostEMagazineController;

//use Application\Posts\Controller\FaqsController;

return [
    // The following section is new and should be added to your file
    'router' => [
        'routes' => [
            'home' => [
                'child_routes' => [
                    'posts' => [
                        'type' => Segment::class,
                        'label' => 'Posts',
                        'group' => 'Posts',
                        'menu' => ['left'],
                        'icon' => 'fa fa-newspaper-o',
                        'parent' => '',
                        'level' => 0,
                        'position' => 2,
                        'options' => [
                            'route' => '/posts',
                            'label' => 'Danh sách tất cả tin tức',
                            'defaults' => array(
                                'controller' => PostsController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Posts',
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Posts',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'edit-own' => [
                                'type' => Segment::class,
                                'label' => 'Edit post if is the author',
                                'group' => 'Posts',
                                'options' => [
                                    'route' => '/edit-own[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'edit-own',
                                    ),
                                ],
                            ],
                            'approve' => [
                                'type' => Segment::class,
                                'label' => 'Review & approval',
                                'group' => 'Posts',
                                'options' => [
                                    'route' => '/approve[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'approve',
                                    ),
                                ],
                            ],
                            'translate' => [
                                'type' => Segment::class,
                                'label' => 'Translate',
                                'group' => 'Posts',
                                'public' => 'user',
                                'options' => [
                                    'route' => '/translate/:id/:lang',
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Posts',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostsController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'post-categories' => [
                        'type' => Segment::class,
                        'label' => 'Post Categories',
                        'group' => 'Post Categories',
                        'menu' => ['left'],
                        'parent' => 'home/posts',
                        'icon' => 'fa fa-bars',
                        'level' => 1,
                        'position' => 2,
                        'options' => [
                            'route' => '/post-categories',
                            'defaults' => array(
                                'controller' => CategoriesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Post Categories',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'translate' => [
                                'type' => Segment::class,
                                'label' => 'Translate',
                                'public' => 'user',
                                'group' => 'Post Categories',
                                'options' => [
                                    'route' => '/translate/:id/:lang',
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Post Categories',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Post Categories',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => CategoriesController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'feed-categories' => [
                        'type' => Segment::class,
                        'label' => 'Rss Categories',
                        'group' => 'Rss Categories',
                        'menu' => ['left'],
                        'parent' => 'home/posts',
                        'icon' => 'fa fa-bars',
                        'level' => 1,
                        'position' => 2,
                        'options' => [
                            'route' => '/feed-categories',
                            'defaults' => array(
                                'controller' => RssCategoriesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Rss Categories',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => RssCategoriesController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'translate' => [
                                'type' => Segment::class,
                                'label' => 'Translate',
                                'public' => 'user',
                                'group' => 'Rss Categories',
                                'options' => [
                                    'route' => '/translate/:id/:lang',
                                    'defaults' => array(
                                        'controller' => RssCategoriesController::class,
                                        'action' => 'translate',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Rss Categories',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => RssCategoriesController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Rss Categories',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => RssCategoriesController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'youtubefeed-channels' => [
                        'type' => Segment::class,
                        'label' => 'Youtube Rss Channels',
                        'group' => 'Youtube Rss Channels',
                        'menu' => ['left'],
                        'parent' => 'home/posts',
                        'icon' => 'fa fa-bars',
                        'level' => 1,
                        'position' => 3,
                        'options' => [
                            'route' => '/youtubefeed-channels',
                            'defaults' => array(
                                'controller' => YoutubeRssCategoriesController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Youtube Rss Channels',
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => array(
                                        'controller' => YoutubeRssCategoriesController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Youtube Rss Channels',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => YoutubeRssCategoriesController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Youtube Rss Channels',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => YoutubeRssCategoriesController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
//                    'faqs' => [
//                        'type' => 'Segment',
//                        'label' => 'Câu hỏi thường gặp',
//                        'group' => 'Câu hỏi thường gặp',
//                        'menu' => ['left'],
//                        'parent' => 'home/posts',
//                        'icon' => 'fa fa-question',
//                        'level' => 1,
//                        'position' => 3,
//                        'options' => [
//                            'route' => '/faqs',
//                            'defaults' => array(
//                                'controller' => FaqsController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => 'Segment',
//                                'label' => 'Add',
//                                'group' => 'Câu hỏi thường gặp',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => FaqsController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'translate' => [
//                                'type' => 'Segment',
//                                'label' => 'Translate',
//                                'public' => 'user',
//                                'group' => 'Câu hỏi thường gặp',
//                                'options' => [
//                                    'route' => '/translate/:id/:lang',
//                                    'defaults' => array(
//                                        'controller' => FaqsController::class,
//                                        'action' => 'translate',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => 'Segment',
//                                'label' => 'Edit',
//                                'group' => 'Câu hỏi thường gặp',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => FaqsController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => 'Segment',
//                                'label' => 'Delete',
//                                'group' => 'Câu hỏi thường gặp',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => FaqsController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
//                    'testimonials' => [
//                        'type' => 'Segment',
//                        'label' => 'Ý kiến khách hàng',
//                        'group' => 'Ý kiến khách hàng',
//                        'menu' => ['left'],
//                        'parent' => 'home/posts',
//                        'icon' => 'fa fa-question',
//                        'level' => 1,
//                        'position' => 5,
//                        'options' => [
//                            'route' => '/testimonials',
//                            'defaults' => array(
//                                'controller' => TestimonialsController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => 'Segment',
//                                'label' => 'Add',
//                                'group' => 'Ý kiến khách hàng',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => TestimonialsController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'translate' => [
//                                'type' => 'Segment',
//                                'label' => 'Translate',
//                                'public' => 'user',
//                                'group' => 'Ý kiến khách hàng',
//                                'options' => [
//                                    'route' => '/translate/:id/:lang',
//                                    'defaults' => array(
//                                        'controller' => TestimonialsController::class,
//                                        'action' => 'translate',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => 'Segment',
//                                'label' => 'Edit',
//                                'group' => 'Ý kiến khách hàng',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => TestimonialsController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => 'Segment',
//                                'label' => 'Delete',
//                                'group' => 'Ý kiến khách hàng',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => TestimonialsController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
//                    'partners' => [
//                        'type' => 'Segment',
//                        'label' => 'Đối tác kinh doanh',
//                        'group' => 'Đối tác kinh doanh',
//                        'menu' => ['left'],
//                        'parent' => 'home/posts',
//                        'icon' => 'fa fa-question',
//                        'level' => 1,
//                        'position' => 6,
//                        'options' => [
//                            'route' => '/partners',
//                            'defaults' => array(
//                                'controller' => PartnersController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => 'Segment',
//                                'label' => 'Add',
//                                'group' => 'Đối tác kinh doanh',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => PartnersController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => 'Segment',
//                                'label' => 'Edit',
//                                'group' => 'Đối tác kinh doanh',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => PartnersController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => 'Segment',
//                                'label' => 'Delete',
//                                'group' => 'Đối tác kinh doanh',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => PartnersController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
//                    'comments' => [
//                        'type' => Segment::class,
//                        'label' => 'Reviews & Comments',
//                        'group' => 'Reviews & Comments',
//                        'menu' => ['left'],
//                        'parent' => 'home',
//                        'icon' => 'fa fa-comments',
//                        'level' => 0,
//                        'position' => 10,
//                        'options' => [
//                            'route' => '/comments',
//                            'defaults' => array(
//                                'controller' => CommentsController::class,
//                                'action' => 'list',
//                            ),
//                        ],
//                        'may_terminate' => true,
//                        'child_routes' => [
//                            'add' => [
//                                'type' => Segment::class,
//                                'label' => 'Add',
//                                'group' => 'Reviews & Comments',
//                                'options' => [
//                                    'route' => '/add',
//                                    'defaults' => array(
//                                        'controller' => CommentsController::class,
//                                        'action' => 'add',
//                                    ),
//                                ],
//                            ],
//                            'edit' => [
//                                'type' => Segment::class,
//                                'label' => 'Edit',
//                                'group' => 'Reviews & Comments',
//                                'options' => [
//                                    'route' => '/edit[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => CommentsController::class,
//                                        'action' => 'edit',
//                                    ),
//                                ],
//                            ],
//                            'delete' => [
//                                'type' => Segment::class,
//                                'label' => 'Delete',
//                                'group' => 'Reviews & Comments',
//                                'options' => [
//                                    'route' => '/delete[/:id]',
//                                    'constraints' => [
//                                        'id' => '[0-9]*'
//                                    ],
//                                    'defaults' => array(
//                                        'controller' => CommentsController::class,
//                                        'action' => 'delete',
//                                    ),
//                                ],
//                            ],
//                        ]
//                    ],
                    'videos' => [
                        'type' => Segment::class,
                        'label' => 'Videos',
                        'group' => 'Videos',
                        'grouplabel' => 'Multimedia',
                        'menu' => ['left'],
                        'icon' => 'fa fa-video-camera',
                        'parent' => '',
                        'level' => 0,
                        'position' => 3,
                        'options' => [
                            'route' => '/videos',
                            'label' => 'Danh sách tin video',
                            'defaults' => array(
                                'controller' => PostVideoController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Videos',    
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostVideoController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Videos',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostVideoController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'edit-own' => [
                                'type' => Segment::class,
                                'label' => 'Edit post if is the author',
                                'group' => 'Videos',
                                'options' => [
                                    'route' => '/edit-own[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostVideoController::class,
                                        'action' => 'edit-own',
                                    ),
                                ],
                            ],
                            'approve' => [
                                'type' => Segment::class,
                                'label' => 'Review & approval',
                                'group' => 'Videos',
                                'options' => [
                                    'route' => '/approve[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostVideoController::class,
                                        'action' => 'approve',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Videos',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostVideoController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'photos' => [
                        'type' => Segment::class,
                        'label' => 'Photos',
                        'group' => 'Photos',
                        'menu' => ['left'],
                        'icon' => 'fa fa-video-camera',
                        'parent' => 'home/videos',
                        'level' => 1,
                        'position' => 2,
                        'options' => [
                            'route' => '/photos',
                            'label' => 'Thư viện ảnh',
                            'defaults' => array(
                                'controller' => PostPhotoController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Photos',    
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostPhotoController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Photos',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostPhotoController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'edit-own' => [
                                'type' => Segment::class,
                                'label' => 'Edit post if is the author',
                                'group' => 'Photos',
                                'options' => [
                                    'route' => '/edit-own[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostPhotoController::class,
                                        'action' => 'edit-own',
                                    ),
                                ],
                            ],
                            'approve' => [
                                'type' => Segment::class,
                                'label' => 'Review & approval',
                                'group' => 'Photos',
                                'options' => [
                                    'route' => '/approve[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostPhotoController::class,
                                        'action' => 'approve',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Photos',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostPhotoController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'infographics' => [
                        'type' => Segment::class,
                        'label' => 'Infographic',
                        'group' => 'Infographic',
                        'menu' => ['left'],
                        'icon' => 'fa fa-video-camera',
                        'parent' => 'home/videos',
                        'level' => 1,
                        'position' => 3,
                        'options' => [
                            'route' => '/infographics',
                            'label' => 'Infographic',
                            'defaults' => array(
                                'controller' => PostInfographicController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Infographic',    
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostInfographicController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Infographic',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostInfographicController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'edit-own' => [
                                'type' => Segment::class,
                                'label' => 'Edit post if is the author',
                                'group' => 'Infographic',
                                'options' => [
                                    'route' => '/edit-own[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostInfographicController::class,
                                        'action' => 'edit-own',
                                    ),
                                ],
                            ],
                            'approve' => [
                                'type' => Segment::class,
                                'label' => 'Review & approval',
                                'group' => 'Infographic',
                                'options' => [
                                    'route' => '/approve[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostInfographicController::class,
                                        'action' => 'approve',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Infographic',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostInfographicController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ],
                    'emagazines' => [
                        'type' => Segment::class,
                        'label' => 'Emagazines',
                        'group' => 'Emagazines',
                        'menu' => ['left'],
                        'icon' => 'fa fa-video-camera',
                        'parent' => 'home/videos',
                        'level' => 1,
                        'position' => 4,
                        'options' => [
                            'route' => '/emagazines',
                            'label' => 'Emagazines',
                            'defaults' => array(
                                'controller' => PostEMagazineController::class,
                                'action' => 'list',
                            ),
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => Segment::class,
                                'label' => 'Add',
                                'group' => 'Emagazines',    
                                'options' => [
                                    'route' => '/add',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostEMagazineController::class,
                                        'action' => 'add',
                                    ),
                                ],
                            ],
                            'edit' => [
                                'type' => Segment::class,
                                'label' => 'Edit',
                                'group' => 'Emagazines',
                                'options' => [
                                    'route' => '/edit[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostEMagazineController::class,
                                        'action' => 'edit',
                                    ),
                                ],
                            ],
                            'edit-own' => [
                                'type' => Segment::class,
                                'label' => 'Edit post if is the author',
                                'group' => 'Emagazines',
                                'options' => [
                                    'route' => '/edit-own[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostEMagazineController::class,
                                        'action' => 'edit-own',
                                    ),
                                ],
                            ],
                            'approve' => [
                                'type' => Segment::class,
                                'label' => 'Review & approval',
                                'group' => 'Emagazines',
                                'options' => [
                                    'route' => '/approve[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostEMagazineController::class,
                                        'action' => 'approve',
                                    ),
                                ],
                            ],
                            'delete' => [
                                'type' => Segment::class,
                                'label' => 'Delete',
                                'group' => 'Emagazines',
                                'options' => [
                                    'route' => '/delete[/:id]',
                                    'constraints' => [
                                        'id' => '[0-9]*'
                                    ],
                                    'defaults' => array(
                                        'controller' => PostEMagazineController::class,
                                        'action' => 'delete',
                                    ),
                                ],
                            ],
                        ]
                    ]
                ],
            ],
        ],
    ],
];
