<?php

defined('APPLICATION_ENV') || define('APPLICATION_ENV', (getenv('APPLICATION_ENV') ? getenv('APPLICATION_ENV') : 'production'));
defined("DS") || define("DS", '/'); //DIRECTORY_SEPARATOR
defined("PS") || define("PS", PATH_SEPARATOR);
defined("PATH_ROOT") || define("PATH_ROOT", realpath(dirname(__FILE__) . '/../public'));
defined("PATH_DATA") || define("PATH_DATA", realpath(PATH_ROOT . '/../data'));

$_settingThemeFile = __DIR__ . '/../config/autoload/settings.themes.' . APPLICATION_ENV . '.php';
$settingThemes = is_file($_settingThemeFile) ? ( require_once($_settingThemeFile)) : [];

if (!defined("THEME_VERSION")):
    if (php_sapi_name() === 'cli'):
        define("THEME_VERSION", 'frontend/default');
        $configFile = 'config/cli.config.php';
    else:
        if (strpos($_SERVER['REQUEST_URI'], '/admin') === 0):
            $configFile = 'config/application.config.php';
            if (is_file(PATH_ROOT . '/../config/application-'.FOLDER_DOMAIN.'.config.php')):
                $configFile = 'config/application-'.FOLDER_DOMAIN.'.config.php';
            endif;
            if (file_exists(PATH_ROOT . '/themes/webapp/' . FOLDER_DOMAIN)):
                defined("THEME_VERSION") || define("THEME_VERSION", 'webapp/' . FOLDER_DOMAIN);
                $themewebapp = FOLDER_DOMAIN;
            else:
                if (isset($settingThemes['settings']['themes']) && isset($settingThemes['settings']['themes']['webapp'])):
                    defined("THEME_VERSION") || define("THEME_VERSION", 'webapp/' . $settingThemes['settings']['themes']['webapp']);
                    $themewebapp = $settingThemes['settings']['themes']['webapp'];
                else:
                    defined("THEME_VERSION") || define("THEME_VERSION", 'webapp/default');
                    $themewebapp = 'default';
                endif;
            endif;
            defined("AUTHENTICATION_ENV") || define("AUTHENTICATION_ENV", 'AppEntity\AppAdminUsers');
            defined("TEMPLATE_FOLDER") || define("TEMPLATE_FOLDER", $themewebapp);
        elseif (strpos($_SERVER['REQUEST_URI'], '/api') === 0):
            $configFile = 'config/api.config.php';
            if (is_file(PATH_ROOT . '/../config/' . FOLDER_DOMAIN . '_api.config.php')):
                $configFile = 'config/' . FOLDER_DOMAIN . '_api.config.php';
            endif;
           
            if (file_exists(PATH_ROOT . '/themes/frontend/' . FOLDER_DOMAIN)):
                defined("THEME_VERSION") || define("THEME_VERSION", 'frontend/' . FOLDER_DOMAIN);
                $themeapi = FOLDER_DOMAIN;
            else:
                if (isset($settingThemes['settings']['themes']) && isset($settingThemes['settings']['themes']['frontend'])):
                    defined("THEME_VERSION") || define("THEME_VERSION", 'frontend/' . $settingThemes['settings']['themes']['frontend']);
                    $themeapi = $settingThemes['settings']['themes']['frontend'];
                else:
                    defined("THEME_VERSION") || define("THEME_VERSION", 'frontend/default');
                    $themeapi = 'default';
                endif;
            endif;
            defined("AUTHENTICATION_ENV") || define("AUTHENTICATION_ENV", 'AppEntity\AppAdminUsers');
            defined("TEMPLATE_FOLDER") || define("TEMPLATE_FOLDER", $themeapi);
        else:
            $configFile = 'config/frontend.config.php';
            if (is_file(PATH_ROOT . '/../config/frontend-'.FOLDER_DOMAIN.'.config.php')):
                $configFile = 'config/frontend-'.FOLDER_DOMAIN.'.config.php';
            endif;
            if (file_exists(PATH_ROOT . '/themes/frontend/' . FOLDER_DOMAIN)):
                defined("THEME_VERSION") || define("THEME_VERSION", 'frontend/' . FOLDER_DOMAIN);
                $themefrontend = FOLDER_DOMAIN;
            else:
                if (isset($settingThemes['settings']['themes']) && isset($settingThemes['settings']['themes']['frontend'])):
                    defined("THEME_VERSION") || define("THEME_VERSION", 'frontend/' . $settingThemes['settings']['themes']['frontend']);
                    $themefrontend = $settingThemes['settings']['themes']['frontend'];
                else:
                    defined("THEME_VERSION") || define("THEME_VERSION", 'frontend/default');
                    $themefrontend = 'default';
                endif;
            endif;
            defined("AUTHENTICATION_ENV") || define("AUTHENTICATION_ENV", 'AppEntity\AppCustomers');
            defined("TEMPLATE_FOLDER") || define("TEMPLATE_FOLDER", $themefrontend);
        endif;
    endif;
else:
    $configFile = 'config/api.config.php';
endif;
defined("AUTHENTICATION_ENV") || define("AUTHENTICATION_ENV", 'AppEntity\AppAdminUsers');
defined("PATH_TEMPLATE") || define("PATH_TEMPLATE", PATH_ROOT . DS . 'themes' . DS . THEME_VERSION);
defined("PATH_LIB") || define("PATH_LIB", realpath(PATH_ROOT . '/../library'));
defined("PROJECT") || define("PROJECT", 'application');
defined("CURRENT_DOMAIN") || define("CURRENT_DOMAIN", '');
defined("APPLICATION_NAME") || define("APPLICATION_NAME", 'minara');
defined("APPLICATION_CONFIG_FILE") || define("APPLICATION_CONFIG_FILE", $configFile);
