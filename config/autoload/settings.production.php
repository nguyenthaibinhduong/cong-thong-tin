<?php

/**
 * Local Configuration Override for DEVELOPMENT MODE.
 *
 * This configuration override file is for providing configuration to use while
 * in development mode. Run:
 *
 * <code>
 * $ composer development-enable
 * </code>
 *
 * from the project root to copy this file to development.local.php and enable
 * the settings it contains.
 *
 * You may also create files matching the glob pattern `{,*.}{global,local}-development.php`.
 */
$defaultSettings = require __DIR__. '/settings.php';

$proSettings = [
    'settings' =>
    [
        'pathpdf' => (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'C:\wkhtmltox\bin\wkhtmltopdf' : '/usr/local/bin/wkhtmltopdf',
        'pathmysqldump' => '/usr/bin/mysqldump'
//        'pathmysqldump' => '/usr/local/mysql/bin/mysqldump'
    ]
];
$settings=[
  'settings'=> array_merge($defaultSettings['settings'],$proSettings['settings'])  
];
return $settings;