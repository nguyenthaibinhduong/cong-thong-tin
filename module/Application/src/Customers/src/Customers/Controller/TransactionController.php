<?php

namespace Application\Customers\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class TransactionController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait,
        \AppKernel\Traits\UsersAwareTrait;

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
        $this->mainEntity = \AppEntity\AppWalletTransaction::class;
        $this->listRoute = 'home/transactions';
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

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.code LIKE :like or a.description LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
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
            'settings' => $this->getSettings('all')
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

        $backurl = $_SERVER['HTTP_REFERER'];
        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        $form = new \Application\Customers\Form\Transaction($this->em, $item, $this->config);

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                $admin = $this->em->getRepository(\AppEntity\AppAdminUsers::class)->find($user->id);
                $moreInfo = $data;
                $now = new \DateTime();
                unset($moreInfo['id']);
                unset($moreInfo['return']);
                unset($moreInfo['code']);
                $moreInfo['updateBy'] = $admin->id;
                $moreInfo['updated'] = $now->format('Y-m-d H:i:s');
                $data['info'][] = $moreInfo;

                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                    if (!$item):
                        $item = new $this->mainEntity();
                        $data['createdBy'] = $admin;
                        $data['code'] = $this->hash(time());
                        $data['hashCode'] = $this->generatorToken($moreInfo['amount'] . '_' . $data['code'] . '_' . $moreInfo['updated']);
                    endif;
                else:
                    $item = new $this->mainEntity();
                    $data['createdBy'] = $admin;
                    $data['code'] = $this->hash(time());
                    $data['hashCode'] = $this->generatorToken($moreInfo['amount'] . '_' . $data['code'] . '_' . $moreInfo['updated']);
                endif;
                $data['updateBy'] = $admin;
                $info = $item->info;

                if ($info):
                    $data['info'] = json_decode($info, true);
                endif;
                $data['info'] = json_encode($moreInfo);
                unset($data['id']);
                $data['wallet'] = ($router['action'] == 'add') ? $this->em->getRepository(\AppEntity\AppWallet::class)->find($data['wallet'] ?? 0) : $item->wallet;
                if (!$data['wallet']):
                    $this->flashMessenger()->addErrorMessage('Vui lòng chọn một ví điện tử');
                    return $this->redirect()->toUrl($backurl);
                endif;
                $currentBalance = (float) $data['wallet']->balance;
                $data['amount'] = (float) $data['amount'];

                if ($router['action'] == 'add'):
                    $data['created'] = $now;
                    if (in_array($data['type'], ['payment', 'withdraw']) && ($currentBalance < $data['amount'])):
                        $this->flashMessenger()->addErrorMessage('Số dư không đủ để thực hiện giao dịch. Số dư hiện tại là ' . $currentBalance);
                        return $this->redirect()->toUrl($backurl);
                    endif;
                    if ($data['status'] == 1):
                        if (in_array($data['type'], ['payment', 'withdraw'])):
                            $data['balanceAfter'] = $currentBalance - $data['amount'];
                        elseif (in_array($data['type'], ['deposit'])):
                            $data['balanceAfter'] = $currentBalance + $data['amount'];
                        elseif (in_array($data['type'], ['philanthropize'])):
                            $data['balanceAfter'] = $currentBalance;
                        endif;

                    endif;
                elseif ($router['action'] == 'edit'):
                    $oldStatus = $item->status;
                    if ($oldStatus != 1):
                        if ($data['status'] == 1):
                            $type = $item->type;
                            if (in_array($type, ['payment', 'withdraw']) && ($currentBalance < $data['amount'])):
                                $this->flashMessenger()->addErrorMessage('Số dư không đủ để thực hiện giao dịch. Số dư hiện tại là ' . $currentBalance);
                                return $this->redirect()->toUrl($backurl);
                            endif;

                            if (in_array($type, ['payment', 'withdraw'])):
                                $data['balanceAfter'] = $currentBalance - $data['amount'];
                            elseif (in_array($type, ['deposit'])):
                                $data['balanceAfter'] = $currentBalance + $data['amount'];
                            elseif (in_array($type, ['philanthropize'])):
                                $data['balanceAfter'] = $currentBalance;
                                if ($philanthropize = $item->philanthropize):
                                    $point = (float) $philanthropize->point;
                                    $newStatus = ($point > 1) ? 2 : 1;
                                    $philanthropize->setStatus($newStatus);
                                    $this->em->persist($philanthropize);
                                endif;
                            endif;
                        endif;
                    endif;
                endif;
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-wallet-transaction']);
                $updateWallet = $this->updateBalanceWallet($data['wallet'], $item);
                if ($updateWallet['status'] != 'success'):
                    $this->flashMessenger()->addErrorMessage($updateWallet['msg']);
                    return $this->redirect()->toUrl($backurl);
                endif;
//                $this->upload($item);
                if (isset($data['return'])):
                    if ($data['return'] == 'add'):
                        return $this->redirect()->toRoute($this->listRoute . '/add');
                    else:
                        return $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $item->getId()], ['query' => $currentQuery]);
                    endif;

                else:
                    return $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
                endif;

            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Mục này không tồn tại')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                $fieldTypes = [
                    'datetimefields' => 'created',
                    'manytoonefields' => 'wallet'
                ];

                $form->bindForm($item, $fieldTypes);

            endif;

        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->getSettings('all')
        );
    }

    public function deleteAction() {
        $cid = (array) $this->params()->fromQuery('cid', []) ?: (array) $this->params()->fromPost('cid', []);
        if (empty($cid)):
            $cid = (array) $this->params()->fromRoute('id', []);
        endif;
        $wallets = [];
        $philanthropizes = [];
        if (!empty($cid)):
            $transactions = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a')
                    ->where('a.id IN (:ids)')->setParameter('ids', $cid)
                    ->groupBy('a.wallet')
                    ->getQuery()
                    ->getResult();

            foreach ($transactions as $transaction):
                if ($philanthropize = $transaction->philanthropize):
                    $philanthropizes[] = $transaction->philanthropize;
                endif;
                $wallets[] = $transaction->wallet;
            endforeach;
        endif;

        $delete = parent::deleteEntity($this->mainEntity);
        foreach ($wallets as $wallet):
            $this->updateBalanceWallet($wallet);
        endforeach;
        foreach ($philanthropizes as $philanthropize):
            $point = (float) $philanthropize->point;
            $newStatus = ($point > 1) ? 1 : 0;
            $philanthropize->setStatus($newStatus);
            $this->em->persist($philanthropize);
        endforeach;
        $this->flush();
        return $delete;
    }
}
