<?php

namespace Application\Customers\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class CityController extends AbstractApplicationController {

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
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository('AppEntity\AppLocationCity')->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->orderBy('a.ordering', 'desc');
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
            'title' => $this->translator->translate('Cities'),
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items
        );
        return $this->display($variables);
    }
     public function translateAction() {
        $params = $this->params()->fromRoute();
        $id = (int) $params['id'];
        $lang = $params['lang'];
        $listRoute = 'home/cities';
        return parent::translate('\AppEntity\AppLocationCity', $id, $lang, $listRoute);
    }

    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $item = ($id) ? $this->em->getRepository('AppEntity\AppLocationCity')->find($id) : null;
        $form = new \Application\Customers\Form\City($this->em, $item, $this->config);

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository('AppEntity\AppLocationCity')->find($data['id']);
                    if (!$item):
                        $item = new \AppEntity\AppLocationCity();
                    endif;
                else:
                    $item = new \AppEntity\AppLocationCity();
                endif;
                $data['ordering'] = (int)$data['ordering'];
                unset($data['id']);
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-location-city']);
//                $this->upload($item);
                if (isset($data['return'])):
                    if ($data['return'] == 'add'):
                        return $this->redirect()->toRoute('home/cities/add');
                    else:
                        return $this->redirect()->toRoute('home/cities/edit', ['id' => $item->getId()], ['query' => $currentQuery]);
                    endif;

                else:
                    return $this->redirect()->toRoute('home/cities', [], ['query' => $currentQuery]);
                endif;

            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository('\AppEntity\AppLocationCity')->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Mục này không tồn tại')));
                    return $this->redirect()->toRoute('home/cities');
                endif;
                $form->bindForm( $item);
                
            endif;

        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit city') : $this->translator->translate('Add new city'),
            'config' => $this->config['settings']
        );
    }

    public function deleteAction() {
        return parent::deleteEntity('AppEntity\AppLocationCity');
    }

}
