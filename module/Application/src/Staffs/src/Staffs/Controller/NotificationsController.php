<?php

namespace Application\Staffs\Controller;

// zend libs
use Laminas\Mvc\Exception as Exception,
    AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class NotificationsController extends AbstractApplicationController {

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
        $qb = $this->em->getRepository('AppEntity\AppNotifications')->createQueryBuilder('a', 'a.id');
        if (!$user->isAdmin):
            $qb->where('a.user = ' . $user->getId());
        endif;

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        $state = (isset($datas['state']) && trim($datas['state']) != '') ? (int) $datas['state'] : '';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        if ($state !== ''):
            $state = (int) $state;
            $qb->andWhere('a.state = ' . $state);
        endif;
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) {
            $qb->andWhere('a.heading LIKE :like or a.content LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        }


        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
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
            'state' => $state,
            'ordering' => $ordering,
            'items' => $items
        );
        return $this->display($variables);
    }

    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $form = new \Application\Staffs\Form\NotiForm();
        $item = null;
        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository('AppEntity\AppNotifications')->find($data['id']);
                    if (!$item):
                        $item = new \AppEntity\AppNotifications();
                    else:

                    endif;
                else:
                    $item = new \AppEntity\AppNotifications();
                endif;

                if (isset($data['created']) && $data['created']):
                    $data['created'] = new \DateTime($data['created']);
                else:
                    $data['created'] = new \DateTime();
                endif;
                if (!isset($data['user']) || !($data['user'] = $this->em->getRepository('AppEntity\AppAdminUsers')->find($data['user']))):

                    unset($data['user']);
                endif;
                if (!isset($data['customer']) || !($data['customer'] = $this->em->getRepository('AppEntity\AppCustomers')->findOneBy(['code' => $data['customer']]))):

                    unset($data['customer']);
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
                    $this->flush();
                } catch (Exception $ex) {
                    echo '<pre>';
                    print_r($ex);
                    echo '</pre>';
                    exit;
                }
                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('All datas successfully saved')));
                return $this->redirect()->toRoute('home/notifications');
            endif;
        endif;

        if ((int) $id):
//            $this->flashMessenger()->addWarningMessage(sprintf($this->translator->translate('Không thể sửa được thông báo')));
//            return $this->redirect()->toRoute('home/notifications');
            $item = $this->em->getRepository('AppEntity\AppNotifications')->find($id);
            if (!$item):
                $this->flashMessenger()->addWarningMessage('Thông báo không tồn tại, vui lòng tạo mới');
                return $this->redirect()->toRoute('home/notifications/add', [], ['query' => $currentQuery]);
            endif;
            $fieldTypes = [
                'datetimefields' => ['created'],
                'manytoonefields' => ['user', 'customer'],
            ];
            $form->bindForm($item, $fieldTypes);
        endif;
        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings'],
        );
    }

    public function readAction() {
        if ($this->request->isPost()):
            $data = $this->request->getPost()->toArray();
            $ids = (isset($data['id']) && (array) $data['id']) ? (array) $data['id'] : [];
            if ($ids):


                $now = new \DateTime();
                $this->em->createQueryBuilder()
                        ->update('AppEntity\AppNotifications', 'a')
                        ->where("a.id IN (:ids)")
                        ->set('a.readtime', "'{$now->format('Y-m-d H:i:s')}'")
                        ->setParameter('ids', $ids)
                        ->getQuery()->execute();
                return new \Laminas\View\Model\JsonModel(['code' => 200, 'msg' => '']);
            endif;
            return new \Laminas\View\Model\JsonModel(['code' => 201, 'msg' => '']);
        else:
            $data = $this->request->getQuery()->toArray();
            $ids = (isset($data['id']) && (array) $data['id']) ? (array) $data['id'] : [];
            if ($ids):

                $now = new \DateTime();
                $this->em->createQueryBuilder()
                        ->update('AppEntity\AppNotifications', 'a')
                        ->where("a.id IN (:ids)")
                        ->set('a.readtime', "'{$now->format('Y-m-d H:i:s')}'")
                        ->setParameter('ids', $ids)
                        ->getQuery()->execute();

            endif;
            return $this->redirect()->toRoute('home/notifications');
        endif;
    }

    public function deleteAction() {
        return $this->deleteEntity('AppEntity\AppNotifications');
    }
}
