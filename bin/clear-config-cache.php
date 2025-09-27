<?php

declare(strict_types=1);

use Laminas\ModuleManager\Listener\ListenerOptions;

chdir(__DIR__ . '/../');

require 'vendor/autoload.php';

$folderDomains = ['default'];
defined("PATH_ROOT") || define("PATH_ROOT", realpath(dirname(__FILE__) . '/../public'));
$configFiles = [];
foreach ($folderDomains as $folderDomain):
    if (is_file(PATH_ROOT . '/../config/application-' . $folderDomain . '.config.php')):
        $configFiles[] = 'config/application-' . $folderDomain . '.config.php';
    else:
        if (!in_array('config/application.config.php', $configFiles)):
            $configFiles[] = 'config/application.config.php';
        endif;

    endif;
    if (is_file(PATH_ROOT . '/../config/frontend-' . $folderDomain . '.config.php')):
        $configFiles[] = 'config/frontend-' . $folderDomain . '.config.php';
    else:
        if (!in_array('config/frontend.config.php', $configFiles)):
            $configFiles[] = 'config/frontend.config.php';
        endif;
    endif;
endforeach;

foreach ($configFiles as $configFile):
    $config = include $configFile;

    if (!isset($config['module_listener_options'])) {
        echo "No module listener options found. Can not determine config cache location." . PHP_EOL;
        continue;
    }

    $options = new ListenerOptions($config['module_listener_options']);
    $configCacheFile = $options->getConfigCacheFile();

    if (!is_file($configCacheFile)):
        printf(
                "Configured config cache file '%s' not found%s",
                $configCacheFile,
                PHP_EOL
        );
        continue;
    else:
        if (false === unlink($configCacheFile)) {
            printf(
                    "Error removing config cache file '%s'%s",
                    $configCacheFile,
                    PHP_EOL
            );
            continue;
        }

        printf(
                "Removed configured config cache file '%s'%s",
                $configCacheFile,
                PHP_EOL
        );
    endif;
endforeach;
exit(0);

