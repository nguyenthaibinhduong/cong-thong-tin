<?php

namespace Application\Blocks\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class BlocksController extends AbstractApplicationController {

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
        $this->mainEntity = \AppEntity\AppBlocks::class;
        $this->listRoute = 'home/blocks';
    }

    public function listAction() {

        $user = $this->identity();
        if (!$user) :
            return $this->redirect()->toRoute('home/login');
        endif;
        $datas = $this->request->getQuery()->toArray();
        $limit = max(-1, (int) ($datas['limit'] ?? 20));
        $page = max(1, (int) ($datas['page'] ?? 1));
        $status = trim($datas['status'] ?? '');
        $language = trim($datas['language'] ?? '');
        $sortBy = trim($datas['ordering'] ?? 'a.id DESC');
        $search = trim($datas['search'] ?? '');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->where("a.type=1")->andWhere('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        if ($search) :
            $qb->andWhere('LOWER(a.name) LIKE LOWER(:like)')
                    ->setParameter('like', '%' . $search . '%');
        endif;
        if ($language !== '') :
            $qb->andWhere("a.lang='$language'");
        endif;
        if ($status !== '') :
            $qb->andWhere('a.status=' . (int) $status);
        endif;
        if ($limit > -1) :
            $qb->setMaxResults($limit);
        endif;
        $ordering = explode(' ', $sortBy);
        if (count($ordering) && $sortBy):
            $qb->orderBy($ordering[0], $ordering[1]);
        else:
            $qb->orderBy('a.id', 'desc');
        endif;
        $qbtotal = clone $qb;
        $total = $qbtotal->select('COUNT(DISTINCT a.id)')->getQuery()->getSingleScalarResult();
        $items = $qb->getQuery()->setFirstResult($firstResult)->getResult();

        $variables = array(
            'user' => $user,
            'search' => $search,
            'currentQuery' => $datas,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'config' => $this->config,
            'items' => $items
        );
        return $this->display($variables);
    }

    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user) :
            return $this->redirect()->toRoute('home/login');
        endif;
        $item = ($id) ? $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM]) : null;
        $form = new \Application\Blocks\Form\Block($this->em, $item, $this->config);

        //        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();

            $form->setData($data);
            if ($form->isValid()) :
                if ($data['id']) :
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item) :
                        $item = new $this->mainEntity();
                        $data['mainSystem'] = CURRENT_SYSTEM;
                    endif;
                else :
                    $item = new $this->mainEntity();
                    $data['mainSystem'] = CURRENT_SYSTEM;
                endif;
                unset($data['id']);
                $data['content'] = (isset($data['content'])) ? $this->replaceLinkFile($data['content']) : '';
                if(!($data['config']??false)):
                    $data['config'] = [];
                endif;
                $data['config']['image'] = $this->saveImage('', $data);
                $data['config'] = json_encode($data['config']);
                
                $data['type'] = 1;
                foreach ($data as $key => $value) :
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)) :
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-blocks']);
                $id = $item->getId();

                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else :
            if ($id) :
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))) :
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

        // dd($form);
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
//        $listRoute = 'home/blocks';
//        return parent::translate('\AppEntity\AppBlocks', $id, $lang, $listRoute);
//    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }
}
