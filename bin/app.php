#!/usr/bin/env php
<?php
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');
error_reporting(E_ALL);
ini_set('display_errors', true);

chdir(dirname(__DIR__));

defined('DS') || define('DS', '/'); //DIRECTORY_SEPARATOR
defined('PS') || define('PS', PATH_SEPARATOR);
// Define application environment
// ...
// ...
defined("APPLICATION_NAME") || define("APPLICATION_NAME", 'app-cli');
defined("AUTHENTICATION_ENV") || define("AUTHENTICATION_ENV", 'AppEntity\AppAdminUsers');
defined('APPLICATION_ENV') || define('APPLICATION_ENV', (getenv('APPLICATION_ENV') ? getenv('APPLICATION_ENV') : 'production'));

// Setup autoloading
require 'init_autoloader.php';

// Run the application!
try {
    $app = Zend\Mvc\Application::init(require 'config/cli.config.php');
    $app->run();
} catch (Exception $exc) {
    echo "\n\n<pre>";
    print_R($exc->getTraceAsString());
    echo "\n\n<pre>";
    print_R($exc->getMessage());
    echo "\n\n<pre>";
    print_R($exc->getTrace());
    print_R($exc->getCode());
    print_R($exc->getFile());
    print_R($exc->getLine());
    echo "</pre>\n\n";
}
exit();
