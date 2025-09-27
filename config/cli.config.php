<?php

/**
 * If you need an environment-specific system or application configuration,
 * there is an example in the documentation
 * @see https://docs.zendframework.com/tutorials/advanced-config/#environment-specific-system-configuration
 * @see https://docs.zendframework.com/tutorials/advanced-config/#environment-specific-application-configuration
 */
if (!defined('APPLICATION_ENV')):
    $env = getenv('APPLICATION_ENV') ?: 'production';
else:
    $env = APPLICATION_ENV;
endif;
// Use the $env value to determine which modules to load
$modules = require __DIR__ . '/modules.config.php';
return [
    // This should be an array of module namespaces used in the application.
    'modules' => $modules,
    // These are various options for the listeners attached to the ModuleManager
    'module_listener_options' => [
        // This should be an array of paths in which modules reside.
        // If a string key is provided, the listener will consider that a module
        // namespace, the value of that key the specific path to that module's
        // Module class.
        'module_paths' => [
            './vendor',
        ],
        // An array of paths from which to glob configuration files after
        // modules are loaded. These effectively override configuration
        // provided by modules themselves. Paths may use GLOB_BRACE notation.
        'config_glob_paths' => [
            //'config/autoload/{,*.}{global,local}.php',
            sprintf('config/autoload/{,*.}{global,%s}.php', $env)
        ],
        // Whether or not to enable a configuration cache.
        // If enabled, the merged configuration will be cached and used in
        // subsequent requests.
        // Use the $env value to determine the state of the flag
        'config_cache_enabled' => FALSE, // ($env == 'production'),
        // The key used to create the configuration cache file name.
        'config_cache_key' => md5('bttop-cli0'),
        // Whether or not to enable a module class map cache.
        // If enabled, creates a module class map cache which will be used
        // by in future requests, to reduce the autoloading process.
        // Use the $env value to determine the state of the flag
        'module_map_cache_enabled' => FALSE, //($env == 'production'),
        // The key used to create the class map cache file name.
        'module_map_cache_key' => md5('bttop-cli1'),
        // The path in which to cache merged configuration.
        'cache_dir' => 'data/config',
        // Whether or not to enable modules dependency checking.
        // Enabled by default, prevents usage of modules that depend on other modules
        // that weren't loaded.
        // Use the $env value to determine the state of the flag
        'check_dependencies' => ($env != 'production'),
    ],
        // Used to create an own service manager. May contain one or more child arrays.
        // 'service_listener_options' => [
        //     [
        //         'service_manager' => $stringServiceManagerName,
        //         'config_key'      => $stringConfigKey,
        //         'interface'       => $stringOptionalInterface,
        //         'method'          => $stringRequiredMethodName,
        //     ],
        // ],
        // Initial configuration with which to seed the ServiceManager.
        // Should be compatible with Zend\ServiceManager\Config.
        // 'service_manager' => [],
];
