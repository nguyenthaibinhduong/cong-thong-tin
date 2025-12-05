<?php

namespace Application\Resolutions\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class ResolutionsController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container = null) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppResolution::class;
        $this->listRoute = 'home/resolutions';
    }

    public function listAction() {


        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $request = $this->getRequest();
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? 20 : (int) $datas['limit'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $status = (!isset($datas['status']) || trim($datas['status']) == '') ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
//        $qb->where('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.code LIKE :like or a.shortDesc LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;
        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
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
            'settings' => $this->config['settings'],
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
        $item = ($id) ? $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id]) : null;
        $form = new \Application\Resolutions\Form\Resolution($this->em, $item, $this->config);

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item):
                        $item = new $this->mainEntity();
                        $data['created'] = new \DateTime();
                    endif;
                else:
                    $item = new $this->mainEntity();
                    $data['created'] = new \DateTime();
                endif;
                if (isset($data['organization'])):
                    $data['organization'] = $this->em->getRepository(\AppEntity\AppOrganization::class)->find($data['organization']);
                endif;
                if (isset($data['dateOfIssue'])):
                    $data['dateOfIssue'] = new \DateTime($data['dateOfIssue']);
                endif;
                unset($data['id']);
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-resolution']);
                $id = $item->getId();
                $this->saveImage($item, $data);
                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                $fieldTypes = ['datetimefields' => ['created'], 'datefields' => ['dateOfIssue'], 'manytoonefields' => ['organization']];
                $form->bindForm($item, $fieldTypes);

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
        return parent::deleteEntity($this->mainEntity);
    }

    public function importAction() {
        if ($this->request->isPost()):
            $data = $this->request->getPost()->toArray();
            $adapter = new \Laminas\File\Transfer\Adapter\Http();
            $_files = $adapter->getFileInfo();
            $isUpdateItem = (($data['actionitem'] ?? '') == 'override');
            $isOverride = (($data['actionfile'] ?? '') == 'override');
            if (!empty($_files)) :
                $allowed = ['zip'];
                foreach ($_files as $key => $files) :

                    if ($files['error'] == 0) :

                        $fileInfo = pathinfo($files["name"]);
                        $ext = strtolower($fileInfo['extension']);
                        $fileName = $this->makeSafe($fileInfo['filename']) . '.' . $ext;

                        if (!in_array(strtolower($ext), $allowed)) :

                            $this->flashMessenger()->addErrorMessage('The file is not in the correct format');
                            return $this->redirect()->toRoute($this->listRoute . '/import');
                        endif;
                        $dest = realpath(PATH_DATA . '/tmp');
                        $folder = 'import-resolutions';
                        $path = $dest . DS . $folder;
                        if (!file_exists($path)) :
                            mkdir($path, 0755, true);
                        endif;
                        $file = sprintf('%s/%s', $folder, $fileName);
                        $adapter->addFilter(
                                'Rename',
                                array(
                                    'target' => $dest . DS . $file,
                                    'overwrite' => true
                                ),
                                $files['name']
                        );

                        if (!$adapter->receive($files['name'])) :
                            $this->flashMessenger()->addErrorMessage('Không thể tải tệp lên');
                            return $this->redirect()->toRoute($this->listRoute . '/import');
                        else :
                            $zip = new \ZipArchive;
                            if ($zip->open($dest . DS . $file) === TRUE):
                                $extractedFiles = [];
                                $_fileMath = '';
                                $_ext = '';
                                $hasDocumentsFolder = false;
                                for ($i = 0; $i < $zip->numFiles; $i++):
                                    $stat = $zip->statIndex($i);
                                    $extractedFiles[] = $stat['name'];
                                    if ($stat['name'] == 'documents/'):
                                        $hasDocumentsFolder = true;
                                    endif;
                                    if (in_array($stat['name'], ['import.xlsx', 'import.xls'])):
                                        $_fileMath = $stat['name'];
                                        $_ext = str_replace('import.', '', $_fileMath);
                                    endif;
                                endfor;
//                                if (!$hasDocumentsFolder):
//                                    $this->flashMessenger()->addErrorMessage('Không tìm thấy thư mục documents');
//                                    return $this->redirect()->toRoute($this->listRoute . '/import');
//                                endif;
                                if (!$_fileMath):
                                    $this->flashMessenger()->addErrorMessage('Không tìm thấy tệp import.xls hoặc import.xlsx');
                                    return $this->redirect()->toRoute($this->listRoute . '/import');
                                endif;
                                $zip->extractTo($dest . DS . $folder); // giải nén vào thư mục hiện tại
                                $zip->close();
                                unlink($dest . DS . $file);
                                $excelFile = $dest . DS . sprintf('%s/%s', $folder, $_fileMath);
                                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader(ucfirst($_ext));
                                $spreadsheet = $reader->load($excelFile)->getActiveSheet()->toArray();
                                if ($spreadsheet) :
                                    unset($spreadsheet[0]);
                                endif;
                                if ($spreadsheet):
                                    $items = [];
                                    $organizations = [];
                                    foreach ($spreadsheet as $importData) :
                                        $code = trim($importData[0]);
                                        $isNew = false;
                                        $organizationName = $this->normalize(trim($importData[3]));
                                        if (!isset($organizations[$organizationName])):
                                            $organizations[$organizationName] = $this->em->getRepository(\AppEntity\AppOrganization::class)->findOneBy(['name' => $organizationName, 'type' => 1]);
                                            if (!$organizations[$organizationName]):
                                                $organizations[$organizationName] = new \AppEntity\AppOrganization();
                                                $organizations[$organizationName]->setName($organizationName);
                                                $organizations[$organizationName]->setType(1);
                                                $this->em->persist($organizations[$organizationName]);
                                            endif;
                                        endif;
                                        $items[$code] = $this->em->getRepository($this->mainEntity)->findOneBy(['code' => $code]);
                                        if (!$items[$code]):
                                            $isNew = true;
                                            $items[$code] = new $this->mainEntity();
                                            $items[$code]->setCode($code);
                                            $items[$code]->setCreated(new \DateTime());

                                        endif;
                                        $_docFileName = trim($importData[5]??'');
                                        if ($_docFileName):


                                            $_docFileMoved = sprintf('%s/%s/%s', $this->config['settings']['media']['mediapath'], 'resolutions', $_docFileName);
                                            $pathinfo = pathinfo($_docFileMoved);
                                            $_docFileNameSafe = $this->makeSafe($pathinfo['filename']) . '.' . $pathinfo['extension'];

                                            if (!file_exists(PATH_ROOT . DS . $pathinfo['dirname'])):
                                                mkdir(PATH_ROOT . DS . $pathinfo['dirname'], 0777, true);
                                            endif;
                                            $_docFileMoved = sprintf('%s/%s', $pathinfo['dirname'], $_docFileNameSafe);
                                            if ($hasDocumentsFolder):
                                                $_sourceFile = $dest . DS . sprintf('%s/%s', $folder . DS . 'documents', $_docFileName);

                                                $_dstFile = sprintf('%s/%s', PATH_ROOT, $_docFileMoved);
                                                if (is_file($_sourceFile)):
                                                    if (!is_file($_dstFile) || $isOverride):
                                                        copy($_sourceFile, $_dstFile);
                                                    endif;
                                                    @unlink($_sourceFile);
                                                endif;
                                            endif;
                                        endif;
                                        if ($isNew || $isUpdateItem):
                                            $items[$code]->setShortDesc($this->normalize(trim($importData[1])));
                                            $items[$code]->setDateOfIssue($this->dateClean($importData[2]));
                                            $items[$code]->setOrganization($organizations[$organizationName]);
                                            $items[$code]->setStatus((int) $importData[4]);
                                            $items[$code]->setDocumentFile($_docFileMoved);
                                        endif;
                                        $this->em->persist($items[$code]);

                                    endforeach;
                                endif;
                            else:
                                $this->flashMessenger()->addErrorMessage('Không thể giải nén');
                                return $this->redirect()->toRoute($this->listRoute . '/import');
                            endif;

                        endif;
                    endif;
                endforeach;
                $this->flush();
            endif;
            $this->flashMessenger()->addSuccessMessage('Nhập liệu thành công');
            return $this->redirect()->toRoute($this->listRoute);
        endif;
        return $this->display(['config' => $this->config['settings']]);
    }
}
