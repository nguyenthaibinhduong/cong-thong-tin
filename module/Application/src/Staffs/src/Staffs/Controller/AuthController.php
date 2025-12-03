<?php

/**
 * @desc : login, register, logout, forgot password
 * @auth : Eugene L
 * @dev : vswb team
 */

namespace Application\Staffs\Controller;

use AppKernel\Controller\AbstractApplicationController,
    Application\Staffs\Form\Login,
    Doctrine\ORM\EntityManager,
    Laminas\Session\Container;
use AppEntity\AppAdminUsers;

class AuthController extends AbstractApplicationController
{

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $authService;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container)
    {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->authService = $container->get('Laminas\Authentication\AuthenticationService');
    }

    public function loginAction()
    {
        // we should logout first.
        $user = $this->identity();
        if ($user):
            return $this->redirect()->toRoute('home');
        endif;
        $logo = '';
        $setting = $this->getSettings('all');
        if ($setting && isset($setting['media']['logo']) && $setting['media']['logo'] && isset($setting['media']['mediapath']) && $setting['media']['mediapath']):
            $logo = DS . $setting['media']['mediapath'] . DS . $setting['media']['logo'];
        endif;
        $cookiename = hash('md5', 'wrongLogin');
        $wrongCount = 0;
        $cookie = $this->getRequest()->getCookie();
        if ($cookie && $cookie->offsetExists($cookiename)):
            $wrongCount = $cookie->getArrayCopy()[$cookiename];
        endif;
        $counter = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('u')->select('count(u.id) counter')->where('u.isAdmin = 1 and u.state = 1')->getQuery()->getArrayResult();

        $form = new Login($setting);
        $request = $this->getRequest();
        $errors = [];
        if ($request->isPost()) :

            if ($wrongCount >= 5):
                $this->flashMessenger()->addErrorMessage($this->translator->translate('Bạn đăng nhập sai quá nhiều. Vui lòng dùng chức năng "Quên mật khẩu" để lấy mật khẩu mới hoặc thử lại sau'));
                return $this->redirect()->toRoute('home/login');
            endif;

            $_data = $request->getPost()->toArray();
            $back_url = isset($_data['back_url']) ? $_data['back_url'] : ($_SERVER['HTTP_REFERER'] ?? '');
            $enableCaptcha = !!($setting['security']['loginCaptcha'] ?? false);
            if ($enableCaptcha):
                $captcha = new \Laminas\Captcha\Image();
                if (!$captcha->isValid(['id' => $_data['captcha']['id'], 'input' => $_data['captcha']['input']])) :
                    $this->flashMessenger()->addErrorMessage('The recover code is wrong');
                    return ($back_url) ? $this->redirect()->toUrl($back_url) : $this->redirect()->toRoute('home/login');
                endif;

                unset($_data['captcha']);
            endif;
            $data = array_map('trim', $_data);
            if (isset($data['code'])):
                if (!$data['code'] || !$data['verifycode'] || ($data['verifycode'] != $_COOKIE[md5('Enable2FA')])):
                    $this->flashMessenger()->addErrorMessage($this->translator->translate('Code is wrong'));
                    return $this->redirect()->toRoute('home/login');
                else:
                    $username = base64_decode($data['verifycode']);
                    $ck_user = $this->em->getRepository('AppEntity\AppAdminUsers')->findOneBy(['username' => $username]);

                    if ($ck_user):
                        $secret = $ck_user->getCode();
                        $code = $data['code'];
                        $g = new \Sonata\GoogleAuthenticator\GoogleAuthenticator();
                        if (!$g->checkCode($secret, $code)):
                            $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Code is wrong')));
                            return $this->redirect()->toRoute('home/login');
                        endif;
                        setcookie(md5('Enable2FA'), '', time(), "/admin");
                        setcookie('rememberme', 0, time(), "/admin");
                        if ($this->autoLogin($ck_user->getUsername(), $ck_user->getPassword(), false, $remember)):
                            return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home');
                        endif;

                    else:
                        $this->flashMessenger()->addErrorMessage($this->translator->translate('Code is wrong'));
                        return $this->redirect()->toRoute('home/login');
                    endif;

                endif;
            endif;

            if (isset($data['init'])):
                if (!$data['username'] || !$data['name'] || !$data['password'] || !$data['repassword'] || !$data['email']):
                    $this->flashMessenger()->addErrorMessage($this->translator->translate('Vui lòng điền tất cả các trường bắt buộc'));
                    return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                endif;
                if ($data['password'] != $data['repassword']):
                    $this->flashMessenger()->addErrorMessage($this->translator->translate('Mật khẩu không khớp'));
                    return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                endif;
                unset($data['init']);
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT, array('cost' => 12));
                $created = $this->createSuperAdmin($data);
                if ($created):
                    $this->autoLogin($data['username'], $data['password'], false, true);
                    return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home');
                else:
                    $this->flashMessenger()->addErrorMessage($this->translator->translate('Không tạo được tài khoản quản trị'));
                    return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                endif;
            else:
                $form->setData($data);
                if (!$data['username'] || !$data['password']):
                    $this->flashMessenger()->addErrorMessage($this->translator->translate('Tên đăng nhập và mật khẩu không được để trống'));
                    return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                else:
                    $ck_user = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('u')
                        ->where('u.email = :email or u.username = :email')
                        ->setParameter('email', trim($data['username']))->getQuery()->getOneOrNullResult();
                    if (!$ck_user):
                        $this->flashMessenger()->addErrorMessage($this->translator->translate('Tài khoản không tồn tại'));
                        return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                    endif;

                    if (!$ck_user->getState()):
                        $this->flashMessenger()->addErrorMessage($this->translator->translate('Tài khoản này đang bị khoá không thể đăng nhập'));
                        return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                    endif;
                    if (!password_verify($data['password'], $ck_user->getPassword())):
                        $this->flashMessenger()->addErrorMessage($this->translator->translate("Sai mật khẩu"));

                        return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home/login');
                    endif;
                    $remember = (isset($data['remember']) && $data['remember']);
                    if ($ck_user->getEnable2FA()):
                        $time = time();
                        setcookie(md5('Enable2FA'), base64_encode($data['username']), $time + 30 * 60, "/admin");
                        setcookie('rememberme', (int) $remember, $time + 30 * 60, "/admin");
                        return $this->redirect()->toRoute('home/login');
                    endif;

                    if ($this->autoLogin($ck_user->getUsername(), $ck_user->getPassword(), false, $remember)):
                        return ($back_url) ? $this->redirect()->toRoute($back_url) : $this->redirect()->toRoute('home');
                    endif;
                endif;
            endif;

        endif;

        $back_url = $request->getQuery('back_url', '');
        $variables = array(
            'logo' => $logo,
            'form' => $form,
            'errors' => $errors,
            'back_url' => $back_url,
            'settings' => $setting,
            'adminUser' => $counter[0]['counter'],
        );
        return $this->display($variables);
    }

    public function authAction()
    {
        // we should logout first.
        $query = $this->request->getQuery()->toArray();
        if (isset($query['code'])):
            $url = isset($query['back_url']) ? $query['back_url'] : 'home';
            $params = isset($query['pr']) ? $query['pr'] : [];
            $params2 = isset($query['qr']) ? $query['qr'] : [];
            $user = $this->em->getRepository('AppEntity\AppAdminUsers')->findOneBy(['state' => 1, 'accessToken' => $query['code']]);
            if ($user):
                // nếu user chưa đăng nhập
                if (!($current_user = $this->identity())):
                    // đăng nhập tự động
                    return $this->redirect()->toRoute('home/login', [], ['query' => ['back_url' => $url, 'pr' => $params, 'qr' => $params2]]);
                //                    $this->autoLogin($user->getUsername(), $user->getPassword(), false);
                //                    return $this->redirect()->toRoute($url, $params, $params2);
                else:
                    // neu user đang đăng nhập không phải là user được mở ra từ email
                    if ($current_user->getId() != $user->getId()):
                        return $this->redirect()->toRoute('home/logout');
                    else:
                        return $this->redirect()->toRoute($url, $params, $params2);
                    endif;
                endif;

            else:
                return $this->redirect()->toRoute('home/login');
            endif;
        endif;
        return $this->redirect()->toRoute('home');
    }

    /**
     *
     * @param type $data
     * @return bool
     */
    private function createSuperAdmin($data = array())
    {
        $entity = new AppAdminUsers();
        foreach ($data as $field => $value):
            $method_name = 'set' . ucfirst($field);
            if (method_exists($entity, $method_name)):
                $entity->$method_name($value);
            endif;
        endforeach;
        $entity->setIsAdmin(1);
        $entity->setState(1);
        $entity->setUpdatePassword(1);
        $this->em->persist($entity);
        $this->flush();
        return true;
    }

    /**
     *
     * @param type $username
     * @param type $password
     * @return type
     */

    /**
     *
     * @param type $username
     * @param type $password
     * @return type
     */
    public function autoLogin($username, $password, $redirect = true, $remember = false)
    {

        $authService = $this->authService;
        $authService->clearIdentity();
        $adapter = $authService->getAdapter();
        $adapter->setIdentity($username);
        $adapter->setCredential($password);
        $authResult = $authService->authenticate($adapter);
        if ($authResult->isValid()):
            $time = time() + (86400 * 30);

            $identity = $authResult->getIdentity();
            $idAdmin = $identity->getId();
            setcookie('IsAuthorized', $idAdmin, $time, "/");
            // luu session trong 1 tuan

            $authService->getStorage()->write($identity);

            if ($remember):
                $sessionManager = new \Laminas\Session\SessionManager();
                $sessionManager->rememberMe($time);
            endif;

            return ($redirect) ? $this->redirect()->toRoute('home') : true;

        else:
            return false;
        endif;
    }

    public function logoutAction()
    {
        $this->authService->clearIdentity();
        setcookie('IsAuthorized', 0, time(), "/");
        setcookie(md5('Enable2FA'), 0, time(), "/");
        //        setcookie(md5(AUTHENTICATION_ENV), 0, time(), "/admin");
        $this->flashMessenger()->addSuccessMessage('Logout success');
        return $this->redirect()->toRoute('home/login');
    }
}
