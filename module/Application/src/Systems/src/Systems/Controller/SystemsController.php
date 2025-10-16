<?php

namespace Application\Systems\Controller;

// zend libs
use Laminas\Mvc\Exception as Exception,
    AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class SystemsController extends AbstractApplicationController {

    // using traits to define some interface's methods which was required by ElasticSearchAwareInterface
    // cai nay hay nha em Bai. khong can fai viet lai interface's method right here em nha.
    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;

    public function __construct(EntityManager $em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
    }

    public function generalAction() {

        $variables = $this->settings();
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        $variables['title'] = $this->translator->translate('General Configuration');
        return $this->display($variables);
    }

    public function securityAction() {

        $variables = $this->settings('security');
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        $variables['title'] = $this->translator->translate('Security Configuration');
        return $this->display($variables);
    }

    /**
     * function: indexAction
     * dung cho cau hinh cho media
     */
    public function mediaAction() {
        $variables = $this->settings('media');
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        $variables['title'] = $this->translator->translate('Media Configuration');
        return $this->display($variables);
    }

    /**
     * function: indexAction
     * dung cho cau hinh cho themes
     */
    public function themesAction() {
        $variables = $this->settings('themes');
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        $variables['title'] = $this->translator->translate('Themes Configuration');
        return $this->display($variables);
    }

    /**
     * function: indexAction
     * dung cho cau hinh cho languages
     */
    public function languagesAction() {
        $variables = $this->settings('languages');
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        $variables['title'] = $this->translator->translate('Languages Configuration');
        return $this->display($variables);
    }

    private function settings($type = 'general') {
        $type2 =$type. CURRENT_SYSTEM ;
        $classForm = '\Application\Systems\Form\\' . ucfirst($type2) . 'Form';
        
        if(!class_exists($classForm)):
             $classForm = '\Application\Systems\Form\\' . ucfirst($type) . 'Form';
        else:
            $type = $type2;
        endif;
         $form = new $classForm($this->config);
        $config = $this->config['settings'];
        $writer = new \Laminas\Config\Writer\PhpArray();
        $configPath = realpath(PATH_ROOT . '/../config/autoload');
        $file = "settings.$type.". APPLICATION_ENV . '.php';
        $configfile = $configPath . "/$file";
        if (!is_file($configfile)):
            echo sprintf($this->translator->translate('Please create config file %s first and allow write rule'), $file);
            exit;
        elseif (!is_writable($configfile)):
            echo sprintf($this->translator->translate('Please run chmod a+w %s to allow write rule this file'), $file);
            exit;
        endif;
        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();
            try {

                $adapter = new \Laminas\File\Transfer\Adapter\Http();
                $_files = $adapter->getFileInfo();
                if (!empty($_files)):
                    if (isset($data['allow'])):
                        $allowed = explode(',', $data['allow']);
                    else:
                        if ($config && isset($config['media']) && $config['media']['allow']):
                            $allowed = explode(',', $config['media']['allow']);
                            $allowed = array_map('trim', $allowed);
                        else:
                            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
                        endif;

                    endif;
                    if (isset($data['mediapath'])):
                        $dest = realpath(PATH_ROOT) . DS . $data['mediapath'];
                    else:
                        if ($config && isset($config['media']) && $config['media']['mediapath']):
                            $dest = realpath(PATH_ROOT) . DS . $config['media']['mediapath'];
                        else:
                            $dest = realpath(PATH_ROOT) . DS . 'uploads';
                        endif;

                    endif;
                    foreach ($_files as $key => $files):
                        if ($files['error'] == 0):

                            $ext = strtolower(pathinfo($files['name'], PATHINFO_EXTENSION));

//                            $fileNameTmp = explode('_', $files['name'], 2);
                            $fileName = $key . '.' . $ext;

                            if (!in_array(strtolower($ext), $allowed)):
                                $this->flashMessenger()->addErrorMessage('File extension is not allowed. Please select the picture has extionsion as ' . implode(', ', $allowed));
                                return $this->redirect()->toRoute('home/systems');
                            endif;
                            $unzipfavicon = false;
                            if ($key == 'favicon'):

                                if (in_array($ext, ['zip'])):
                                    $unzipfavicon = true;
                                elseif (!in_array($ext, ['png', 'jpg', 'jpeg'])):
                                    continue;
                                // bo qua
                                endif;
                            endif;
                            $file = sprintf('%s/%s', $key, $fileName);

                            $path = $dest . DS . $key;
                            if (!file_exists($path)):
                                mkdir($path, 0755, true);
                            endif;
                            $adapter->addFilter('Rename', array(
                                'target' => $dest . DS . $file,
                                'overwrite' => true), $files['name']
                            );
                            if (!isset($config[$type]) || !isset($config[$type][$key])):
                                $data[$key] = $file;
                            else:
                                if ($unzipfavicon):
                                    $zip = new \ZipArchive();
                                    $res = $zip->open($dest . DS . $file);

                                    if ($res === true):
                                        $_favicons = array_diff(scandir($path), array('.', '..', 'index.html'));
                                        if ($_favicons):
                                            foreach ($_favicons as $_favicon):

                                                $oldFile = $path . DS . $_favicon;
                                                if ($_favicon != 'favicon.zip'):
                                                    unlink($oldFile);
                                                endif;
                                            endforeach;
                                        endif;
                                        $zip->extractTo($path);
                                        $zip->close();
                                        unlink($dest . DS . $file);
                                        $_favicons = array_diff(scandir($path), array('.', '..', 'index.html'));

                                        $data[$key] = array_values($_favicons);

                                    else:
                                        $this->flashMessenger()->addErrorMessage('Can not extract file');
                                    endif;
                                else:
                                    $oldFile = $dest . DS . $config[$type][$key];
                                    if (is_file($oldFile)):
                                        unlink($oldFile);
                                    endif;
                                    $data[$key] = $file;
                                endif;

                            endif;
                            if (!$adapter->receive($files['name'])):
                                $this->flashMessenger()->addErrorMessage('Have error when uploading. Please submit again');
                            endif;
                        endif;
                    endforeach;
                endif;
            } catch (Exception $exc) {
                echo $exc->getTraceAsString();
            }
            $oldSettings = (isset($config[$type])) ? $config[$type] : [];
            $newSettings = array_merge($oldSettings, $data);
            $_config = new \Laminas\Config\Config(['settings' => [$type => $newSettings]], true);
            try {
                $writer->toFile($configfile, $_config);
            } catch (\Laminas\Config\Exception\InvalidArgumentException $exc) {
                echo $exc->getTraceAsString();
                exit;
            } catch (\Laminas\Config\Exception $exc) {
                echo $exc->getTraceAsString();
                exit;
            }
            sleep(2);
            return $this->redirect()->toRoute('home/systems/flush-cache');
        }
        $img = [];
        if (isset($config[$type])):
            $elems = $form->getElements();
            if ($config[$type]):
                foreach ($config[$type] as $keyname => $detail):
                    if (isset($elems[$keyname])):
                        $elems[$keyname]->setValue($detail);
                        if ($elems[$keyname]->getAttribute('type') == 'file'):
                            if (isset($config['media']) && isset($config['media']['mediapath'])):
                                if ($keyname == 'favicon'):
                                    if (is_array($detail)):
                                        $img[$keyname] = DS . $config['media']['mediapath'] . DS . 'favicon/android-icon-192x192.png';
                                    else:
                                        $img[$keyname] = DS . $config['media']['mediapath'] . DS . $detail;
                                    endif;
                                else:
                                    $img[$keyname] = DS . $config['media']['mediapath'] . DS . $detail;
                                endif;

                            endif;
                        endif;
                    endif;
                endforeach;
            endif;
        endif;
        $variables = array(
            'img' => $img,
            'form' => $form
        );
        return $variables;
    }

    public function backupAction() {
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $datas = $this->request->getQuery()->toArray();
        $default_limit = 20;
        $limit = (isset($datas['limit'])) ? (int) $datas['limit'] : $default_limit;
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $path = realpath(PATH_ROOT . '/../data/backups');
        if (!file_exists($path)):
            mkdir($path, 0755, true);
        endif;
        $folder = (isset($datas['folder'])) ? trim($datas['folder']) : '';
        if ($folder):
            $path .= '/' . $folder;
        endif;
        if (!file_exists($path)):
            mkdir($path, 0755, true);
        endif;
        $files = array_diff(scandir($path), array('.', '..', 'index.html', '.DS_Store'));

        $_files = array_chunk(array_values($files), $limit);

        $variables = array(
            'user' => $user,
            'limit' => $limit,
            'total' => count($files),
            'items' => ($_files && isset($_files[$page - 1])) ? $_files[$page - 1] : [],
            'path' => $path,
            'page' => $page,
            'folder' => $folder,
            'currentQuery' => $datas,
            'title' => $this->translator->translate('Backup and restore')
        );
        return $this->display($variables);
    }

    public function restoreAction() {
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $file = $this->params()->fromRoute('file', '');
        $filePath = base64_decode($file);
        if (!$file || !is_file($filePath)):
            $this->flashMessenger()->addErrorMessage('File does not existed');
            return $this->redirect()->toRoute('home/systems/backup');
        endif;

        $pathinfo = pathinfo($filePath);
        $remove = false;
        if (strtolower($pathinfo['extension']) == 'zip'):
            $zip = new \ZipArchive();
            $res = $zip->open($filePath);
            if ($res === TRUE) {
                $zip->extractTo($pathinfo['dirname']);
                $zip->close();
                $filePath = $pathinfo['dirname'] . '/' . $pathinfo['filename'];

                if (!$filePath || !is_file($filePath)):
                    $this->flashMessenger()->addErrorMessage('File does not existed');
                    return $this->redirect()->toRoute('home/systems/backup');
                endif;
                $remove = true;
            } else {
                $this->flashMessenger()->addErrorMessage('Can not extract file');
                return $this->redirect()->toRoute('home/systems/backup');
            }
        endif;
        $sql = '';
        $error = '';
        $lines = file($filePath);

        foreach ($lines as $line):

            // Ignoring comments from the SQL script
            if (substr($line, 0, 2) == '--' || $line == '') :
                continue;
            endif;

            $sql .= $line;
        endforeach;
        $stmt = $this->em->getConnection()->prepare($sql);
        $success = $stmt->execute();
        if (!$success):
            $this->flashMessenger()->addErrorMessage($error);
            return $this->redirect()->toRoute('home/systems/backup');
        else:
            if ($remove):
                unlink($filePath);
            endif;
            $this->flashMessenger()->addSuccessMessage('Database Restore Completed Successfully.');
            return $this->redirect()->toRoute('home/systems/backup');
        endif;
    }

    public function createBackupAction() {
        if (!isset($this->config['settings']['pathmysqldump']) || !$this->config['settings']['pathmysqldump']):
            $this->flashMessenger()->addErrorMessage('The server do not support this function');
            return $this->redirect()->toRoute('home/systems/backup');
        endif;
        $path = realpath(PATH_ROOT . '/../data/backups');
        $zip = new \ZipArchive();
        if (!file_exists($path)):
            $oldmask = umask(0);
            @mkdir($path, 0777, true);
            umask($oldmask);
        endif;
        $dbconfig = $this->config['doctrine']['connection']['orm_default']['params'];
        $database = $dbconfig['dbname'];
        $user = $dbconfig['user'];
        $pass = $dbconfig['password'];
        $host = $dbconfig['host'];
        $fileName = date('Y_m_d_H_i') . '_' . $database;
        $dir = $path . '/' . $fileName . '.sql';
        $result = exec($this->config['settings']['pathmysqldump'] . " --user={$user} --password={$pass} --host={$host} {$database} --result-file={$dir} 2>&1", $output, $return);

        if (!$return) {
            sleep(1);
            $this->flashMessenger()->addSuccessMessage('Backup created');
            if ($zip->open($dir . '.zip', \ZipArchive::CREATE | \ZipArchive::OVERWRITE)) {
                $zip->addFile($dir, $fileName . '.sql');
                $zip->close();
                sleep(1);
                unlink($dir);
            }
            return $this->redirect()->toRoute('home/systems/backup');
        } else {
            $this->flashMessenger()->addErrorMessage($result);
            return $this->redirect()->toRoute('home/systems/backup');
        }
    }

    public function createBackupMediaAction() {
        $path = realpath(PATH_ROOT . '/../data/backups');
        $zip = new \ZipArchive();
        if (!file_exists($path)):
            $oldmask = umask(0);
            @mkdir($path, 0777, true);
            umask($oldmask);
        endif;
        $fileName = date('Y_m_d_H_i') . '_userfiles';
        $dir = $path . '/' . $fileName . '.zip';
        $this->flashMessenger()->addSuccessMessage('Backup created');
        $mediaFolder = realpath(PATH_ROOT . '/' . $this->config['settings']['media']['mediapath']);
        $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($mediaFolder),
                \RecursiveIteratorIterator::LEAVES_ONLY
        );
        if ($zip->open($dir, \ZipArchive::CREATE | \ZipArchive::OVERWRITE)) {
            foreach ($files as $file):
                // Skip directories (they would be added automatically)
                if (!$file->isDir()):
                    // Get real and relative path for current file
                    if ($file->getFilename() != 'secure.php'):
                        $filePath = $file->getRealPath();

                        $relativePath = substr($filePath, strlen($mediaFolder) + 1);

                        // Add current file to archive
                        $zip->addFile($filePath, $relativePath);
                    endif;

                endif;
            endforeach;
            $zip->close();
        }

        return $this->redirect()->toRoute('home/systems/backup');
    }

    public function downloadAction() {
        $file = $this->params()->fromRoute('file', '');
        if (!$file || !is_file(base64_decode($file))):
            $this->flashMessenger()->addErrorMessage('File does not existed');
            return $this->redirect()->toRoute('home/systems/backup');
        endif;
        $filePath = base64_decode($file);
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        flush(); // Flush system output buffer
        readfile($filePath);
        exit;
    }

    public function deleteBackupAction() {
        $file = $this->params()->fromRoute('file', '');
        if (!$file || !is_file(base64_decode($file))):
            $this->flashMessenger()->addErrorMessage('File does not existed');
            return $this->redirect()->toRoute('home/systems/backup');
        endif;
        $filePath = base64_decode($file);
        unlink($filePath);
        $this->flashMessenger()->addSuccessMessage('File has been deleted');
        return $this->redirect()->toRoute('home/systems/backup');
    }

    public function flushCacheAction() {
        $backroute = $this->request->getQuery('back_route', '');
        $backurl = $_SERVER['HTTP_REFERER'];
        $this->flushCache();
        // xoa config
        $configFolder = PATH_DATA . '/config';
        @array_map("unlink", glob($configFolder . '/*.php'));
        $this->flashMessenger()->addSuccessMessage('The cache has been cleaned');
        // xoá opcache
        if (function_exists('opcache_reset')):
            opcache_reset();
        endif;
        if ($backroute):
            return $this->redirect()->toRoute($backroute);
        elseif ($backurl):
            return $this->redirect()->toUrl(urldecode($backurl));
        else:
            return $this->redirect()->toUrl('home');
        endif;
    }
    public function sendTestEmailAction() {
        $settings = $this->getSettings('all');
        $info = ['settings' => $settings];
        $result = $this->sendEmail($info, 'emails/test', $settings['general']['default_bcc'] ?? '', 'test email');
       if($result):
            $this->flashMessenger()->addSuccessMessage('Email sent successfully');
        else:
            $this->flashMessenger()->addErrorMessage('Email sending failed');
       endif;
        $backUrl = $this->request->getServer('HTTP_REFERER');
        return $backUrl?$this->redirect()->toUrl($backUrl):$this->redirect()->toRoute('home/systems');
    }
}
