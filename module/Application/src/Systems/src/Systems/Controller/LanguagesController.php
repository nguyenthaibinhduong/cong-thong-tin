<?php

namespace Application\Systems\Controller;

// zend libs
use Laminas\Mvc\Exception as Exception,
    AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class LanguagesController extends AbstractApplicationController {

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

    public function listAction() {

        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
//        $request = $this->getRequest();
//        $params = $this->params();

        $variables = array(
            'user' => $user,
            'title' => $this->translator->translate('Languages Manager'),
            'languages' => $this->config['translator']['languages'],
            'items' => $this->config['translator']['translation_file_patterns']
        );
        return $this->display($variables);
    }

    public function form($id = '') {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        if (!$id || !($folder = base64_decode($id))):
            $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item does not exist')));
            return $this->redirect()->toRoute('home/languages');
        endif;
        if (!file_exists($folder)):
            mkdir($folder, 0755, true);
        endif;

        $languages = $this->config['translator']['languages'];
        if ($this->request->isPost()):
            $data = $request->getPost()->toArray();

            $writer = new \Laminas\Config\Writer\PhpArray();
            $escaper = new \Laminas\Escaper\Escaper('utf-8');
            $isDelete = (isset($data['delete'])) ? true : false;
            foreach ($languages as $language):
                $file = $language['long_code'] . '.php';
                $configfile = $folder . '/' . $file;
                $_config = array_combine($data['key'], $data[$language['long_code']]);
                $_configNew = include $configfile;
                foreach ($_config as $key => $__config):
                    if ($isDelete):
                        unset($_configNew[$key]);
                    else:
                        $_configNew[$key] = $escaper->escapeHtml($__config);
                    endif;

                endforeach;

                try {
                    $writer->toFile($configfile, $_configNew);
                } catch (\Laminas\Config\Exception\InvalidArgumentException $exc) {
                    echo $exc->getTraceAsString();
                    exit;
                } catch (\Laminas\Config\Exception $exc) {
                    echo $exc->getTraceAsString();
                    exit;
                }
            endforeach;
            echo json_encode(['code' => 200, 'msg' => $this->translator->translate('All datas saved')]);
            exit;
        endif;
        $config = [];
        $allKeys = [];
        foreach ($languages as $language):
            $file = $language['long_code'] . '.php';
            $configfile = $folder . '/' . $file;
            if (!is_file($configfile)):
                echo sprintf($this->translator->translate('Please create config file %s first and allow write rule'), $folder . '/'.$configfile);
                exit;
            elseif (!is_writable($configfile)):
                echo sprintf($this->translator->translate('Please run chmod a+w %s to allow write rule this file'), $folder . '/*');
                exit;
            endif;
            $_config = include $configfile;

            $allKeys = array_merge(array_keys($_config), $allKeys);
            $config[$language['long_code']] = $_config;
        endforeach;
        $allKeys = array_unique($allKeys);
        return array(
            'currentQuery' => $currentQuery,
            'title' => ($id) ? $this->translator->translate('Edit language') : $this->translator->translate('Add new language'),
            'settings' => $this->config['settings'],
            'configs' => $config,
            'allKeys' => $allKeys
        );
    }

}
