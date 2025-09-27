<?php

namespace Application\Medias\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController,
    Laminas\ServiceManager\ServiceLocatorInterface;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class MediasController extends AbstractApplicationController {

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
        if (isset($_REQUEST['clear'])):
            $medias = $this->em->getRepository('AppEntity\AppMedia')->findAll();
            foreach ($medias as $media):
                $path = PATH_ROOT . '/' . $this->config['settings']['media']['mediapath'] . '/' . $media;
                if (!is_file($path)):
                    $this->em->remove($media);
                endif;
            endforeach;
            $this->flush();
            return $this->redirect()->toRoute('home/medias');
        endif;
        if (isset($_REQUEST['double'])):
            $qb = $this->em->getRepository('AppEntity\AppMedia')->createQueryBuilder('a', 'a.id');
            $result = $qb->select('a.id,count(a.id) counter,a.folder,a.filename')->groupBy('a.filename')->addGroupBy('a.folder')->having('counter>1')->getQuery()->getResult();
            if ($result):
                $this->em->createQueryBuilder()->delete('AppEntity\AppMedia', 'au')
                        ->where('au.id IN (' . implode(',', array_keys($result)) . ') ')->getQuery()->execute();
            endif;
            return $this->redirect()->toRoute('home/medias');
        endif;
        $request = $this->getRequest();
        $default_limit = 20;
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? $default_limit : (int) $datas['limit'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $status = (!isset($datas['status']) || trim($datas['status']) == '') ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository('AppEntity\AppMedia')->createQueryBuilder('a', 'a.id');

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like or a.filename LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;
        if ($status !== ''):
            $qb->andWhere('a.enabled=' . $status);
        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->orderBy('a.id', 'desc');
        $items = $qb->addOrderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getResult();

        $total = $qb->select('count(a.id)')->getQuery()->setFirstResult(0)->setMaxResults(null)->getSingleResult();
        if ($total):
            $total = (int) array_shift($total);
        else:
            $total = 0;
        endif;
        $variables = array(
            'user' => $user,
            'search' => $search,
            'currentQuery' => $datas,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items
        );
        return $this->display($variables);
    }

    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $form = new \Application\Medias\Form\Medias($this->em,$this->config);

        $item = null;

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository('AppEntity\AppMedia')->find($data['id']);
                    if (!$item):
                        $item = new \AppEntity\AppMedia();
                    endif;
                else:
                    $item = new \AppEntity\AppMedia();
                endif;
                unset($data['id']);
                if ($item):
                    $oldFilename = $item->getFilename();
                    if ($data['filename'] != $item->getFilename()):
                        $ext = strtolower(pathinfo($oldFilename, PATHINFO_EXTENSION));
                        if ($data['filename'] . '.' . $ext != $oldFilename):
                            $newext = strtolower(pathinfo($data['filename'], PATHINFO_EXTENSION));
                            if ($newext && ($newext != $ext)):
                                $this->flashMessenger()->addWarningMessage('Can not change file extension');
                            endif;
                            $filename = basename($data['filename'], '.' . $newext);

                            $data['filename'] = $this->makeSafe($filename) . '.' . $ext;
                            if (strlen($data['filename']) > 250):
                                $this->flashMessenger()->addErrorMessage('File name so long');
                                return $this->redirect()->toRoute('home/medias/edit', ['id' => $item->getId()], ['query' => $currentQuery]);
                            endif;
                            $path = PATH_ROOT . '/' . $this->config['settings']['media']['mediapath'] . '/' . $item->getFolder();
                            rename($path . '/' . $oldFilename, $path . '/' . $data['filename']);

                        else:
                            $data['filename'] = $oldFilename;
                        endif;

                    endif;
                endif;

//                $data['ordering'] = (int) $data['ordering'];
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                // upload
                $adapter = new \Laminas\File\Transfer\Adapter\Http();
                $_files = $adapter->getFileInfo();
                if (!empty($_files)):
                    $mediaSettings = $this->getSettings('all');
                    if (!$mediaSettings || !$mediaSettings['media']['allow'] || !$mediaSettings['media']['mediapath']):
                        $this->flashMessenger()->addErrorMessage('Please configurate media first');
                        false;
                    endif;

                    $_allowed = (isset($mediaSettings['media']['allow']) && $mediaSettings['media']['allow']) ? explode(',', $mediaSettings['media']['allow']) : ['jpg', 'jpeg', 'png'];
                    $allowed = array_map('strtolower', $_allowed);

                    $dist = (isset($mediaSettings['media']['mediapath']) && $mediaSettings['media']['mediapath']) ? PATH_ROOT . DS . $mediaSettings['media']['mediapath'] : PATH_ROOT . DS . 'uploads';
//                        $itemid = $item->getId();
                    $now = new \DateTime();
                    $dateFolder = $now->format('Y-m-d');
                    foreach ($_files as $key => $files):
                        $context = strtolower($data['context']);
                        $folder = $data['folder'];
                        if ($files['error'] == 0):
                            $ext = pathinfo($files['name'], PATHINFO_EXTENSION);
                            $fileName = $this->makeSafe($files['name']) . '.' . $ext;
                            if (!in_array(strtolower($ext), $allowed)):
                                $this->flashMessenger()->addErrorMessage('File extension is not allowed. Please select the picture has extionsion as ' . implode(', ', $allowed));
                                return false;
                            endif;

                            $file = sprintf('%s/%s', $folder, $fileName);
                            $path = $dist . DS . $folder;

                            if (!file_exists($path)):
                                mkdir($path, 0755, true);
                            endif;
                            $adapter->addFilter('Rename', array(
                                'target' => $dist . DS . $file,
                                'overwrite' => true), $files['name']
                            );

                            if (isset($mediaSettings['media'][$context])):
                                list($width, $height) = explode('x', $mediaSettings['media'][$context], 2);
                                if ((int) $width <= 0):
                                    $width = 300;
                                else:
                                    $width = (int) $width;
                                endif;
                                if ((int) $height <= 0):
                                    $height = 300;
                                else:
                                    $height = (int) $height;
                                endif;
                            elseif (isset($size[$key])):
                                $width = $size[$key][0];
                                $height = $size[$key][1];
                            endif;

                            if ($adapter->receive($files['name'])):
                                $item->setFolder($folder);
                                $name = (isset($data['name']) && $data['name']) ? $data['name'] : $fileName;
                                $item->setName($name);
                                $item->setFilename($fileName);
                                $item->setContentSize($files['size']);
                                $item->setContentType($files['type']);
                                $item->setContext($context);
                                $item->setEnabled(1);

                                $this->em->persist($item);
                            else:
                                $this->flashMessenger()->addErrorMessage('Have error when uploading. Please submit again');

                            endif;
                        endif;
                    endforeach;
                    $this->em->persist($item);
                    $this->flush(['app-media']);
                endif;
                $id = $item->getId();
                return (isset($data['return'])) ? $this->redirect()->toRoute('home/medias/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/medias', [], ['query' => $currentQuery]);
            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository('AppEntity\AppMedia')->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/medias');
                endif;

                $form->bindForm($item);
            endif;

        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings']
        );
    }

    public function deleteAction() {
        return $this->deleteEntity('AppEntity\AppMedia');
    }

}
