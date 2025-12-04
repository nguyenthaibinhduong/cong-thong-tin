<?php

declare(strict_types=1);

namespace Application\Delegates\Controller;

use AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;

use \Application\Delegates\Form\Term as TermForm;

class TermsController extends AbstractApplicationController
{

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container)
    {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppTerms::class;
        $this->listRoute = 'home/terms'; 
    }

    public function listAction()
    {
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        $request = $this->getRequest();
        $default_limit = 20;
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? $default_limit : (int) $datas['limit'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];

        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];

        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('t', 't.id');

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 't.ordering ASC, t.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;

        if ($search) :
            $qb->andWhere('t.name LIKE :like')
                ->setParameter('like', '%' . $search . '%');
        endif;

        if ($status !== ''):
            $qb->andWhere('t.status=' . $status);
        endif;

        $qb->addOrderBy($order, $typeOrder)
            ->setMaxResults($limit)
            ->getQuery()
            ->setFirstResult($firstResult)
            ->getResult();
            
        $items = $qb->getQuery()->getResult();

        $totalQb = clone $qb;
        $total = $totalQb->select('count(t.id)')->setMaxResults(null)->setFirstResult(0)->getQuery()->getSingleScalarResult();

        $variables = array(
            'user' => $user,
            'search' => $search,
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

    public function form($id = 0)
    {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();

        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        $router = $this->params()->fromRoute();

        $form = new TermForm($this->em, $item, $this->config);

        if ($request->isPost()) :
            $data = $request->getPost()->toArray();

            $form->setData($data);

            if ($form->isValid()):

                if (isset($data['id']) && $data['id'] && $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                else:
                    $item = new $this->mainEntity();
                endif;

                if (!$item) {
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Error initializing item.')));
                    return $this->redirect()->toRoute($this->listRoute);
                }

                if (!trim($data['alias'])):
                    $data['alias'] = $this->createAlias($data['name']);
                else:
                    $data['alias'] = $this->createAlias(trim($data['alias']));
                endif;
                
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                
                $this->em->persist($item);
                $this->flush(['app-terms']); 

                $id = $item->getId();

                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('The term has been saved successfully')));

                $routeAction = ($router['action'] == 'add' || $router['action'] == 'clone') ? 'edit' : $router['action'];
                return (isset($data['return'])) ?
                    $this->redirect()->toRoute($this->listRoute . '/' . $routeAction, ['id' => $id], ['query' => $currentQuery]) :
                    $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;

        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;

                $form->bindForm($item); 
            endif;
        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit Term') : $this->translator->translate('Add Term'),
            'config' => $this->config['settings']
        );
    }

    public function deleteAction()
    {
        $params = $this->params();
        $cid = (array) $params->fromQuery('cid', array()) ?: (array) $params->fromPost('cid', array());

        if (empty($cid)):
            $cid = (array) $params->fromRoute('id', array());
        endif;

        if (empty($cid)):
            $this->flashMessenger()->addErrorMessage('Please select at least an item');
            return $this->redirect()->toRoute($this->listRoute);
        endif;

        $qb = $this->em->createQueryBuilder()->delete($this->mainEntity, 'at');


        $qb->where('at.id IN (' . implode(',', $cid) . ') ')->getQuery()->execute();


        $this->flashMessenger()->addSuccessMessage('Xóa thành công');

        return $this->redirect()->toRoute($this->listRoute);
    }
}