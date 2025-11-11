<?php

namespace Application\Systems\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class SystemLogsController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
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
        $this->mainEntity = \AppEntity\AppSystemLog::class;
        $this->listRoute = 'home/system-logs';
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
//        $author = (!isset($datas['author']) || ((int) $datas['author'] < 1)) ? "" : (int) $datas['author'];
        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];
//        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);

        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->where("a.entity!=:entity")->setParameter('entity', 'filemanager');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
//        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;

//        if ($to_date) :
//            $from_date = date("Y-m-d H:i:s",strtotime($from_date));
//            $to_date = date("Y-m-d H:i:s",strtotime($to_date));
//            $qb->andWhere("a.created > '$from_date' AND a.created < '$to_date'");
//        endif;
//        if ($status !== ''):
//            $qb->andWhere('a.status=' . $status);
//        endif;
//        if ($language !== ''):
//            $qb->andWhere("a.language='$language'");
//        endif;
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
//            'search' => $search,
            'currentQuery' => $datas,
            'status' => $status,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items,
            'settings' => $this->config['settings'],
        );
        return $this->display($variables);
    }

    public function filelogAction() {
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $request = $this->getRequest();
        $default_limit = 20;
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? $default_limit : (int) $datas['limit'];
//        $author = (!isset($datas['author']) || ((int) $datas['author'] < 1)) ? "" : (int) $datas['author'];
        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];
//        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);

        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->where("a.entity=:entity")->setParameter('entity', 'filemanager');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
//        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;

//        if ($to_date) :
//            $from_date = date("Y-m-d H:i:s",strtotime($from_date));
//            $to_date = date("Y-m-d H:i:s",strtotime($to_date));
//            $qb->andWhere("a.created > '$from_date' AND a.created < '$to_date'");
//        endif;
//        if ($status !== ''):
//            $qb->andWhere('a.status=' . $status);
//        endif;
//        if ($language !== ''):
//            $qb->andWhere("a.language='$language'");
//        endif;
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
//            'search' => $search,
            'currentQuery' => $datas,
            'status' => $status,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items,
            'settings' => $this->config['settings'],
        );
        return $this->display($variables);
    }

   

    public function viewAction() {
         $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $id = $this->params()->fromRoute('id', '');
        $item = ($id)?$this->em->getRepository($this->mainEntity)->find($id):null;
        
        if (!$item):
            $this->flashMessenger()->addErrorMessage('Item does not exit');
            return $this->redirect()->toRoute('home/system-logs');
        endif;
        $variables = array(
            'item' => $item,
            'users'=>$this->em->getRepository(\AppEntity\AppAdminUsers::class)->createQueryBuilder('a','a.id')
            ->select('a.id,a.name')->getQuery()->getResult(),
            'settings' => $this->config['settings'],
        );
        return $this->display($variables);
    }

}
