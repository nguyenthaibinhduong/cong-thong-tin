<?php

namespace Application\Posts\Controller;

use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class FaqsController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $settings;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->settings = $this->getSettings('all');
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppFaqs::class;
        $this->listRoute = 'home/faqs';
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
//        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);
        if (!$page || $page < 0):
            $page = 1;
        endif;
//        $locale = (isset($_COOKIE['blang']) && in_array($_COOKIE['blang'], ['vi', 'ko'])) ? $_COOKIE['blang'] : 'vi';
        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->where('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('(a.question LIKE :like or a.answer LIKE :like)')
                    ->setParameter('like', '%' . $search . '%');
        endif;
//        if ($language !== ''):
//            $qb->andWhere("a.lang='$language'");
//        endif;
        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->addOrderBy('a.ordering', 'asc');
        $items = $qb->orderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getResult();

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
            'config' => $this->settings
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
        $form = new \Application\Posts\Form\Faq($this->em, $item, $this->config);

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $data['id'], 'mainSystem' => CURRENT_SYSTEM]);
                    if (!$item):
                        $item = new $this->mainEntity();
                        $data['mainSystem'] = CURRENT_SYSTEM;
                    endif;
                else:
                    $item = new $this->mainEntity();
                $data['mainSystem'] = CURRENT_SYSTEM;
                endif;
                unset($data['id']);
                $data['ordering'] = (int) $data['ordering'];
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->em->flush();
                $this->upload($item);
                if (isset($data['return'])):
                    if ($data['return'] == 'add'):
                        return $this->redirect()->toRoute('home/faqs/add');
                    else:
                        return $this->redirect()->toRoute('home/faqs/edit', ['id' => $item->getId()], ['query' => $currentQuery]);
                    endif;

                else:
                    return $this->redirect()->toRoute('home/faqs', [], ['query' => $currentQuery]);
                endif;

            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM]))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/faqs');
                endif;

                $fieldTypes = [
                    'manytoonefields' => ['category'],
                    'datefields' => [],
                    'datetimefields' => [],
                    'mediafields' => [],
                    'manytomanyfields' => ['subProducts'],
                    'floatfields' => ['price', 'saleprice'],
                ];
                $form = $this->bindForm($form, $item, $fieldTypes);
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
//        $listRoute = 'home/faqs';
//        return parent::translate($this->mainEntity, $id, $lang, $listRoute);
//    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }

}
