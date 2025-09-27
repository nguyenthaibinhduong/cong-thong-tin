<?php

namespace Application\Blocks\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class WidgetController extends AbstractApplicationController {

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
        $this->mainEntity = \AppEntity\AppWidget::class;
        $this->listRoute = 'home/widgets';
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
        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;
         if ($language !== ''):
            $qb->andWhere("a.lang='$language'");
        endif;
        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->orderBy($order, $typeOrder)->addOrderBy('a.id', 'desc');
        $items = $qb->getQuery()->setFirstResult($firstResult)->getResult();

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
            'config'=>$this->config,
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
        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        $form = new \Application\Blocks\Form\Widget($this->em, $item, $this->config);

//        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id']):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item):
                        $item = new $this->mainEntity();
                    endif;
                else:
                    $item = new $this->mainEntity();
                endif;
                unset($data['id']);
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-widget']);
                $id = $item->getId();
                $this->saveMedia($item, $data);
                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute.'/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                 $fieldTypes = [
                    'manytoonefields' => ['category'],
                    'datetimefields' => ['created'],
                ];
                $form->bindForm($item, $fieldTypes);
            endif;

        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
//            'title' => ($id) ? $this->translator->translate('Edit widget') : $this->translator->translate('Add new widget'),
            'config' => $this->config['settings']
        );
    }

//    public function translateAction() {
//        $params = $this->params()->fromRoute();
//        $id = (int) $params['id'];
//        $lang = $params['lang'];
//        $listRoute = 'home/widgets';
//        return parent::translate($this->mainEntity, $id, $lang, $listRoute);
//    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }

}
