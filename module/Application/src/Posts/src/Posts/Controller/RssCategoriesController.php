<?php

namespace Application\Posts\Controller;

use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class RssCategoriesController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppCategories::class;
        $this->listRoute = 'home/feed-categories';
    }

    public function listAction() {

        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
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

//        $locale = (isset($_COOKIE['blang']) && in_array($_COOKIE['blang'], ['vi', 'ko'])) ? $_COOKIE['blang'] : 'vi';
        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->where("a.contenttype = 'feed'")->andWhere('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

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
        $qb->orderBy('a.rgt', 'asc');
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
            'items' => $items,
            'config' => $this->config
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
        $form = new \Application\Posts\Form\CategoryRss($this->em, $item, $this->config);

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
//                    else:
//                        if ($translateOf = $item->getTranslateOf()):
//                            $data['status'] = $translateOf->getStatus();
//                        endif;
                    endif;
                else:
                    $item = new $this->mainEntity();
                    $data['mainSystem'] = CURRENT_SYSTEM;
                endif;
                unset($data['id']);
                if ($data['parent'] ?? false):
                    $data['parent'] = $this->em->getRepository($this->mainEntity)->find($data['parent']);

                else:
                    $data['parent'] = null;
                endif;
                $data['name'] = trim($data['name']);
                if (!trim($data['alias'])):
                    $data['alias'] = $this->createAlias($data['name']);
                else:
                    $data['alias'] = $this->createAlias(trim($data['alias']));
                endif;

                $qbcheck = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a');
                $qbcheck->select('count(a.id) counter');
                $qbcheck->where('a.alias =:alias')
                        ->andWhere("a.contenttype='feed'")
                        ->andWhere('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM)
                        ->setParameter('alias', $data['alias']);
                $check = $qbcheck->andWhere("a.id!= $id")->setMaxResults(1)->getQuery()->getOneOrNullResult();
                if ($check && $check['counter']):
                    $data['alias'] = $data['alias'] . '-' . $this->random(5);
                endif;
                $data['ordering'] = (int) ( $data['ordering'] ?? 0);
                $attr = ($data['attr'] ?? null);
                if ($attr['urlrss'] ?? false):
                    $attr['urlrss'] = array_filter($attr['urlrss']);
                    $attr['urlrss'] = array_slice($attr['urlrss'], 0, 10);
                endif;
                $data['attr'] = json_encode($attr);
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-categories']);
                $this->rebuildTree();
//                $this->upload($item);
                if (isset($data['return'])):
                    if ($data['return'] == 'add'):
                        return $this->redirect()->toRoute($this->listRoute . '/add');
                    else:
                        return $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $item->getId()], ['query' => $currentQuery]);
                    endif;

                else:
                    return $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
                endif;

            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                $fieldTypes = ['manytoonefields' => ['parent']];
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
//        $listRoute = 'home/post-categories';
//        return parent::translate($this->mainEntity, $id, $lang, $listRoute);
//    }

    public function deleteAction() {
        $response = parent::deleteEntity($this->mainEntity);
        $this->rebuildTree();
        return $response;
    }
}
