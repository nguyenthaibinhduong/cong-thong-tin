<?php

/*
 * @refs
 * - http://stackoverflow.com/questions/34962198/doctrine-generate-entities-command-produces-extra-src-gedmo-files-which-causes
 * - http://docs.doctrine-project.org/projects/doctrine-orm/en/latest/reference/configuration.html
 * - http://stackoverflow.com/questions/32505534/zf2-doctrine-multiple-connections-issue?rq=1
 * 
 * $this->service = BootstrapCli::getServiceManager()->get('ServiceRoute')
 * 
 */

namespace Application;

use Zend\ServiceManager\ServiceManager;
use Zend\Mvc\Service\ServiceManagerConfiguration;
use RuntimeException;

class BootstrapCli {

    protected static $application;

    public static function init() {
        // chdir(dirname(__DIR__));
        // include 'init_autoloader.php';
        self::$application = \Laminas\Mvc\Application::init(include 'config/cli.config.php');

//        $modulePath = static::findParentPath('module');
//        $vendorPath = static::findParentPath('vendor');
//        if (is_readable($vendorPath . '/autoload.php')) {
//            $loader = include $vendorPath . '/autoload.php';
//        } else {
//            throw new RuntimeException('Cannot locate autoload.php');
//        }
//
//        $config = [
//            'modules' => [
//                'Application',
//            ],
//            'module_listener_options' => [
//                'module_paths' => [
// $modulePath,
// $vendorPath
//                ]
//            ]
//        ];
//
//        $serviceManager = new ServiceManager(new ServiceManagerConfig());
//        $serviceManager->setService('ApplicationConfig', $config);
//        $serviceManager->get('ModuleManager')->loadModules();
//        static::$serviceManager = $serviceManager;
    }

    protected static function findParentPath($path) {
        $dir = __DIR__;
        $previousDir = '.';
        while (!is_dir($dir . '/' . $path)) {
            $dir = dirname($dir);
            if ($previousDir === $dir) {
                return false;
            }
            $previousDir = $dir;
        }
        return $dir . '/' . $path;
    }

    public static function getServiceManager() {
        return self::$application->getServiceManager();
    }

}
