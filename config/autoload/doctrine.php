<?php

use Doctrine\DBAL\Tools\Console\Command\ImportCommand;
use Doctrine\Laminas\Hydrator\DoctrineObject;
use Doctrine\ORM\Tools\Console\Command;
use Doctrine\Persistence\Mapping\Driver\MappingDriverChain;
use DoctrineModule\Form\Element;
use DoctrineORMModule\CliConfigurator;
use DoctrineORMModule\Service;
use DoctrineORMModule\Yuml;

if (!defined("AUTHENTICATION_ENV")):
    require realpath(__DIR__ . '/../define.php');
endif;
$result = [
    'doctrine' => [
        'connection' => [
            // Configuration for service `doctrine.connection.orm_default` service
            'orm_default' => [
                // configuration instance to use. The retrieved service name will
                // be `doctrine.configuration.$thisSetting`
                'configuration' => 'orm_default',
                // event manager instance to use. The retrieved service name will
                // be `doctrine.eventmanager.$thisSetting`
                'eventmanager' => 'orm_default',
                // connection parameters, see
                // http://docs.doctrine-project.org/projects/doctrine-dbal/en/latest/reference/configuration.html
                'params' => [
                    'host' => 'localhost',
                    'port' => '3306',
                    'user' => 'username',
                    'password' => 'password',
                    'dbname' => 'database',
                ],
            ],
        ],
        // Configuration details for the ORM.
        // See http://docs.doctrine-project.org/en/latest/reference/configuration.html
        'configuration' => [
            // Configuration for service `doctrine.configuration.orm_default` service
            'orm_default' => [
                'entity_namespaces' => [
                    'AppEntity' => 'AppEntity', // alias => namespace thật
                ],
                // metadata cache instance to use. The retrieved service name will
                // be `doctrine.cache.$thisSetting`
                'metadata_cache' => 'filesystem',
                // DQL queries parsing cache instance to use. The retrieved service
                // name will be `doctrine.cache.$thisSetting`
                'query_cache' => 'filesystem',
                // ResultSet cache to use.  The retrieved service name will be
                // `doctrine.cache.$thisSetting`
                'result_cache' => 'filesystem',
                // Hydration cache to use.  The retrieved service name will be
                // `doctrine.cache.$thisSetting`
                'hydration_cache' => 'filesystem',
                // Mapping driver instance to use. Change this only if you don't want
                // to use the default chained driver. The retrieved service name will
                // be `doctrine.driver.$thisSetting`
                'driver' => 'orm_default',
                // Generate proxies automatically (turn off for production)
                'generate_proxies' => true,
                // directory where proxies will be stored. By default, this is in
                // the `data` directory of your application
                'proxy_dir' => PATH_DATA . '/DoctrineORMModule/Proxy',
                // namespace for generated proxy classes
                'proxy_namespace' => 'DoctrineORMModule\Proxy',
                // SQL filters. See http://docs.doctrine-project.org/en/latest/reference/filters.html
                'filters' => [],
                // Custom DQL functions.
                // You can grab common MySQL ones at https://github.com/beberlei/DoctrineExtensions
                // Further docs at http://docs.doctrine-project.org/en/latest/cookbook/dql-user-defined-functions.html
                'datetime_functions' => [],
                'string_functions' => [
                    'DATE_FORMAT' => AppKernel\DoctrineExtension\DQL\DateFormat::class,
                    'DAYOFWEEK' => AppKernel\DoctrineExtension\DQL\DayOfWeek::class,
                    'SUBSTRING_INDEX' => AppKernel\DoctrineExtension\DQL\SubstringIndex::class,
                    'FIND_IN_SET' => AppKernel\DoctrineExtension\DQL\FindInSet::class,
                    //                     'FIELD' => AppKernel\DoctrineExtension\DQL\Field,
                    //                     'MATCH_AGAINST' => \AppKernel\DoctrineExtension\DQL\MatchAgainstFunction::class,
                ],
                'numeric_functions' => array(
                    'RAND' => AppKernel\DoctrineExtension\DQL\Rand::class
                ),
                // Second level cache configuration (see doc to learn about configuration)
                'second_level_cache' => [
                    'enabled' => true,
                    'default_lifetime' => 86400,
                    'default_lock_lifetime' => 86400,
                    'file_lock_region_directory' => PATH_DATA . '/cache/level2',
                    //                'key_pattern' => '/^[a-zA-Z0-9_\+\-\[\]\.\\\\$#]*$/',
                    'regions' => [
                        'default_region' => [
                            'lifetime' => 86400,
                            'cache_provider' => 'filesystem',
                            //                            'key_pattern' => '/^[a-zA-Z0-9_\+\-\[\]\.\\\\$#]*$/',
                            'cache' => 'filesystem_cache',
                            //                            'usage' => 'READ_ONLY',
                            //                            'lock' => true,
                        ],
                        //         'My\FirstRegion\Name' => [
                        //             'lifetime' => 800,
                        //             'lock_lifetime' => 1000
                        //         ],
                        //         'My\SecondRegion\Name' => [
                        //             'lifetime' => 10,
                        //             'lock_lifetime' => 20
                        //                         ],
                    ],
                ],
            ],
        ],
        //        'cache' => [
        //            'filesystem_cache' => [
        //                'class' => \AppKernel\DoctrineCache\SecondLevelCacheConfigurationFactory::class,
        //                'file_permission' => false, // hoặc đặt là null
        //                'namespace' => 'doctrine_second_level',
        //                'directory' => PATH_DATA . '/data/cache',
        //            ],
        //        ],
        // Metadata Mapping driver configuration
        'driver' => [
            // defines an annotation driver with two paths, and names it `jobsin_annotation_driver`
            'minara_annotation_driver' => [
                'class' => Doctrine\ORM\Mapping\Driver\AnnotationDriver::class,
                'cache' => 'filesystem', //cache => 'filesystem',  <-- this will cache into the data/DoctrineModule
                'paths' => [
                    PATH_LIB . '/AppEntity'
                ],
            ],
            // default metadata driver, aggregates all other drivers into a single one.
            // Override `orm_default` only if you know what you're doing
            'orm_default' => [
                'class' => Doctrine\ORM\Mapping\Driver\DriverChain::class,
                'drivers' => [
                    // register `jobsin_annotation_driver` for any entity under namespace `My\Namespace`
                    'AppEntity\\' => 'minara_annotation_driver',
                    // 'CrawlerEntity\\' => 'jobsin_annotation_driver_crawler', // we can loading other entity right here, but we should separate to other section as below
                ],
            ],
        ],
        // Entity Manager instantiation settings
        'entitymanager' => [
            // configuration for the `doctrine.entitymanager.orm_default` service
            'orm_default' => [
                // connection instance to use. The retrieved service name will
                // be `doctrine.connection.$thisSetting`
                'connection' => 'orm_default',
                // configuration instance to use. The retrieved service name will
                // be `doctrine.configuration.$thisSetting`
                'configuration' => 'orm_default',
            ],
        ],
        'eventmanager' => [
            // configuration for the `doctrine.eventmanager.orm_default` service
            'orm_default' => [],
        ],
        // SQL logger collector, used when Laminas\DeveloperTools and its toolbar are active
        'sql_logger_collector' => [
            // configuration for the `doctrine.sql_logger_collector.orm_default` service
            'orm_default' => [],
        ],
        // mappings collector, used when Laminas\DeveloperTools and its toolbar are active
        'mapping_collector' => [
            // configuration for the `doctrine.sql_logger_collector.orm_default` service
            'orm_default' => [],
        ],
        // entity resolver configuration, allows mapping associations to interfaces
        'entity_resolver' => [
            // configuration for the `doctrine.entity_resolver.orm_default` service
            'orm_default' => [],
        ],
        // authentication service configuration
        'authentication' => [
            // configuration for the `doctrine.authentication.orm_default` authentication service
            'orm_default' => [
                'object_manager' => \Doctrine\ORM\EntityManager::class,
                'identity_class' => AUTHENTICATION_ENV,
                'identity_property' => 'username',
                'credential_property' => 'password'
            ], // Try to use new way to define a array In PHP 5.4
        ],
        // migrations configuration
        'migrations_configuration' => [
            'orm_default' => [
                'table_storage' => [
                    'table_name' => 'DoctrineMigrationVersions',
                    'version_column_name' => 'version',
                    'version_column_length' => 191,
                    'executed_at_column_name' => 'executedAt',
                    'execution_time_column_name' => 'executionTime',
                ],
                'migrations_paths' => [],
                'migrations' => [],
                'all_or_nothing' => false,
                'check_database_platform' => true,
                // 'organize_migrations' => 'year', // year or year_and_month or leave unchanged for default
                'custom_template' => null,
                'dependency_factory_services' => [],
            ],
        ],
        // migrations commands base config
        'migrations_cmd' => [
            'current' => [],
            'dumpschema' => [],
            'diff' => [],
            'generate' => [],
            'execute' => [],
            'latest' => [],
            'list' => [],
            'migrate' => [],
            'rollup' => [],
            'status' => [],
            'syncmetadatastorage' => [],
            'uptodate' => [],
            'version' => [],
        ],
    ],
    'service_manager' => [
        'factories' => [
            CliConfigurator::class => Service\CliConfiguratorFactory::class,
            'Doctrine\ORM\EntityManager' => Service\EntityManagerAliasCompatFactory::class,
            // DBAL commands
            'doctrine.dbal_cmd.runsql' => Service\RunSqlCommandFactory::class,
            'doctrine.dbal_cmd.reserved_words' => Service\ReservedWordsCommandFactory::class,
            'doctrine.cache.configuration.orm_default' => \AppKernel\DoctrineCache\SecondLevelCacheConfigurationFactory::class,
        ],
        'invokables' => [
            // ORM Commands
            'doctrine.orm_cmd.clear_cache_metadata' => Command\ClearCache\MetadataCommand::class,
            'doctrine.orm_cmd.clear_cache_result' => Command\ClearCache\ResultCommand::class,
            'doctrine.orm_cmd.clear_cache_query' => Command\ClearCache\QueryCommand::class,
            'doctrine.orm_cmd.schema_tool_create' => Command\SchemaTool\CreateCommand::class,
            'doctrine.orm_cmd.schema_tool_update' => Command\SchemaTool\UpdateCommand::class,
            'doctrine.orm_cmd.schema_tool_drop' => Command\SchemaTool\DropCommand::class,
            'doctrine.orm_cmd.convert_d1_schema' => Command\ConvertDoctrine1SchemaCommand::class,
            'doctrine.orm_cmd.generate_entities' => Command\GenerateEntitiesCommand::class,
            'doctrine.orm_cmd.generate_proxies' => Command\GenerateProxiesCommand::class,
            'doctrine.orm_cmd.convert_mapping' => Command\ConvertMappingCommand::class,
            'doctrine.orm_cmd.run_dql' => Command\RunDqlCommand::class,
            'doctrine.orm_cmd.validate_schema' => Command\ValidateSchemaCommand::class,
            'doctrine.orm_cmd.info' => Command\InfoCommand::class,
            'doctrine.orm_cmd.ensure_production_settings' => Command\EnsureProductionSettingsCommand::class,
            'doctrine.orm_cmd.generate_repositories' => Command\GenerateRepositoriesCommand::class,
        ],
    ],
    // Factory mappings - used to define which factory to use to instantiate a particular doctrine
    // service type
    'doctrine_factories' => [
        'connection' => Service\DBALConnectionFactory::class,
        'configuration' => Service\ConfigurationFactory::class,
        'entitymanager' => Service\EntityManagerFactory::class,
        'entity_resolver' => Service\EntityResolverFactory::class,
        'sql_logger_collector' => Service\SQLLoggerCollectorFactory::class,
        'mapping_collector' => Service\MappingCollectorFactory::class,
        'migrations_cmd' => Service\MigrationsCommandFactory::class,
    ],
    // Laminas\Form\FormElementManager configuration
    'form_elements' => [
        'aliases' => [
            'objectselect' => Element\ObjectSelect::class,
            'objectradio' => Element\ObjectRadio::class,
            'objectmulticheckbox' => Element\ObjectMultiCheckbox::class,
        ],
        'factories' => [
            Element\ObjectSelect::class => Service\ObjectSelectFactory::class,
            Element\ObjectRadio::class => Service\ObjectRadioFactory::class,
            Element\ObjectMultiCheckbox::class => Service\ObjectMultiCheckboxFactory::class,
        ],
    ],
    'hydrators' => [
        'factories' => [
            DoctrineObject::class => Service\DoctrineObjectHydratorFactory::class,
        ],
    ],
    ////////////////////////////////////////////////////////////////////
    // `laminas/laminas-developer-tools` specific settings            //
    // ignore these if you're not developing additional features for  //
    // laminas developer tools                                        //
    ////////////////////////////////////////////////////////////////////
    'router' => [
        'routes' => [
            'doctrine_orm_module_yuml' => [
                'type' => 'literal',
                'options' => [
                    'route' => '/ocra_service_manager_yuml',
                    'defaults' => [
                        'controller' => Yuml\YumlController::class,
                        'action' => 'index',
                    ],
                ],
            ],
        ],
    ],
    'view_manager' => [
        'template_map' => [
            'laminas-developer-tools/toolbar/doctrine-orm-queries'
            => __DIR__ . '/../view/laminas-developer-tools/toolbar/doctrine-orm-queries.phtml',
            'laminas-developer-tools/toolbar/doctrine-orm-mappings'
            => __DIR__ . '/../view/laminas-developer-tools/toolbar/doctrine-orm-mappings.phtml',
        ],
    ],
    'laminas-developer-tools' => [
        'profiler' => [
            'collectors' => [
                'doctrine.sql_logger_collector.orm_default' => 'doctrine.sql_logger_collector.orm_default',
                'doctrine.mapping_collector.orm_default' => 'doctrine.mapping_collector.orm_default',
            ],
        ],
        'toolbar' => [
            'entries' => [
                'doctrine.sql_logger_collector.orm_default' => 'laminas-developer-tools/toolbar/doctrine-orm-queries',
                'doctrine.mapping_collector.orm_default' => 'laminas-developer-tools/toolbar/doctrine-orm-mappings',
            ],
        ],
    ],
];

if (class_exists(ImportCommand::class)) {
    $result['service_manager']['invokables']['doctrine.dbal_cmd.import'] = ImportCommand::class;
}

return $result;
