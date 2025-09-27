<?php

namespace Application\Pages\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class PagesController extends AbstractApplicationController {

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
        $this->mainEntity = \AppEntity\AppPages::class;
        $this->listRoute = 'home/pages';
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
//        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);
        $status = (!isset($datas['status']) || trim($datas['status']) == '') ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
        $qb->where('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like or a.excerpt LIKE :like or a.content LIKE :like')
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
        $form = new \Application\Pages\Form\Page($this->em, $item, $this->config);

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
                $id = (int) $data['id'];
                unset($data['id']);
                if ($data['created']??''):
                    $data['created'] = new \DateTime($data['created']);
                else:
                    $data['created'] = new \DateTime();
                endif;
                if (!trim($data['alias'])):
                    $data['alias'] = $this->createAlias($data['name']);
                else:
                    $data['alias'] = $this->createAlias(trim($data['alias']));
                endif;
                $qbcheck = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a');
                $qbcheck->select('count(a.id) counter');
                $qbcheck->where('a.alias =:alias')
                        ->setParameter('alias', $data['alias']);
                $qbcheck->andWhere('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
                $check = $qbcheck->andWhere("a.id!= $id")->setMaxResults(1)->getQuery()->getOneOrNullResult();
                if ($check && $check['counter']):
                    $data['alias'] = $data['alias'] . '_' . $this->random(5);
                endif;

                $data['ordering'] = (int) $data['ordering'];
                $data['views'] = (int) $data['views'];
                if (isset($data['likes'])):
                    $data['likes'] = (int) $data['likes'];
                endif;

                $data['content'] = (isset($data['content'])) ? $this->replaceLinkFile($data['content']) : '';
                if (isset($data['customfield']) && $data['customfield']):
                    $item->getCustomFields()->clear();
                    $customfields = [];
                    foreach ($data['customfield'] as $cfid => $customfield):
                        $values = $customfield['value'];
                        if (!isset($customfields[$cfid])):
                            $customfields[$cfid] = $this->em->getRepository('AppEntity\AppCustomField')->find($cfid);
                        endif;
                        if (!$customfields[$cfid]):
                            continue;
                        endif;
                        $parent = $customfields[$cfid]->getParent();
                        if ($parent && is_array($values)):
                            foreach ($values as $value):
                                $pageCustomFields = new \AppEntity\AppCustomFieldPage ();
                                $pageCustomFields->setPage($item);
                                $pageCustomFields->setParent($parent);
                                $pageCustomFields->setType($customfields[$cfid]->getType());
                                $pageCustomFields->setCustomField($customfields[$cfid]);
                                $pageCustomFields->setValue(is_array($value) ? implode("\n", $value) : $value);
                                $this->em->persist($pageCustomFields);
                            endforeach;
                        else:
                            $pageCustomFields = new \AppEntity\AppCustomFieldPage ();
                            $pageCustomFields->setPage($item);
                            $pageCustomFields->setType($customfields[$cfid]->getType());
                            $pageCustomFields->setCustomField($customfields[$cfid]);
                            $pageCustomFields->setValue(is_array($values) ? implode("\n", $values) : $values);
                            $this->em->persist($pageCustomFields);
                        endif;

                    endforeach;

                endif;
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                if (isset($data['isHome']) && $data['isHome']):
                    $this->em->createQueryBuilder()
                            ->update('AppEntity\AppPages', 'a')
                            ->where("a.isHome =1 and a.id!=" . $id)
                            ->set('a.isHome', "0")
                            ->getQuery()->execute();
                endif;
                $this->em->persist($item);
                $this->flush(['app-pages']);
//                $this->upload($item);
                $this->saveImage($item, $data);
                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $item->getId()], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM]))):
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
            'config' => $this->config['settings']
        );
    }

//    public function translateAction() {
//        $params = $this->params()->fromRoute();
//        $id = (int) $params['id'];
//        $lang = $params['lang'];
//        $listRoute = 'home/pages';
//        return parent::translate('\AppEntity\AppPages', $id, $lang, $listRoute);
//    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }
}
