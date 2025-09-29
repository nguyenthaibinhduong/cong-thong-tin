<?php

/**
 * Global Configuration Override
 *
 * You can use this file for overriding configuration values from modules, etc.
 * You would place values in here that are agnostic to the environment and not
 * sensitive to security.
 *
 * NOTE: In practice, this file will typically be INCLUDED in your source
 * control, so do not include passwords or other sensitive information in this
 * file.
 */
if (!defined("AUTHENTICATION_ENV")):
    require realpath(__DIR__ . '/../define.php');
endif;

use AppKernel\Controller\Factory\DefaultControllerFactory;
use AppKernel\View\Helper\Config\ConfigHelper;
use AppKernel\View\Helper\Content\ContentHelper;
use AppKernel\View\Helper\Utils\UtilsHelper;
use AppKernel\View\Helper\Entity\EntityHelper;
use AppKernel\View\Helper\User\UserHelper;
use AppKernel\View\Helper\Media\MediaHelper;

return [
    'translator' => [
        'locale' => 'vi_VN',
        'translation_file_patterns' => [
            [
                'type' => 'phparray',
                'base_dir' => PATH_ROOT . '/languages',
                'pattern' => '%s.php',
                'text_domain' => 'default',
            ],
        ],
        'languages' => [
            'vi' => [
                'long_code' => 'vi_VN',
                'title' => 'Việt Nam',
                'flag' => '/assets/images/vi.jpg'
            ],
            'en' => [
                'long_code' => 'en_US',
                'title' => 'English',
                'flag' => '/assets/images/en.jpg'
            ]

        ]
    ],
    'view_helpers' => [
        'factories' => [
            ConfigHelper::class => DefaultControllerFactory::class,
            ContentHelper::class => DefaultControllerFactory::class,
            UtilsHelper::class => DefaultControllerFactory::class,
            EntityHelper::class => DefaultControllerFactory::class,
            UserHelper::class => DefaultControllerFactory::class,
            MediaHelper::class => DefaultControllerFactory::class,
        ],
        'aliases' => [
            'Config' => ConfigHelper::class,
            'Content' => ContentHelper::class,
            'Utils' => UtilsHelper::class,
            'Entity' => EntityHelper::class,
            'User' => UserHelper::class,
            'Media' => MediaHelper::class,
        ],
    ],
    'service_manager' => [
        'abstract_factories' => [
//            Laminas\Cache\Service\StorageCacheAbstractServiceFactory::class,
//            Laminas\Log\LoggerAbstractServiceFactory::class,
        ],
        'factories' => [
            'MvcTranslator' => \Laminas\I18n\Translator\TranslatorServiceFactory::class,
            'ConfigFactory' => \Laminas\Mvc\Service\ConfigFactory::class
        ],
        'aliases' => [
            'translator' => 'MvcTranslator',
            'Config' => 'ConfigFactory'
        ],
    ],
    'caches' => [
        // Tên service cache của DoctrineModule (hoặc doctrine.cache.filesystem)
        'doctrinemodule.cache.filesystem' => [
//            'adapter' => 'filesystem', // Sử dụng Filesystem adapter
            'options' => [
                'cache_dir' => PATH_DATA . '/cache', // Thư mục cache
//                'key_pattern' => '/^[\s\S]*$/', // Mẫu cho phép mọi ký tự (phá vỡ kiểm tra)
                'key_pattern' => '/^[a-zA-Z0-9_\+\-\[\]\.\\\\$#]*$/', // Mẫu cho phép mọi ký tự (phá vỡ kiểm tra)
            ],
        ],
    ],
];
