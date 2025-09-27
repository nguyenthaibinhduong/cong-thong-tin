<?php

/**
 * @refs:
 * - http://stackoverflow.com/questions/34962198/doctrine-generate-entities-command-produces-extra-src-gedmo-files-which-causes
 * 
 */
use Application\BootstrapCli;

require_once "vendor/autoload.php";
require_once "cli-bootstrap.php";

//
use Doctrine\ORM\Tools\Console\ConsoleRunner;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\Console\Event\ConsoleTerminateEvent;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Console\Input\InputOption;
use Doctrine\ORM\Tools\Setup;
use Doctrine\ORM\EntityManager;
// Define application environment
defined('APPLICATION_ENV') || define('APPLICATION_ENV', (getenv('APPLICATION_ENV') ? getenv('APPLICATION_ENV') : 'production'));
//require 'init_autoloader.php';

// $dcConfigs = require_once __DIR__ . '/autoload/doctrine.local.php';
// $connections = $dcConfigs['doctrine']['connection']; // print_R($connections['orm_tracuumst']);
// $orms = array_keys($dcConfigs['doctrine']['connection']); // return list of doctrine connections
// $connections = $dcConfigs['doctrine']['driver']['jobsin_annotation_driver_tracuumst']['paths']; // print_R($connections['orm_tracuumst']);
// $paths = array("library/TracuumstEntity/"); // $connections = $dcConfigs['doctrine']['driver']['jobsin_annotation_driver_tracuumst']['paths']
// $isDevMode = (APPLICATION_ENV == 'production') ? true : false;


BootstrapCli::init();
$orm = 'default';
$entityManager = BootstrapCli::getServiceManager()->get('doctrine.entitymanager.orm_' . $orm);
//strtolower($orm) == 'default' ? $orm = 'app' : '';
//$entityManager->getConfiguration()->addEntityNamespace(ucfirst($orm) . 'Entity', ucfirst($orm) . 'Entity');

// Create doctrine cli environment via helper
$helperSet = ConsoleRunner::createHelperSet($entityManager);
return $helperSet;
//
//$dispatcher = new EventDispatcher();
//// Post terminate cli command listener
//$dispatcher->addListener(ConsoleEvents::TERMINATE, function(ConsoleTerminateEvent $event) {
////    $event->getCommand()
////            ->addOption(
////                    'namespace', null, InputOption::VALUE_REQUIRED, 'How many times should the message be printed?', ucfirst($orm) . 'Entity\\'
////    );
//    $commandName = $event->getCommand()->getName();
//    switch ($commandName) {
//        case 'orm:generate-entities':
//            // clear /src/Gedmo dir
//            // \App\Utils\FilesystemUtils::removeDir('src/Gedmo');
//            break;
//    }
//});
////
//// Wrap it into Symfony Console App and add some extra commands
//$app = new Application('Doctrine Command Line Interface', \Doctrine\ORM\Version::VERSION);
//$app->setDispatcher($dispatcher);
//$app->setCatchExceptions(true);
//$app->setHelperSet($helperSet);
//// add default commands
//ConsoleRunner::addCommands($app);
//// here you may add extra commadts via $app->add(..)
//$app->run();
