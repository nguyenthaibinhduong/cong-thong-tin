<?php

namespace Application\Customers\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class CustomersController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container = null) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppCustomers::class;
        $this->listRoute = 'home/customers';
    }

    public function listAction() {

        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        $request = $this->getRequest();
        $settings = $this->getSettings('all');
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? 20 : (int) $datas['limit'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        $state = (isset($datas['state']) && trim($datas['state']) != 'all') ? (int) $datas['state'] : '';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        if ($state !== ''):
            $state = (int) $state;
            $qb->andWhere('a.state = ' . $state);
        endif;
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search):
            $searchClean = $this->vietnametextclean($search);
            $qb->andWhere("LOWER(a.phone) LIKE :like or LOWER(a.email) LIKE :like or LOWER(a.username) LIKE :like or LOWER(a.name) LIKE :like or LOWER(a.code) LIKE :like")
                    ->setParameter('like', '%' . $searchClean . '%');
        endif;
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
            'items' => $items,
            'settings' => $settings
        );
        return $this->display($variables);
    }

    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $item = null;
        if ($id):
            $item = $this->em->getRepository($this->mainEntity)->find($id);
        endif;
        $form = new \Application\Customers\Form\Customers($this->em, $item, $this->config);
        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item):
                        $item = new $this->mainEntity();
                    endif;
                else:
                    $item = new $this->mainEntity();
                endif;
                if (!(isset($data['email'])) || !trim($data['email'])):
                    unset($data['email']);
                endif;

                $qbcheck = $this->em->getRepository($this->mainEntity)->createQueryBuilder('ua');

                if (isset($data['email']) && $data['email']):
//                    if ($data['email'] != 'xyz@gmail.com'):
                    $qbcheckemail = clone $qbcheck;
                    $qbcheckemail->select('count(ua.id) counter')->where('ua.email = :email')
                            ->setParameter('email', trim($data['email']));
                    if ($data['id']):
                        $qbcheckemail->andWhere('ua.id != ' . $data['id']);
                    endif;
                    if (($checker = $qbcheckemail->setMaxResults(1)->getQuery()->getOneOrNullResult()) && ($checker['counter'] > 3)):
                        $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Email đã tồn tại, vui lòng nhập email khác')));
                        return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
                    endif;
//                    endif;
                else:
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập email');
                    return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
                endif;
                if (isset($data['phone']) && $data['phone']):
//                    $qbcheckphone = clone $qbcheck;
//                    $qbcheckphone->select('count(ua.id) counter')->where('ua.phone = :phone')
//                            ->setParameter('phone', trim($data['phone']));
//                    if ($data['id']):
//                        $qbcheckphone->andWhere('ua.id != ' . $data['id']);
//                    endif;
//                    if (($checker = $qbcheckphone->setMaxResults(1)->getQuery()->getOneOrNullResult()) && ($checker['counter'] > 3)):
//                        $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Số điện thoại đã được dùng, vui lòng nhập số điện thoại khác')));
//                        return ($data['id']) ? $this->redirect()->toRoute('home/customers/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/customers/add', [], ['query' => $currentQuery]);
//                    endif;
                else:
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập số điện thoại');
                    return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);

                endif;

                $data['username'] = $data['email'];
                if (isset($data['username']) && trim($data['username'])):
                    $qbcheck->select('count(ua.id) counter')->where('ua.username = :username')
                            ->setParameter('username', trim($data['username']));
                else:
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập tên đăng nhập');
                    return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
                endif;
                if (!isset($data['name']) || !trim($data['name'])):
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập họ và tên');
                    return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
                endif;

//                $data['marketMechanism'] = trim($data['marketMechanism']);
                if ($data['id']):
                    $qbcheck->andWhere('ua.id != ' . $data['id']);
                else:
                    if (!trim($data['password'])):
                        $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Vui lòng nhập mật khẩu')));
                        return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
                    endif;
                endif;

                if (isset($data['password']) && $password = trim($data['password'])):
                    $data['password'] = password_hash($password, PASSWORD_DEFAULT, array('cost' => 12));
                else:
                    unset($data['password']);
                endif;
                if (($checker = $qbcheck->setMaxResults(1)->getQuery()->getOneOrNullResult()) && ($checker['counter'])):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Tên đăng nhập đã tồn tại')));
                    return ($data['id']) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
                endif;
                if (isset($data['created']) && $data['created']):
                    $data['created'] = $this->dateClean($data['created']);
                else:
                    $data['created'] = new \DateTime();
                endif;
                if (isset($data['gender']) && $data['gender'] != ''):
                    $data['gender'] = (int) $data['gender'];
                else:
                    unset($data['gender']);
                endif;
                if ($name = mb_strtoupper(trim($data['name']), "UTF-8")):
                    $data['name'] = $name;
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
                    $this->getOrCreateDefaultWallet($item);
                    $id = $item->getId();
                    if (!$item->getCode()):
                        $code = $this->hash($id);
                        $item->setCode($code);
                        $this->em->persist($item);
                        $this->flush(['app-customers']);
                    endif;

                    $this->saveImage($item, $data);
                } catch (Exception $ex) {
                    echo '<pre>';
                    print_r($ex);
                    echo '</pre>';
                    exit;
                }
                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('All datas successfully saved')));

                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        endif;
        if ((int) $id):
            $item = $this->em->getRepository($this->mainEntity)->find($id);
            if (!$item):
                $this->flashMessenger()->addWarningMessage('Khách hàng không tồn tại');
                return $this->redirect()->toRoute($this->listRoute . '/add', [], ['query' => $currentQuery]);
            endif;

            $fieldTypes = [
                'manytoonefields' => [],
                'datefields' => ['birthday', 'created'],
                'datetimefields' => [],
                'manytomanyfields' => [],
                'floatfields' => [],
            ];
            $form->bindForm($item, $fieldTypes);
        endif;
        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings']
        );
    }

    public function deleteAction() {
        return parent::deleteEntity($this->mainEntity);
    }
}
