<?php
error_reporting(E_ALL & ~E_DEPRECATED);
include("../../vendor/autoload.php");
use GuillermoMartinez\Filemanager\Filemanager;

// Add your own authentication method
//if(!isset($_SESSION['username']) || $_SESSION['username']!="")
if (!isset($_COOKIE['IsAuthorized']) || !$_COOKIE['IsAuthorized']):
    exit;
endif;
$extra = array(
    // path after of root folder
    // if /var/www/public_html is your document root web server
    // then source= usefiles o filemanager/usefiles
    "source" => "filemanager/userfiles",
    // url domain
    // so that the files and show well http://php-filemanager.rhcloud.com/userfiles/imagen.jpg
    // o http://php-filemanager.rhcloud.com/filemanager/userfiles/imagen.jpg
    "url" => $_SERVER['HTTP_ORIGIN'] . '/',
    "debug" => true,
    "upload" => array(
        "number" => 100,
        "overwrite" => false,
        "size_max" => 100
    ),
    "images" => [
        "images_ext" => array("jpg", "jpeg", "gif", "png", "webp"),
        'resize' => [
            // width,height,IF TRUE crop in width ELSEIF NULL is auto,IF TRUE crop in height ELSEIF NULL is auto
            'medium' => array(340, 180, true, true),
            'large' => array(1024, 768, true, true),
        ]
    ],
    'ext' => array("jpg", "jpeg", "gif", "png", "svg", "txt", "pdf", "odp", "ods", "odt", "rtf", "doc", "docx", "xls", "xlsx", "ppt", "pptx", "csv", "ogv", "mp4", "webm", "m4v", "ogg", "mp3", "wav", "zip", "rar", 'webp')
);
if (isset($_POST['typeFile']) && $_POST['typeFile'] == 'images') {
    $extra['type_file'] = 'images';
}
$f = new Filemanager($extra);
$f->run();
