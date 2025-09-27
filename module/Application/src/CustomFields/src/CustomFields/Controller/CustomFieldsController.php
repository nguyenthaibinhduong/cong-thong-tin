<?php

namespace Application\CustomFields\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class CustomFieldsController extends AbstractApplicationController {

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
        $status = (!isset($datas['status']) || trim($datas['status']) == '') ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;
//        $locale = (isset($_COOKIE['blang']) && in_array($_COOKIE['blang'], ['vi', 'ko'])) ? $_COOKIE['blang'] : 'vi';
        $qb = $this->em->getRepository('AppEntity\AppCustomFieldGroup')->createQueryBuilder('a', 'a.id');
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
            'title' => $this->translator->translate('Custom fields'),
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
        $item = ($id) ? $this->em->getRepository('AppEntity\AppCustomFieldGroup')->find($id) : null;
        $form = new \Application\CustomFields\Form\CustomFieldGroup($this->em, $item, $this->config);

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository('AppEntity\AppCustomFieldGroup')->find($data['id']);
                    if (!$item):
                        $item = new \AppEntity\AppCustomFieldGroup();
                    else:
                        $item->getPages()->clear();
                    endif;
                else:
                    $item = new \AppEntity\AppCustomFieldGroup();
                endif;
                if (isset($data['pages']) && (array) $data['pages']):
                    foreach ($data['pages'] as $pid):
                        $page = $this->em->getRepository('AppEntity\AppPages')->find((int) $pid);
                        if ($page):
                            $item->addPage($page);
                        endif;
                    endforeach;
                endif;
                $customfields = (isset($data['customfields']) && $data['customfields']) ? json_decode($data['customfields'], true) : [];
                unset($data['customfields']);
                unset($data['id']);
                $data['ordering'] = (int) $data['ordering'];
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;

                $this->em->persist($item);
                $this->flush(['app-pages','app-custom-field-group']);
                $oldFieldIds = $item->getCustomFields()->getKeys();
                $updateKeys = [];
                if ($customfields):
                    foreach ($customfields as $customfield):
                        $_updateKeys = $this->bindCustomfielData($item, null, $customfield);
                        $updateKeys = array_merge($updateKeys, $_updateKeys);
                    endforeach;
                endif;

                $deleteItem = array_diff($oldFieldIds, $updateKeys);
                if ($deleteItem):
                    $this->em->createQueryBuilder()->delete('AppEntity\AppCustomField', 'au')->where('au.id IN (' . implode(',', $deleteItem) . ') ')->getQuery()->execute();
                endif;
                if (isset($data['return'])):
                    if ($data['return'] == 'add'):
                        return $this->redirect()->toRoute('home/custom-fields/add');
                    else:
                        return $this->redirect()->toRoute('home/custom-fields/edit', ['id' => $item->getId()], ['query' => $currentQuery]);
                    endif;

                else:
                    return $this->redirect()->toRoute('home/custom-fields', [], ['query' => $currentQuery]);
                endif;

            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository('\AppEntity\AppCustomFieldGroup')->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/custom-fields');
                endif;
                $fieldTypes = [
                    'manytomanyfields' => ['pages']
                ];
                $form->bindForm($item, $fieldTypes);
            endif;

        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit custom field') : $this->translator->translate('Add custom field'),
            'config' => $this->config['settings']
        );
    }

    public function bindCustomfielData(\AppEntity\AppCustomFieldGroup $group, \AppEntity\AppCustomField $parent = null, $data, $updateKeys = []) {
        $id = (int) $data['id'];
        unset($data['id']);
        $item = null;
        if ($id):
            if (!in_array($id, $updateKeys)):
                $updateKeys[] = $id;
            endif;
            $item = $this->em->getRepository('AppEntity\AppCustomField')->find($id);
        endif;
        if (!$item):
            $item = new \AppEntity\AppCustomField();
        endif;
        $data['fieldGroup'] = $group;
        $data['parent'] = $parent;
        foreach ($data as $key => $value):
            $field = 'set' . ucfirst($key);
            if (method_exists($item, $field)):
                $item->$field($value);
            endif;
        endforeach;
        $this->em->persist($item);
        if ($data['children']):
            foreach ($data['children'] as $childData):
                $updateKeys = $this->bindCustomfielData($group, $item, $childData, $updateKeys);
            endforeach;
        endif;
        return $updateKeys;
    }

    public function translateAction() {
        $params = $this->params()->fromRoute();
        $id = (int) $params['id'];
        $lang = $params['lang'];
        $listRoute = 'home/custom-fields';
        return parent::translate('\AppEntity\AppCustomFieldGroup', $id, $lang, $listRoute);
    }

    public function deleteAction() {
        return parent::deleteEntity('AppEntity\AppCustomFieldGroup');
    }

}
