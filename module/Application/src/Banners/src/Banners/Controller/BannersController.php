<?php

namespace Application\Banners\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class BannersController extends AbstractApplicationController {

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
        $this->mainEntity = \AppEntity\AppBanners::class;
        $this->listRoute = 'home/banners';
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
        $qb->where('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like')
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
        $item = ($id) ? $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM]) : null;
        $form = new \Application\Banners\Form\Banner($this->em, $item, $this->config);

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item):
                        $item = new $this->mainEntity();
                        $data['mainSystem'] = CURRENT_SYSTEM;
                    endif;
                else:
                    $item = new $this->mainEntity();
                    $data['mainSystem'] = CURRENT_SYSTEM;
                endif;

                if (isset($data['position']) && (int) $data['position']):
                    $data['position'] = $this->em->getRepository(\AppEntity\AppCategories::class)->find($data['position']);
                else:
                    $data['position'] = null;
                endif;
                unset($data['id']);
                $data['content'] = (isset($data['content'])) ? $this->replaceLinkFile($data['content']) : '';
                $data['settings'] = (isset($data['settings']) && $data['settings']) ? json_encode($data['settings']) :null;
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-banners']);
                $id = $item->getId();
                $this->saveImage($item, $data);
                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/banners');
                endif;
                $fieldTypes = [
                    'manytoonefields' => ['position'],
                ];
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

//    public function translateAction() {
//        $params = $this->params()->fromRoute();
//        $id = (int) $params['id'];
//        $lang = $params['lang'];
//        $listRoute = 'home/banners';
//        return parent::translate('\AppEntity\AppBanners', $id, $lang, $listRoute);
//    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }
}
