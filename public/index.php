<?php

declare(strict_types=1);

use Laminas\Mvc\Application;

// Define application environment

/**
 * This makes our life easier when dealing with paths. Everything is relative
 * to the application root now.
 */
chdir(dirname(__DIR__));
//if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === "off") {
//    $location = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//    header('HTTP/1.1 301 Moved Permanently');
//    header('Location: ' . $location);
//    exit;
//}
// Decline static file requests back to the PHP built-in webserver
if (php_sapi_name() === 'cli-server') {
    $path = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (is_string($path) && __FILE__ !== $path && is_file($path)) {
        return false;
    }
    unset($path);
}
if (version_compare(phpversion(), '8.3', '<') === true) {
    die('Lỗi: phiên bản PHP hiện tại của bạn là <b>' . phpversion() . '</b>. Vui lòng sử dụng phiên bản PHP từ 8.3 trở lên.<br>Xem hướng dẫn tại đây <a href="/docs">Hướng dẫn</a>');
}
$timezone = "Asia/Ho_Chi_Minh";
if (function_exists('date_default_timezone_set')):
    date_default_timezone_set($timezone);
endif;
// Composer autoloading
$autoloadFile = realpath(__DIR__ . '/../vendor/autoload.php');
if (!$autoloadFile || !is_file($autoloadFile)):
    header('Location: /install.php');
    exit;
endif;
include __DIR__ . '/../vendor/autoload.php';

if (!class_exists(Application::class)) {
    throw new RuntimeException(
                    "Unable to load application.\n"
                    . "- Type `composer install` if you are developing locally.\n"
                    . "- Type `vagrant ssh -c 'composer install'` if you are using Vagrant.\n"
                    . "- Type `docker-compose run laminas composer install` if you are using Docker.\n"
            );
}

// Retrieve configuration


$currentDomain = $_SERVER['SERVER_NAME'];

$domain = explode('.', $currentDomain);
if ($domain[0] == 'www'):
    $folderDomain = $domain[1];
    unset($domain[0]);
    $currentDomain = implode('.', $domain);
else:
    $folderDomain = $domain[0];
endif;

// nhung domain can dung layout khac nhau vi du abc.com va abc.com.vn thi can full domain
$fulldomains = [
    'congthongtin.loc' => 'default',
    'congthongtin.minasoft.vn' => 'default',
];
$currentSystem = 'default';
if (isset($fulldomains[$currentDomain])):
    defined("FOLDER_DOMAIN") || define("FOLDER_DOMAIN", $fulldomains[$currentDomain]);
    $currentSystem = $fulldomains[$currentDomain];
else:
    defined("FOLDER_DOMAIN") || define("FOLDER_DOMAIN", $folderDomain);
endif;
defined("CURRENT_DOMAIN") || define("CURRENT_DOMAIN", $currentDomain);
defined("CURRENT_SYSTEM") || define("CURRENT_SYSTEM", $currentSystem);
require __DIR__ . '/../config/define.php';

$_settingfile = __DIR__ . '/../config/autoload/settings.general.' . APPLICATION_ENV . '.php';

if (is_file($_settingfile) && ($settings = require_once($_settingfile)) && isset($settings['settings']) && isset($settings['settings']['general'])):

    if (isset($settings['settings']['general']['ismaintenance']) && $settings['settings']['general']['ismaintenance'] && (strpos($_SERVER['REQUEST_URI'], '/admin') !== 0)):
        if (strtolower($_SERVER['REQUEST_METHOD']) == 'post'):
            echo json_encode(['status' => 201, 'msg' => 'Hệ thống đang bảo trì. Vui lng trở lại sau']);
        else:
            header('Location: /maintenance.php');
        endif;
        exit;

    endif;
endif;
$doctrineFile = realpath(__DIR__ . '/../config/autoload/doctrine.' . APPLICATION_ENV . '.php');
if (!$doctrineFile || !is_file($doctrineFile)):
    header('Location: /install.php');
    exit;
endif;

putenv("PROJECT=" . PROJECT);
//require 'init_autoloader.php';
$appConfig = require __DIR__ . '/../' . APPLICATION_CONFIG_FILE;

// Run the application!
Application::init($appConfig)->run();
