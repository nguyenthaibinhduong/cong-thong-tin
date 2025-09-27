<?php

/**
 * If you need an environment-specific system or application configuration,
 * there is an example in the documentation
 * @see https://docs.laminas.dev/tutorials/advanced-config/#environment-specific-system-configuration
 * @see https://docs.laminas.dev/tutorials/advanced-config/#environment-specific-application-configuration
 */
require __DIR__.'/define.php';

$modules = require __DIR__ . '/modules.config.php';
//$modules[]='Frontend';
$modules[]='Api\V1\Dashboard';
if (!defined('APPLICATION_ENV')):
    $env = getenv('APPLICATION_ENV') ?: 'production';
else:
    $env = APPLICATION_ENV;
endif;

return [
    // Retrieve list of modules used in this application.
    'modules' => $modules,
    
    // These are various options for the listeners attached to the ModuleManager
    'module_listener_options' => [
        // use composer autoloader instead of laminas-loader
        'use_laminas_loader' => true,
        
        // An array of paths from which to glob configuration files after
        // modules are loaded. These effectively override configuration
        // provided by modules themselves. Paths may use GLOB_BRACE notation.
        'config_glob_paths' => [
//            realpath(__DIR__) . '/autoload/{{,*.}global,{,*.}local}.php',
            sprintf(realpath(__DIR__) . '/autoload/{{,*.}global,{,*.}%s,{,*.}local}.php', $env),
        ],

        // Whether or not to enable a configuration cache.
        // If enabled, the merged configuration will be cached and used in
        // subsequent requests.
        'config_cache_enabled' => APPLICATION_ENV=='production',

        // The key used to create the configuration cache file name.
        'config_cache_key' => 'api.config.cache',

        // Whether or not to enable a module class map cache.
        // If enabled, creates a module class map cache which will be used
        // by in future requests, to reduce the autoloading process.
        'module_map_cache_enabled' => APPLICATION_ENV=='production',

        // The key used to create the class map cache file name.
        'module_map_cache_key' => 'api.module.cache',

        // The path in which to cache merged configuration.
        'cache_dir' => 'data/config/',

        // Whether or not to enable modules dependency checking.
        // Enabled by default, prevents usage of modules that depend on other modules
        // that weren't loaded.
        // 'check_dependencies' => true,
    ],
];
