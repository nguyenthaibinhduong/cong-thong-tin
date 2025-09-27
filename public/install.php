<?php
declare(strict_types = 1);

use Laminas\Mvc\Application;

chdir(dirname(__DIR__));
// Define application environment

/**
 * This makes our life easier when dealing with paths. Everything is relative
 * to the application root now.
 */
chdir(dirname(__DIR__));

// Decline static file requests back to the PHP built-in webserver
if (php_sapi_name() === 'cli-server') {
    $path = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (is_string($path) && __FILE__ !== $path && is_file($path)) {
        return false;
    }
    unset($path);
}
?>
<!DOCTYPE html>
<html lang="vi"> 
    <head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# website: http://ogp.me/ns/website# fb: profile: http://ogp.me/ns/profile# fb: article: http://ogp.me/ns/article#">
        <meta charset="UTF-8" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <!-- meta tags -->
        <meta itemprop="url" content="" />
        <meta name="HandheldFriendly" content="true" />
        <meta name="application-name" content="" />
        <meta name="apple-touch-fullscreen" content="yes" />
        <meta property="article:publisher" content=""/>
        <meta property="og:locale" itemprop="inLanguage" content="vi_VN"/>
        <meta property="og:locale:alternate" itemprop="inLanguage" content="en_US" />

        <meta name="author" content="bttopmedia.com" />
        <meta name="Robots" content="index, follow" />
        <meta name="format-detection" content="telephone=no" />
        <meta content='#0077B5' name='msapplication-TileColor' />

        <link rel='dns-prefetch' href='//maps.google.com' />
        <link rel='dns-prefetch' href='//www.gstatic.com' />
        <link rel='dns-prefetch' href='//fonts.googleapis.com' />
        <style>
            body{padding:15px;}
            .container{max-width: 1170px;margin: 0 auto}
            .error{color:red}
            .btn-done{
                display:inline-block;
                background:#4287f5;color:#fff;border-radius: 4px;padding:6px 15px;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <?php if (version_compare(phpversion(), '7.3', '<') === true): ?>
            <div class="container">
                <h1 class="error">Phiên bản php không phù hợp</h1>
                <p>Phiên bản PHP hiện tại của bạn là <b class="error"><?php echo phpversion() ?></b>. Vui lòng sử dụng phiên bản PHP từ <b class="error">7.3</b> trở lên.</p>
            </div>
            <?php
        else:
            $autoloadFile = realpath(__DIR__ . '/../vendor/autoload.php');
            if (!$autoloadFile || !is_file($autoloadFile)):
                ?>
                <div class="container">
                    <h1 class="error">Thư viện composer chưa được cập nhật</h1>
                    <h3>Hướng dẫn: </h3>
                    <ol>
                        <li>Mở terminal/cmd lên</li>
                        <li><i>cd</i> đến thư mục chứa source code</li>
                        <li>Gõ lệnh: <i>bash bin/bootstrap.sh -e d</i></li>
                        <li>Chú ý: cài đầy đủ các dependences</li>
                    </ol>
                    <h3>Lưu ý: </h3>
                    <ol>
                        <li>Cài đầy đủ các dependences</li>
                        <li>DeveloperTools: chọn 0
                            <img src="/assets/images/DeveloperTools.png" alt=""/>
                        </li>
                    </ol>
                    <a href="/install.php" class="btn btn-done">Nhấn vào đây khi cài xong composer để qua bước tiếp theo</a>
                </div>
                <?php
            else:
                include __DIR__ . '/../vendor/autoload.php';
                if (!class_exists(Application::class)) {
                    echo '<pre>';
                    var_dump('ss');
                    echo '</pre>';
                    exit;
                    throw new RuntimeException(
                    "Unable to load application.\n"
                    . "- Type `composer install` if you are developing locally.\n"
                    . "- Type `vagrant ssh -c 'composer install'` if you are using Vagrant.\n"
                    . "- Type `docker-compose run laminas composer install` if you are using Docker.\n"
                    );
                }

                $currentDomain = $_SERVER['HTTP_HOST'];

                $domain = explode('.', $currentDomain);
                if ($domain[0] == 'www'):
                    $folderDomain = $domain[1];
                    unset($domain[0]);
                    $currentDomain = implode('.', $domain);
                else:
                    $folderDomain = $domain[0];
                endif;

// nhung domain can dung layout khac nhau vi du abc.com va abc.com.vn thi can full domain
                $fulldomains = [];

                if (isset($fulldomains[$currentDomain])):
                    defined("FOLDER_DOMAIN") || define("FOLDER_DOMAIN", $fulldomains[$currentDomain]);
                else:
                    defined("FOLDER_DOMAIN") || define("FOLDER_DOMAIN", $folderDomain);
                endif;
                defined("CURRENT_DOMAIN") || define("CURRENT_DOMAIN", $currentDomain);
                require __DIR__ . '/../config/define.php';
                $doctrineFile = realpath(__DIR__ . '/../config/autoload/doctrine.' . APPLICATION_ENV . '.php');
                if (!$doctrineFile || !is_file($doctrineFile)):
                    ?>
                    <div class="container">
                        <h1 class="error">Database chưa được cấu hình</h1>
                        <h3>Hướng dẫn: </h3>
                        <ol>
                            <li>Vào thư mục config/autoload</li>
                            <li>đổi tên file <?php echo' doctrine.' . APPLICATION_ENV . '.dist.php' ?> thành <?php echo 'doctrine.' . APPLICATION_ENV . '.php' ?></li>
                            <li>Sửa lại cấu hình database
                                <div>
                                    <img src="/assets/images/doctrine.png" alt=""/>
                                </div>
                            </li>
                        </ol>
                        <a href="/install.php" class="btn btn-done">Nhấn vào đây để sang bước tiếp theo</a>
                    </div>
                    <?php
                else:
                    $error = false;
                    $datafolder = realpath(PATH_ROOT . '/../data');
                    if (!$datafolder):
                        $error = true;
                        ?>
                        <div class="container">
                            <p class="error">Bạn chưa tạo thư mục <?php echo $datafolder ?>.
                            </p>
                            <h3>Hướng dẫn: </h3>
                            <ol>
                                <li>Vào thư mục chứa source code</li>
                                <li>Gõ lệnh <i>bash bin/directory.sh -e <?php echo APPLICATION_ENV ?></i></li>
                            </ol>
                        </div>
                        <?php
                    elseif (!is_writable($datafolder)):
                        $error = true;
                        ?>
                        <div class="container">
                            <p class="error">Vui lòng cho phép ghi thư mục <?php echo $datafolder ?></p>
                        </div>
                    <?php
                    endif;
                    $userfilesfolder = PATH_ROOT . '/filemanager/userfiles';
                    if (!file_exists($userfilesfolder)):
                        $error = true;
                        ?>
                        <div class="container">
                            <p class="error">Bạn chưa tạo thư mục <?php echo $userfilesfolder ?>. Vui lòng tạo và chmod 777
                            </p>
                        </div>
                        <?php
                    elseif (!is_writable($userfilesfolder)):
                        $error = true;
                        ?>
                        <div class="container">
                            <p class="error">Thư mục <?php echo $userfilesfolder ?> không có quyền ghi. Vui lòng chmod 777
                            </p>
                        </div>
                        <?php
                    endif;
                    if (!$error):
                        ?>
                        <div class="container">
                            <h1 class="success">Cài đặt hoàn tất</h1>

                            <a href="/" class="btn btn-done">Quay về trang chủ</a>
                            <a href="/admin" class="btn btn-done">Vào trang quản trị</a>
                        </div>
                        <?php
                    endif;
                endif;
            endif;
        endif;
        ?>
    </body>
</html>