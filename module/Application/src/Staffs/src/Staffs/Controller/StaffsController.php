<?php

namespace Application\Staffs\Controller;

// zend libs
use Laminas\Mvc\Exception as Exception,
    AppKernel\Controller\AbstractApplicationController;
// other libs
//    Imagine\Gd\Imagine as Imagine,
//    Imagine\Image\Box as Box,
//    DateTime;
use Application\Staffs\Form\ChangePassword,
    Application\Staffs\Form\Profile as ProfileForm,
    Application\Staffs\Form\Staff as StaffForm;
// doctrine
use Doctrine\ORM\EntityManager;
use AppEntity\AppAdminUsers;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class StaffsController extends AbstractApplicationController {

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
        $qb = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        $state = (isset($datas['state']) && trim($datas['state']) != '') ? (int) $datas['state'] : '';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
        $_s_role = (isset($datas['roles']) && !empty($datas['roles']) && !in_array('', $datas['roles'])) ? $datas['roles'] : [];
        if (!$user->getIsAdmin()):
            $qb->andWhere('(a.isAdmin != 1)');
        endif;
        if ($state !== ''):
            $state = (int) $state;
            $qb->andWhere('a.state = ' . $state);
        endif;
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) {
            $qb->andWhere('a.phone LIKE :like or a.email LIKE :like or a.username LIKE :like or a.name LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        }
        if (!empty($_s_role)) {
            $qb->andWhere('a.roles IN (:roles)')
                    ->setParameter('roles', $_s_role);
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
        $roles = $this->em->getRepository('AppEntity\AppRoles')->createQueryBuilder('a')
                ->select('a.id,a.name')
                ->addOrderBy('a.id', 'ASC')
                ->getQuery()
                ->getResult();

        $variables = array(
            'user' => $user,
            'search' => $search,
            'currentQuery' => $datas,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'search_role' => $_s_role,
            'roles' => $roles,
            'state' => $state,
            'ordering' => $ordering,
            'title' => $this->translator->translate('Staffs'),
            'items' => $items
        );
        return $this->display($variables);
    }

    public function form($id = 0, $profileForm = false) {

        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        !$profileForm ? $form = new StaffForm($this->em, $this->config) : $form = new ProfileForm($this->em);
        $item = null;
        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository('AppEntity\AppAdminUsers')->find($data['id']);
                    if (!$item):
                        $item = new AppAdminUsers();
                        $data['created'] = new \DateTime();
                    else:
                        if (isset($data['created']) && $data['created']):
                            $data['created'] = new \DateTime($data['created']);
                        else:
                            unset($data['created']);
                        endif;
                    //$this->em->createQueryBuilder()->delete('AppEntity\AppWorkflowUser', 'a')->where('a.user = '.$data['id'])->getQuery()->execute();
                    endif;
                else:
                    $item = new AppAdminUsers();
                    $data['created'] = new \DateTime();
                endif;
                if (isset($data['enable2FA']) && $data['enable2FA']):
                    if (!$item->getEnable2FA()):
                        $secret = $data['code'];
                        $code = $data['testcode'];
                        $g = new \Sonata\GoogleAuthenticator\GoogleAuthenticator();
                        if (!$g->checkCode($secret, $code)):
                            $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Code is wrong')));
                            return (!$profileForm) ? $this->redirect()->toRoute('home/staffs/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/staffs/edit-profile', ['id' => $id], ['query' => $currentQuery]);
                        endif;
                    endif;
                else:
                    $data['code'] = '';
                endif;
                if (!($accessToken = $item->getAccessToken())):
                    $data['accessToken'] = bin2hex(openssl_random_pseudo_bytes(16));
                endif;
                if (!(isset($data['email'])) || !trim($data['email'])):
                    unset($data['email']);
                endif;
                $qbcheck = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('ua');
                if (isset($data['username'])):
                    $qbcheck->select('count(ua.id)')->where('ua.username = :username')
                            ->setParameter('username', trim($data['username']));
                endif;

                if ($data['id']):
                    $qbcheck->andWhere('ua.id != ' . $data['id']);

                else:
                    if (!trim($data['password'])):
                        $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Please enter the password')));
                        if ($router['action'] == 'clone'):
                            return $this->redirect()->toRoute('home/staffs/clone', ['id' => $data['id']], ['query' => $currentQuery]);
                        endif;
                        return ($data['id']) ? $this->redirect()->toRoute('home/staffs/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/staffs/add', [], ['query' => $currentQuery]);
                    endif;
                endif;
                if (isset($data['password']) && $password = trim($data['password'])):
                    $data['password'] = password_hash($password, PASSWORD_DEFAULT, array('cost' => 12));
                else:
                    unset($data['password']);
                endif;
                if ($qbcheck->getQuery()->getFirstResult()):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Tên đăng nhập đã tồn tại')));
                    return ($data['id']) ? $this->redirect()->toRoute('home/staffs/edit', ['id' => $data['id']], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/staffs/add', [], ['query' => $currentQuery]);
                endif;
                if (isset($data['birthday']) && $data['birthday']):
                    $data['birthday'] = new \DateTime($data['birthday']);
                else:
                    unset($data['birthday']);
                endif;
                if (isset($data['gender']) && $data['gender'] != ''):
                    $data['gender'] = (int) $data['gender'];
                else:
                    unset($data['gender']);
                endif;
                $regions = $sections = [];
                if (isset($data['roles'])):
                    $data['roles'] = $this->em->getRepository('AppEntity\AppRoles')->find((int) $data['roles']);
                endif;
                if (isset($data['agency'])):
                    $data['agency'] = $this->em->getRepository('AppEntity\AppAgencies')->find((int) $data['agency']);
                endif;
                if (isset($data['referral'])):
                    $data['referral'] = $this->em->getRepository('AppEntity\AppAdminUsers')->find((int) $data['referral']);
                else:
                    $data['referral'] = null;
                endif;
                $action = $this->params()->fromRoute('action', '');




                unset($data['createtype']);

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
                    $id = $item->getId();
                    $this->saveMedia($item, $data);
                } catch (Exception $ex) {
                    echo '<pre>';
                    print_r($ex);
                    echo '</pre>';
                    exit;
                }
                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('All datas successfully saved')));

                if ($profileForm):
                    return $this->redirect()->toRoute('home/staffs/edit-profile', ['id' => $id], ['query' => $currentQuery]);
                else:
                    return (isset($data['return'])) ? $this->redirect()->toRoute('home/staffs/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/staffs', [], ['query' => $currentQuery]);
                endif;
            endif;
        endif;
        if ((int) $id):
            $item = $this->em->getRepository('AppEntity\AppAdminUsers')->find($id);
            if (!$item):
                $this->flashMessenger()->addWarningMessage('This staff is not exist, you can create new one');
                return $this->redirect()->toRoute('home/staffs/add', [], ['query' => $currentQuery]);
            endif;
            if ($item->getIsAdmin() && !$user->getIsAdmin()):
                $this->flashMessenger()->addErrorMessage('You can not edit info of Super Administrator');
                return $this->redirect()->toRoute('home/staffs', [], ['query' => $currentQuery]);
            endif;
            $fieldTypes=[
                'datefields' => ['birthday', 'created'],
                'manytoonefields'=>['roles'],
                'mediafields' => ['avatar']
            ];
            $form->bindForm($item, $fieldTypes);
        endif;
        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings'],
            'staffs' => $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a INDEX BY a.id')
                    ->select('a.id as value,a.name as label')
                    ->where('a.state=1 and (a.isAdmin is null or a.isAdmin !=1)')
                    ->addOrderBy('a.id', 'ASC')->getQuery()->getArrayResult(),
            'title' => ($id) ? (($profileForm) ? $this->translator->translate('Update profile') : $this->translator->translate('Edit staff')) : $this->translator->translate('Add new staff'),
        );
    }

    public function changePasswordAction() {
        $user = $this->identity();
        $request = $this->getRequest();
        $query = $request->getQuery();
        if ((!$user && !$query['code'])):
            return $this->redirect()->toRoute('home/login');
        endif;
        $item = $user;
        $form = new ChangePassword();
        // $settings = $this->getSettings();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):

                if ($user->getId() != (int) $data['id']):
                    return $this->redirect()->toRoute('home/staffs/change-password');
                endif;

                $password = trim($data['password']);
                $repassword = trim($data['repassword']);
                if ($password != $repassword):
                    $this->flashMessenger()->addErrorMessage('Mật khẩu không khớp');
                    return $this->redirect()->toRoute('home/staffs/change-password');
                endif;
                if (strlen($password) < 6):
                    $this->flashMessenger()->addErrorMessage('Mật khẩu ít nhất có 6 ký tự');
                    return $this->redirect()->toRoute('home/staffs/change-password');
                endif;
                unset($data['repassword']);
                $data['updatePassword'] = 1;
                $data['password'] = password_hash($password, PASSWORD_DEFAULT, array('cost' => 12));
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);

                try {
                      $this->flush([],['app-admin-users']);
                } catch (Exception $ex) {
                    echo '<pre>';
                    print_r($ex);
                    echo '</pre>';
                    exit;
                }
                return $this->redirect()->toRoute('home');
            endif;
        }

        $variables = array(
            'item' => $item,
            'form' => $form,
            'title' => $this->translator->translate('Change password'),
        );
        return $this->display($variables);
    }

    public function deleteAction() {
        $params = $this->params();
        $cid = (array) $params->fromQuery('cid', array()) ?: (array) $params->fromPost('cid', array());
        if (empty($cid)):
            $cid = (array) $params->fromRoute('id', array());
        endif;
        if (empty($cid)):
            $this->flashMessenger()->addErrorMessage('Please select at least an item');
            return $this->redirect()->toRoute('home/staffs');
        endif;
        $qb = $this->em->createQueryBuilder()->delete('AppEntity\AppAdminUsers', 'au');
        $qb->where('au.id IN (' . implode(',', $cid) . ') AND (au.isAdmin != 1 or au.isAdmin is NULL)')->getQuery()->execute();
        $this->flashMessenger()->addSuccessMessage('Xóa nhân viên thành công, lưu ý, không thể xóa nhân Super Admin');

        return $this->redirect()->toRoute('home/staffs');
    }

    public function importAction() {
        $adapter = new \Laminas\File\Transfer\Adapter\Http();
        $_files = $adapter->getFileInfo();
    }

    public function editProfileAction() {
        $id = $this->params()->fromRoute('id', '');
        if (!$id && $this->request->isGet()):
            $rm = $this->getEvent()->getRouteMatch();
            $matched = $rm->getMatchedRouteName();
            $routers = explode('/', $matched);
            array_pop($routers);
            $router = implode('/', $routers);
            $this->flashMessenger()->addErrorMessage('The staff does not exist');
            return $this->redirect()->toRoute($router);
        endif;
        $variables = $this->form($id, true);
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        return $this->display($variables);
    }

    public function emailForgotPasswordAction() {
        $user = $this->identity();
        if ($user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $request = $this->getRequest();
        $now = new \DateTime();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();
            $qbcheck = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a')
                    ->where('a.email = :email')
                    ->setParameter('email', $data['email'])
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();
            if (!$qbcheck):
                $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Wrong email address')));
                return $this->redirect()->toRoute('home/staffs/email-forgot-password');
            endif;
            $recoverCode = $this->random(10);
            $info = [
                'id' => $qbcheck->getId(),
                'name' => $qbcheck->getName(),
                'email' => $qbcheck->getEmail(),
                'recoverCode' => $recoverCode
            ];
            $qbcheck->setRecoverCode($recoverCode);
            $notification = new \AppEntity\AppNotifications();
            $notification->setContent('You have requested a login password reset.')
                    ->setCreated($now)
                    ->setReflink('')
                    ->setHeading('Login Password Reset.')
                    ->setUser($qbcheck);
            $this->em->persist($notification);
            $this->em->persist($qbcheck);
              $this->flush(['app-admin-users']);
            $send = $this->sendEmail($info, 'emails/forgot_password_request.phtml', $info['email'], "Login Password Reset");
            if ($send):
                $this->flashMessenger()->addSuccessMessage('An email has been sent to your email');
            else:
                $this->flashMessenger()->addErrorMessage('Can not send email now');
            endif;
            return $this->redirect()->toRoute('home/login');
        }

        return $this->display(['settings' => $this->config['settings']]);
    }

    public function forgotPasswordAction() {
        $request = $this->getRequest();
        $form = new ChangePasswordForm($this->em);
        if ($request->isPost()):
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                $password = trim($data['password']);
                $repassword = trim($data['repassword']);
                if ($password != $repassword):
                    $this->flashMessenger()->addErrorMessage('The passwords do not match');
                    return $this->redirect()->toRoute('home/staffs/change-password');
                endif;
                if (strlen($password) < 3):
                    $this->flashMessenger()->addErrorMessage('Password at least 3 character');
                    return $this->redirect()->toRoute('home/staffs/change-password');
                endif;
                $data['password'] = password_hash($password, PASSWORD_DEFAULT, array('cost' => 12));

                $this->em->createQueryBuilder()
                        ->update('AppEntity\AppAdminUsers', 'a')
                        ->where("a.id = {$data['id']}")
                        ->set('a.password', ':pass')
                        ->setParameter('pass', $data['password'])
                        ->getQuery()->execute();
                $this->flashMessenger()->addSuccessMessage('Cập nhật mật khẩu mới thành công');
                return $this->redirect()->toRoute('home/login');
            endif;
        else:

            $query = $request->getQuery();
            $code = (isset($query['code']) && trim($query['code'])) ? trim($query['code']) : '';
            $email = (isset($query['email']) && trim($query['email'])) ? trim($query['email']) : '';
            $user = $this->em->getRepository('AppEntity\AppAdminUsers')
                            ->createQueryBuilder('a')
                            ->where("a.email = :email")
                            ->andWhere('a.recoverCode = :recoverCode')
                            ->setParameters([
                                'email' => $email,
                                'recoverCode' => $code
                            ])
                            ->setMaxResults(1)
                            ->getQuery()->getOneOrNullResult();
            if (!$code || !$email || !$user):
                $this->flashMessenger()->addSuccessMessage('Code không tồn tại hoặc đã hết hạn');
                return $this->redirect()->toRoute('home/login');
            endif;
            $elems = $form->getElements();
            foreach ($elems as $key => $elem) :
                if ($key == 'id'):
                    $elem->setValue($user->getId());
                endif;
            endforeach;

            $variables = array(
                'form' => $form,
                'settings' => $this->config['settings']
            );
            return $this->display($variables);
        endif;
    }

}
