<?php

/**
 * http://stackoverflow.com/questions/20202052/how-to-set-up-zfcuser-with-doctrine-orm-on-zend-framework-2
 * http://marco-pivetta.com/doctrine-orm-zf2-tutorial/#/21
 * http://samminds.com/2013/03/zfcuser-bjyauthorize-and-doctrine-working-together/
 * https://github.com/doctrine/DoctrineORMModule/blob/master/docs/configuration.md
 * 
 * 
 * https://github.com/doctrine/DoctrineORMModule
 * Registered Service names
 * doctrine.connection.orm_default: a Doctrine\DBAL\Connection instance
 * doctrine.configuration.orm_default: a Doctrine\ORM\Configuration instance
 * doctrine.driver.orm_default: default mapping driver instance
 * doctrine.entitymanager.orm_default: the Doctrine\ORM\EntityManager instance
 * Doctrine\ORM\EntityManager: an alias of doctrine.entitymanager.orm_default
 * doctrine.eventmanager.orm_default: the Doctrine\EventManager instance
 */
//use DoctrineModule\Cache\LaminasStorageCache;

$defaultDoctrine = require __DIR__ . '/doctrine.php';
$devDoctrine = [
    'doctrine' =>
    [
        'connection' => [
            'orm_default' => [
                'params' => [
                    'host' => 'localhost',
                    'port' => '3306',
                    'user' => 'root',
                    'password' => 'Root@2022',
                    'dbname' => 'congthongtin',
                    'charset' => 'utf8mb4', // extra
                    'driverOptions' => [
                        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES \'utf8mb4\''
                    ],
                ]
            ]
        ],
        'configuration' => [
            'orm_default' => [
                'metadata_cache' =>'filesystem',
                'query_cache' => 'filesystem',
                'result_cache' => 'filesystem',
                'hydration_cache' => 'filesystem',
            ]
        ]
    ]
];

$doctrine = [
    'doctrine' => array_merge(
            $defaultDoctrine['doctrine'],
            [
        'connection' => array_merge($defaultDoctrine['doctrine']['connection'], $devDoctrine['doctrine']['connection']),
        'configuration' => [
            'orm_default' => array_merge($defaultDoctrine['doctrine']['configuration']['orm_default'], $devDoctrine['doctrine']['configuration']['orm_default'])
        ]
    ]
    )
];
return $doctrine;
