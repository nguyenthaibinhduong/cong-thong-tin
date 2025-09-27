<?php

namespace Application\Posts\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class CommentsController extends AbstractApplicationController {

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
        $this->mainEntity = \AppEntity\AppComments::class;
        $this->listRoute = 'home/comments';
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
        $from_date = (!isset($datas['from-date'])) ? "" : $datas['from-date'];
        $to_date = (!isset($datas['to-date'])) ? "" : $datas['to-date'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->leftJoin('a.createdBy', 'c');
        $qb->leftJoin('a.post', 'po');
//        $qb->leftJoin('a.product', 'pr');
        $qb->where('(po is null or (po.mainSystem = :mainsystem))')->setParameter('mainsystem', CURRENT_SYSTEM);
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
//        if (!$user->getIsAdmin()):
//            $uid = $user->getId();
//            $qb->andWhere('a.createdBy = ' . $uid);
//        endif;
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.content LIKE :like or a.createdName LIKE :like or c.name LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;

        if ($from_date) :
            $from_date = new \DateTime($from_date);
            $qb->andWhere("a.created >= :fromdate")->setParameter('fromdate', $from_date->format('Y-m-d 00:00:00'));
        endif;
        if ($to_date) :
            $to_date = new \DateTime($to_date);
            $qb->andWhere("a.created <= :todate")->setParameter('todate', $to_date->format('Y-m-d 23:59:59'));
        endif;
        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->orderBy('a.id', 'desc');
        $items = $qb->addOrderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getResult();
//        echo $items = $qb->addOrderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getSQL();die;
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
            'status' => $status,
            'limit' => $limit,
            'total' => $total,
            'title' => $this->translator->translate('Reviews & Comments'),
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items,
            'languages' => $this->config['translator']['languages'],
        );
        return $this->display($variables);
    }

    public function form($id = 0) {
        $router = $this->params()->fromRoute();
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        $form = new \Application\Posts\Form\Comment($this->em, $item, $this->config);

        if ($request->isPost()) :

            $data = $request->getPost()->toArray();
            $form->setData($data);

            if ($form->isValid()):

                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item):
                        $item = new $this->mainEntity();
                    endif;
                else:
                    $item = new $this->mainEntity();
                endif;
                $id = (int) $data['id'];
                unset($data['id']);

//                if (!$data['createdBy']):
//                    $data['createdBy'] = $user;
//                else:
//                    $data['createdBy'] = $this->em->getRepository('AppEntity\AppAdminUsers')->find($data['createdBy']);
//                endif;
                if ($id):
                    unset($data['post']);
                    unset($data['replyOf']);
                endif;
                if ($data['created']):
                    $data['created'] = new \DateTime($data['created']);
                else:
                    $data['created'] = new \DateTime();
                endif;

                unset($data['id']);
//                $data['likes'] = (int) $data['likes'];
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
//                echo "<pre>";
//                print_r($field);die;
                $this->em->persist($item);
                $this->flush([], ['app-comments']);
                $id = $id ?: $item->getId();
                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:

            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;

                $fieldTypes = [
                    'manytoonefields' => ['post', 'replyOf',  'createdBy'],
                    'datetimefields' => ['created'],
                ];
                $form->bindForm($item, $fieldTypes);
            endif;

        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings'],
        );
    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }
}
