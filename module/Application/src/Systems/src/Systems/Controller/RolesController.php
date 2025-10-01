<?php

namespace Application\Systems\Controller;

// zend libs
use Laminas\Mvc\Exception as Exception,
    AppKernel\Controller\AbstractApplicationController;
use Application\Systems\Form\RoleForm;
// doctrine
use Doctrine\ORM\EntityManager;
use AppEntity\AppRoles;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class RolesController extends AbstractApplicationController {

    // using traits to define some interface's methods which was required by ElasticSearchAwareInterface
    // cai nay hay nha em Bai. khong can fai viet lai interface's method right here em nha.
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
        $this->mainEntity = \AppEntity\AppRoles::class;
        $this->listRoute = 'home/roles';
    }

    public function listAction() {

        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $request = $this->getRequest();
        $settings = $this->getSettings();
        // search tren trinh duyet
        $datas = $request->getQuery()->toArray();
        $default_limit = 20;
        $limit = (isset($datas['limit'])) ? (int) $datas['limit'] : $default_limit;
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $firstResult = ($page - 1) * $limit;

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a');

        if ($search) {
            $qb->andWhere('a.name LIKE :like or a.description LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        }
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $items = $qb
                ->addOrderBy($order, $typeOrder)
                ->getQuery()
                ->setFirstResult($firstResult)
                ->setMaxResults($limit)
                ->getResult();
        $total = $qb->select('count(a.id)')->getQuery()->setFirstResult(0)->setMaxResults(1)->getSingleResult();
        if ($total):
            $total = (int) array_shift($total);
        else:
            $total = 0;
        endif;
        $variables = array(
            'user' => $user,
            'search' => $search,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'ordering' => $ordering,
            'from' => $firstResult,
            'search' => $search,
            'settings' => $settings,
            'items' => $items,
            'currentQuery' => $datas
        );
        return $this->display($variables);
    }

    public function form($id = 0) {

        $form = new RoleForm($this->em);
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $item = null;

        if ($request->isPost()) {
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                $data['activeRules'] = ($data['rules'])?implode(',', array_keys($data['rules'])):'';
                $data['rules'] = json_encode($data['rules']);

                if ($data['id']):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                else:
                    $item = new AppRoles();
                endif;
                if (isset($data['isDefault']) && $data['isDefault']):
                    $this->em->createQueryBuilder()->update($this->mainEntity, 'j')
                            ->set('j.isDefault', 0)
                            ->getQuery()->execute();
                endif;
                unset($data['id']);
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);

                try {
                    $this->flush(['app-admin-users']);
                } catch (Exception $ex) {
                    echo '<pre>';
                    print_r($ex);
                    echo '</pre>';
                    exit;
                }
                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('All datas saved')));

                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute.'/edit', array('id' => $item->getId(), [], ['query' => $currentQuery])) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        }
        if ($id):
            $item = $this->em->getRepository($this->mainEntity)->find($id);
            if (!$item):
                $this->flashMessenger()->addWarningMessage('This role is not exist, you can create new one');
                return $this->redirect()->toRoute($this->listRoute.'/add');
            endif;
            $elems = $form->getElements();

            foreach ($elems as $key => $elem) :
                $function = 'get' . ucfirst($key);
                if (method_exists($item, $function)):

                    try {
                        if ($key == 'rules'):
                            $elem->setValue(json_decode($item->$function()));
                        else:
                            $elem->setValue($item->$function());
                        endif;
                    } catch (Exception $exc) {
                        echo $exc->getTraceAsString();
                    }
                endif;
            endforeach;
        endif;
        $routes = $this->embedRouter($this->config['router']['routes']);

        return array(
            'routes' => $routes,
            'item' => $item,
            'currentQuery' => $currentQuery,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit permission') : $this->translator->translate('Add permission'),
        );
    }

    public function deleteAction() {
        return $this->deleteEntity($this->mainEntity);
    }

    private function embedRouter($router = array(), $embeded = array(), $parentkey = '', $level = 0) {
        if (!empty($router)):
            $level++;
            foreach ($router as $key => $r):
                if (strpos($r['options']['defaults']['controller'], 'Application') === false):
                    continue;
                endif;
                if (isset($r['group'])):
                    $groupname = $r['group'];
                else:
                    $groupname = 'ungroup';
                endif;
                if (!isset($embeded[$groupname])):
                    $embeded[$groupname] = [];
                endif;
                if (!isset($embeded[$groupname][$parentkey . $key])):
                    $embeded[$groupname][$parentkey . $key] = $r['options']['defaults'];
                    $embeded[$groupname][$parentkey . $key]['label'] = $r['options']['label'] ?? $r['label'] ?? '';
                    if (isset($r['public'])):
                        $embeded[$groupname][$parentkey . $key]['public'] = true;
                    else:
                        $embeded[$groupname][$parentkey . $key]['public'] = false;
                    endif;
                    if (isset($r['adminonly'])):
                        $embeded[$groupname][$parentkey . $key]['adminonly'] = $r['adminonly'];
                    else:
                        $embeded[$groupname][$parentkey . $key]['adminonly'] = false;
                    endif;

                    $embeded[$groupname][$parentkey . $key]['level'] = $level - 1;
                endif;
                if (isset($r['child_routes'])):
                    $embeded = $this->embedRouter($r['child_routes'], $embeded, $parentkey . $key . '/', $level);
                endif;
            endforeach;

        endif;
        ksort($embeded);
        return $embeded;
    }
}
