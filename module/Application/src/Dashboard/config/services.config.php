<?php

namespace Application\Dashboard;

/**
 * Zend Framework (http://framework.zend.com/)
 *
 * @link      http://github.com/zendframework/ZendSkeletonApplication for the canonical source repository
 * @copyright Copyright (c) 2005-2013 Zend Technologies USA Inc. (http://www.zend.com)
 * @license   http://framework.zend.com/license/new-bsd New BSD License
 */
return [
    'factories' => [
        'Laminas\Authentication\AuthenticationService' => function($sm) {
             $authService = $sm->get('doctrine.authenticationservice.orm_default');
            $storage = new \Laminas\Authentication\Storage\Session(AUTHENTICATION_ENV);
            $authService->setStorage($storage);
            return $authService;
        },
        'Logger' => \AppKernel\Controller\Factory\DefaultLoggerFactory::class,
//        'Logger' => function () {
//            $logger = new \Monolog\Logger('backend');
//            $stream = new \Monolog\Handler\StreamHandler(PATH_DATA . '/logs/' . date('Y-m-d') . '_backend.log', \Monolog\Logger::ERROR);
//            $formatter = new \Monolog\Formatter\LineFormatter(null, null, true, true); // 3rd param true = allowInlineLineBreaks
//            $stream->setFormatter($formatter);
//            $logger->pushHandler($stream);
//            return $logger;
//        },
    ],
];
