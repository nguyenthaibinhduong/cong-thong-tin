<?php

error_reporting(E_ALL & ~E_DEPRECATED);
include("../../vendor/autoload.php");

use GuillermoMartinez\Filemanager\Filemanager;
use Laminas\Mvc\Application;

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
    'hdnd.vn' => 'default',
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
require __DIR__ . '/../../config/define.php';
$appConfig = require realpath(__DIR__ . '/../../config/application-default.config.php');
$app = Application::init($appConfig);
// Add your own authentication method
//if(!isset($_SESSION['username']) || $_SESSION['username']!="")
//if (!isset($_COOKIE['IsAuthorized']) || !$_COOKIE['IsAuthorized']):
//    exit;
//endif;
$sm = $app->getServiceManager();

// Lấy service AuthenticationService chẳng hạn
$authService = $sm->get('doctrine.authenticationservice.orm_default');
$storage = new \Laminas\Authentication\Storage\Session('AppEntity\AppAdminUsers');
$authService->setStorage($storage);
$user = $authService->getIdentity();
if (($_REQUEST['action'] ?? '') && ($_REQUEST['action']!='getfolder') && class_exists('AppEntity\AppSystemLog')):
    $now = new \DateTime();
    $date = $now->format('d-m-Y');
    $em = $sm->get('doctrine.entitymanager.orm_default');
    $systemLog = $em->getRepository(\AppEntity\AppSystemLog::class)->findOneBy(['entity' => 'filemanager','entityIdentity'=>$date]);
    $content = [];
    $_changed_fields = $_REQUEST;
    unset($_changed_fields['action']);
    unset($_changed_fields['ext']);
    unset($_changed_fields['_token']);
    if (!$systemLog):
        $content[] = [
            'userId' => $user->id,
            'time' => $now->format('H:i:s'),
            'action' => $_REQUEST['action'],
            'changed_fields' => $_changed_fields
        ];

        $systemLog = new \AppEntity\AppSystemLog();
        $systemLog->setName('');
        $systemLog->setEntityIdentity($date);
        $systemLog->setEntity('filemanager');
    else:
        $_content = $systemLog->getContent();
        if ($_content):
            $content = json_decode($_content, true);
        endif;
        $content[] = [
            'userId' => $user->id,
            'time' => $now->format('H:i:s'),
            'action' => $_REQUEST['action'],
            'changed_fields' => $_changed_fields
        ];
    endif;
    $systemLog->setContent(json_encode($content));
    $em->persist($systemLog);
    $em->flush();
endif;
if (!$user):
    echo 'Accesss Denied';
    exit;
endif;
$ext = ($_REQUEST['ext'] ?? 'jpg,jpeg,gif,png,svg,txt,pdf,odp,ods,odt,rtf,doc,docx,xls,xlsx,ppt,pptx,csv,ogv,mp4,webm,m4v,ogg,mp3,wav,zip,rar,webp');
$source = ($_REQUEST['source']??'');
$extra = array(
    // path after of root folder
    // if /var/www/public_html is your document root web server
    // then source= usefiles o filemanager/usefiles
    "source" => "filemanager/userfiles".$source,
    // url domain
    // so that the files and show well http://php-filemanager.rhcloud.com/userfiles/imagen.jpg
    // o http://php-filemanager.rhcloud.com/filemanager/userfiles/imagen.jpg
    "url" => $_SERVER['HTTP_ORIGIN'] . '/',
    "debug" => true,
    "upload" => array(
        "number" => 100,
        "overwrite" => false,
        "size_max" => 100,
        'extensions' => ['mp3', 'wav'],
    ),
    "images" => [
        "images_ext" => array("jpg", "jpeg", "gif", "png", "webp"),
        'resize' => [
            // width,height,IF TRUE crop in width ELSEIF NULL is auto,IF TRUE crop in height ELSEIF NULL is auto
            'medium' => array(340, 180, true, true),
            'large' => array(1024, 768, true, true),
        ]
    ],
    'ext' => explode(',', $ext)
);
if (isset($_POST['typeFile']) && $_POST['typeFile'] == 'images') {
    $extra['type_file'] = 'images';
}
$f = new Filemanager($extra);
$f->run();
