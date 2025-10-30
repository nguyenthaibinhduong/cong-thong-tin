<?php

/**
 * @see       https://github.com/laminas/laminas-mvc-skeleton for the canonical source repository
 * @copyright https://github.com/laminas/laminas-mvc-skeleton/blob/master/COPYRIGHT.md
 * @license   https://github.com/laminas/laminas-mvc-skeleton/blob/master/LICENSE.md New BSD License
 */
declare(strict_types=1);

namespace Frontend\Dashboard\Controller;

use AppKernel\Controller\AbstractApplicationController;

class IndexController extends AbstractApplicationController {

    use \AppKernel\Traits\ViewAwareTrait,
        \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $settings;
    protected $cacheEnable;
    protected $cacheTime;

    public function __construct($em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->settings = $this->getSettings('all');
        $this->cacheEnable = (bool) $this->settings['general']['cacheenable'];
        $this->cacheTime = (int) $this->settings['general']['cachetime'];
    }

    public function indexAction() {
        $params = $this->params();
        $pageAlias = $this->createAlias($params->fromRoute('pagealias', ''));
//        $settings = $this->settings['general'];
        //        $locale = (isset($_COOKIE['flang']) && in_array($_COOKIE['flang'], ['vi', 'ko'])) ? $_COOKIE['flang'] : 'vi';

        if ($pageAlias) :

            $page = $this->em->getRepository(\AppEntity\AppPages::class)->createQueryBuilder('a')
                    ->where("a.alias='$pageAlias'")
//                ->andWhere('a.translateOf is null')
                    ->setMaxResults(1)
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-pages-detail-' . $pageAlias)
                    //                    ->setResultCacheId($queryCacheId) //Query Cache Id
                    ->getOneOrNullResult();
        else :
            $page = $this->em->getRepository(\AppEntity\AppPages::class)->createQueryBuilder('a')
                    ->where('a.isHome=1')
//                ->andWhere('a.translateOf is null')
                    ->setMaxResults(1)
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-pages-detail-home')
                    ->getOneOrNullResult();
        endif;

        $var = [];

        if (!$page) :

            if ($pageAlias && ($post = $this->em->getRepository(\AppEntity\AppPosts::class)
                    ->createQueryBuilder('a')
                    ->where("a.alias='$pageAlias'")
//                ->andWhere('a.translateOf is null')
                    ->setMaxResults(1)
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-posts-detail-' . $pageAlias)
                    //                    ->setResultCacheId($queryCacheId) //Query Cache Id
                    ->getOneOrNullResult()
                    )) :
                if ($cate = $post->getCategory()) :
                    return $this->redirect()->toRoute('home/blogs/blog', ['alias' => $pageAlias, 'cate' => $cate->getAlias()]);
                else :
                    return $this->redirect()->toRoute('home/blogs/blog', ['alias' => $pageAlias]);
                endif;
            endif;

            $tempFile = realpath(__DIR__ . '/../../') . '/view/dashboard/index/' . ($pageAlias ?: 'index') . '.phtml';
            $tempFile2 = PATH_TEMPLATE . '/view/dashboard/index/' . ($pageAlias ?: 'index') . '.phtml';

            if (is_file($tempFile) || is_file($tempFile2)) :
                $var['template'] = 'index/' . $pageAlias;
            else:
                $var['template'] = 'index/404';
            endif;

        elseif ($template = $page->getPageTemplate()) :

            $tempFile = realpath(__DIR__ . '/../../') . '/view/dashboard/index/' . $template . '.phtml';
            $tempFile2 = PATH_TEMPLATE . '/view/dashboard/index/' . $template . '.phtml';
            if (is_file($tempFile) || is_file($tempFile2)) :
                $var['template'] = 'index/' . $template;
            endif;
        endif;

        $var['page'] = $page;
        $var['settings'] = $this->settings;
        return $this->display($var);
    }

    public function searchAction() {
        $currentQuery = $this->request->getQuery()->toArray();
        $search = (isset($currentQuery['search']) && trim($currentQuery['search'])) ? trim($currentQuery['search']) : '';
        $qb = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
        $now = new \DateTime();
        $cacheKey = 'app-posts-list';
        $qb->where('a.status=3') //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $qbFeeds = $this->em->getRepository(\AppEntity\AppFeeds::class)->createQueryBuilder('a', 'a.id');
        $qbVideo = $this->em->getRepository(\AppEntity\AppPostVideo::class)->createQueryBuilder('a', 'a.id');
        $qbAmagazine = $this->em->getRepository(\AppEntity\AppPostEMagazine::class)->createQueryBuilder('a', 'a.id');
        $qbPhoto = $this->em->getRepository(\AppEntity\AppPostImage::class)->createQueryBuilder('a', 'a.id');
        $qbInfo = $this->em->getRepository(\AppEntity\AppPostInfogaphic::class)->createQueryBuilder('a', 'a.id');

        $qbVideo->where('a.status=3') //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $qbAmagazine->where('a.status=3') //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $qbPhoto->where('a.status=3') //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $qbInfo->where('a.status=3') //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        if ($search):
            $cacheKey = 'app-posts-list-' . md5($search);
            $strLike = '%' . strtolower($search) . '%';
            $qb->andWhere('a.excerpt LIKE :like or a.name LIKE :like or a.content LIKE :like')->setParameter('like', $strLike);
            $qbFeeds->andWhere('a.description LIKE :like or a.content LIKE :like')->setParameter('like', $strLike);
            $qbVideo->andWhere('a.name LIKE :like or a.content LIKE :like')->setParameter('like', $strLike);
            $qbAmagazine->andWhere('a.name LIKE :like or a.excerpt LIKE :like')->setParameter('like', $strLike);
            $qbPhoto->andWhere('a.name LIKE :like or a.content LIKE :like')->setParameter('like', $strLike);
            $qbInfo->andWhere('a.name LIKE :like or a.content LIKE :like')->setParameter('like', $strLike);
        endif;
        $var = [];
        $var['posts'] = $qb->setMaxResults(12)->setFirstResult(0)
                ->orderBy('a.featured', 'desc')
                ->addOrderBy('a.ordering', 'asc')
                ->addOrderBy('a.publishedFrom', 'desc')
                ->addOrderBy('a.id', 'desc')
                ->getQuery()
                ->useQueryCache(true)
                ->useResultCache($this->cacheEnable, $this->cacheTime, $cacheKey)
                ->getResult();

        $var['feeds'] = $qbFeeds->select('a.id,a.title,a.description,a.content,a.image,a.thumb,a.link,a.pubDate')
                        ->setMaxResults(12)->setFirstResult(0)
                        ->orderBy('a.pubDate', 'desc')
                        ->getQuery()->getResult();
        $var['videos'] = $qbVideo->select('a.id,a.name,a.alias,a.youtubeUrl,a.youtubeId,a.youtubeThumbnail image,c.id category,a.excerpt')->setMaxResults(12)->setFirstResult(0)
                        ->orderBy('a.featured', 'desc')
                        ->addOrderBy('a.ordering', 'asc')
                        ->addOrderBy('a.publishedFrom', 'desc')
                        ->addOrderBy('a.id', 'desc')
                        ->getQuery()->getResult();
        $var['amazagines'] = $qbAmagazine->select('a.id,a.name,a.alias,a.image image,c.id category,a.excerpt')->setMaxResults(12)->setFirstResult(0)
                        ->orderBy('a.featured', 'desc')
                        ->addOrderBy('a.ordering', 'asc')
                        ->addOrderBy('a.publishedFrom', 'desc')
                        ->addOrderBy('a.id', 'desc')
                        ->getQuery()->getResult();
        $var['photos'] = $qbPhoto->select('a.id,a.name,a.alias,a.featuredImage image,a.images,c.id category,a.excerpt')->setMaxResults(12)->setFirstResult(0)
                        ->orderBy('a.featured', 'desc')
                        ->addOrderBy('a.ordering', 'asc')
                        ->addOrderBy('a.publishedFrom', 'desc')
                        ->addOrderBy('a.id', 'desc')
                        ->getQuery()->getResult();
        $var['infographics'] = $qbInfo->select('a.id,a.name,a.alias,a.image image,c.id category,a.excerpt')->setMaxResults(12)->setFirstResult(0)
                        ->orderBy('a.featured', 'desc')
                        ->addOrderBy('a.ordering', 'asc')
                        ->addOrderBy('a.publishedFrom', 'desc')
                        ->addOrderBy('a.id', 'desc')
                        ->getQuery()->getResult();
        $var['settings'] = $this->settings;
        $var['search'] = $search;
        return $this->display($var);
    }

    public function testAction() {


        $everAi = new \AppKernel\Plugin\TextToSpeech\EverAi($this->settings);
        $everAi->textToSpeech('Xin chào');
        echo 'done';
        exit;
    }

    public function everCallbackAction() {
        $data = $this->request->isPost() ? $this->request->getPost()->toArray() : ($this->request->isGet() ? $this->request->getQuery()->toArray() : []);
        if (!$data && ($contentData = $this->request->getContent())):
            $data = json_decode($contentData, true);
        endif;
        $logger = $this->container->build('Logger', [
            'name' => __FUNCTION__
        ]);
        $logger->info(json_encode($data));
        echo 'done';
        exit;
    }

    public function switchLanguageAction() {
        $query = $this->getRequest()->getQuery()->toArray();
        $redirectUrl = '';
        $redirectRoute = '';
        $redirectRouteParams = [];
        $redirectUrlRouteQuery = [];
        if (isset($query['backdata']) && $query['backdata']) :
            $backdata = json_decode(base64_decode($query['backdata']), true);
            $redirectUrl = (isset($backdata['backurl']) && $backdata['backurl']) ? $backdata['backurl'] : '';
            $redirectRoute = (isset($backdata['backroute']) && $backdata['backroute']) ? $backdata['backroute'] : '';
            $redirectRouteParams = (isset($backdata['params']) && $backdata['params']) ? $backdata['params'] : [];
            $redirectUrlRouteQuery = (isset($backdata['query']) && $backdata['query']) ? $backdata['query'] : [];
        endif;
        $lang = $this->params()->fromRoute('lang', 'vi');

        setcookie('flang', $lang, time() + 365 * 24 * 3600, '/');
        if ($lang == 'vi') :
            $locale = 'vi_VN';
        elseif ($lang == 'en') :
            $locale = 'en_US';
        endif;
        $this->translator->setLocale($locale);
        if ($redirectRoute) :
            return $this->redirect()->toRoute($redirectRoute, $redirectRouteParams, $redirectUrlRouteQuery);
        elseif ($redirectUrl) :
            return $this->redirect()->toUrl($redirectUrl);
        else :
            return ($_SERVER['HTTP_REFERER']) ? $this->redirect()->toUrl($_SERVER['HTTP_REFERER']) : $this->redirect()->toRoute('home');
        endif;
    }

    public function contactAction() {
//        $_formid = (int) $this->request->getQuery('formid', '1');

        $form = new \Frontend\Dashboard\Form\Contact($this->config);
        $formSession = new \Laminas\Session\Container('contact');

        if ($this->request->isPost()) :
            $captcha = new \Laminas\Captcha\Image();
            $csrf = new \Laminas\Validator\Csrf();
            $data = $this->request->getPost()->toArray();
            $session = new \Laminas\Session\Container('Laminas_Validator_Csrf_salt_contact_csrf');
            $csrf->setSession($session);
            $formSession->offsetSet('contact-form', $data);
            $form->setData($data);
            if ($form->isValid()) :
                if (!$captcha->isValid(['id' => $data['captcha']['id'], 'input' => $data['captcha']['input']])) :
                    $this->flashMessenger()->addErrorMessage('The recover code is wrong');
                    return $this->redirect()->toRoute('home/contact');
                endif;
                if (!$csrf->isValid($data['contact_csrf'])) :
                    $this->flashMessenger()->addErrorMessage('Bạn nhập quá lâu. Vui lòng gửi lại yêu cầu');
                    return $this->redirect()->toRoute('home/contact');
                endif;

                if (!isset($data['name']) || !trim($data['name'])) :
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập tên của bạn');
                    return $this->redirect()->toRoute('home/contact');
                endif;
                //                if (!isset($data['message']) || !trim($data['message'])):
                //                    $this->flashMessenger()->addErrorMessage('Please enter the messenge');
                //                    return $this->redirect()->toRoute('home/contact');
                //                endif;
                $data['phone'] = (isset($data['phone'])) ? $this->validatePhoneNumber($data['phone']) : '';
                $data['email'] = isset($data['email']) ? $this->validateEmail($data['email']) : '';
                if (!$this->checkContactSpam($data)):
                    $formSession->offsetUnset('contact-form');
                    return $this->redirect()->toRoute('home/contact');
                endif;
                $data['created'] = new \DateTime();
                $data['status'] = 0;

                $contact = new \AppEntity\AppContact();
                foreach ($data as $key => $value) :
                    $field = 'set' . ucfirst($key);
                    if (method_exists($contact, $field)) :
                        $contact->$field($value);
                    endif;
                endforeach;
                $this->em->persist($contact);

                if ($this->flush()) :
                    $formSession->offsetUnset('contact-form');
                    $adminUsers = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a', 'a.id')
                                    ->where('a.state = 1')
                                    ->getQuery()->getResult();
                    if ($adminUsers) :
                        $heading = 'Có khách vừa liên hệ với bạn.';
                        $content = 'Khách hàng: ' . $data['name'] . ', Số điện thoại:' . $data['phone'] . ', Email:' . $data['email'] . ' vừa liên hệ với bạn.';
                        $this->sendNotification($adminUsers, $heading, $content, '/admin/contact');
                    endif;

                endif;

                $this->flashMessenger()->addSuccessMessage('Cám ơn bạn đã liên hệ. Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.');
                return $this->redirect()->toRoute('home/contact');

            endif;
        endif;
        $variables = [
            'settings' => $this->getSettings('all'),
            'form' => $form
        ];
        return $this->display($variables);
    }

    public function contactformAction() {
        $_formid = (int) $this->request->getQuery('formid', '1');
        switch ($_formid):
            case 2:
                $form = new \Frontend\Dashboard\Form\AdsServices($this->config);
                break;
            case 1:
            default:
                $form = new \Frontend\Dashboard\Form\ContactLanding($this->config);
                break;
        endswitch;
        $formSession = new \Laminas\Session\Container('contact');

        if ($this->request->isPost()) :
            //            $captcha = new \Laminas\Captcha\Image();
            $csrf = new \Laminas\Validator\Csrf();
            $data = $this->request->getPost()->toArray();
            $session = new \Laminas\Session\Container('Laminas_Validator_Csrf_salt_contact_csrf');
            $csrf->setSession($session);
            $formSession->offsetSet('contact-form', $data);
            $form->setData($data);
            if ($form->isValid()) :
                //                if (!$captcha->isValid(['id' => $data['captcha']['id'], 'input' => $data['captcha']['input']])):
                //                    $this->flashMessenger()->addErrorMessage('The recover code is wrong');
                //                    return $this->redirect()->toRoute('home/contact');
                //                endif;
                if (!$csrf->isValid($data['contact_csrf'])) :
                    $this->flashMessenger()->addErrorMessage('Bạn nhập quá lâu. Vui lòng gửi lại yêu cầu');
                    return $this->redirect()->toRoute('home/contactform');
                endif;

                if (!isset($data['name']) || !trim($data['name'])) :
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập tên của bạn');
                    return $this->redirect()->toRoute('home/contactform');
                endif;
                //                if (!isset($data['message']) || !trim($data['message'])):
                //                    $this->flashMessenger()->addErrorMessage('Please enter the messenge');
                //                    return $this->redirect()->toRoute('home/contact');
                //                endif;
                if (!isset($data['phone']) || !trim($data['phone'])) :
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập số điện thoại của bạn');
                    return $this->redirect()->toRoute('home/contactform');
                endif;
                //                if (!isset($data['email']) || !trim($data['email'])):
                //                    $this->flashMessenger()->addErrorMessage('Please enter the your email');
                //                    return $this->redirect()->toRoute('home/contact');
                //                endif;
                //                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) :
                //                    $this->flashMessenger()->addErrorMessage($this->translator->translate('Invalid email address'));
                //                    return $this->redirect()->toUrl($this->request->getServer('HTTP_REFERER'));
                //                endif;
                $data['created'] = new \DateTime();
                $data['status'] = 0;

                $contact = new \AppEntity\AppContact();
                foreach ($data as $key => $value) :
                    $field = 'set' . ucfirst($key);
                    if (method_exists($contact, $field)) :
                        $contact->$field($value);
                    endif;
                endforeach;
                $this->em->persist($contact);

                if ($this->flush()) :
                    $formSession->offsetUnset('contact-form');
                    $adminUsers = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a', 'a.id')
                                    ->where('a.state = 1')
                                    ->getQuery()->getResult();
                    if ($adminUsers) :
                        $heading = 'Có khách vừa liên hệ với bạn.';
                        $content = 'Khách hàng: ' . $data['name'] . ', Số điện thoại:' . $data['phone'] . ', Email:' . $data['email'] . ' vừa liên hệ với bạn.';
                        $this->sendNotification($adminUsers, $heading, $content, '/admin/contact');
                    endif;

                endif;
                if (isset($this->config['settings']['general']['leadapi']) && $this->config['settings']['general']['leadapi']) :
                    $_fields = [
                        'jsonrpc' => '2.0',
                        'params' => [
                            'contact_name' => $data['name'],
                            'request_type' => (isset($data['source']) && isset($this->config['settings']['source-contact'][$data['source']])) ? $this->config['settings']['source-contact'][$data['source']] : 'Yêu cầu tư vấn',
                            'phone' => $data['phone'],
                            'email_from' => (!isset($data['email']) || !trim($data['email'])) ? '' : trim($data['email']),
                            'website' => (isset($data['website']) && $data['website']) ? $data['website'] : "",
                            'description' => (!isset($data['message']) || !trim($data['message'])) ? '' : trim($data['message']),
                        ]
                    ];
                    if (isset($data['projected_budget'])) :
                        $_fields['params']['projected_budget'] = $data['projected_budget'];
                    endif;
                    $fields = json_encode($_fields);
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $this->config['settings']['general']['leadapi'],
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $fields,
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json'
                        ),
                    ));

                    $response = curl_exec($curl);
                    curl_close($curl);
                endif;
                $this->flashMessenger()->addSuccessMessage('Cám ơn bạn đã liên hệ. Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.');
                return $this->redirect()->toRoute('home/contactform');

            endif;
        endif;
        $variables = [
            'settings' => $this->getSettings('all'),
            'layout' => "layout/layout-no-header",
            'form' => $form
        ];
        return $this->display($variables);
    }

    public function sitemapAction() {
        $now = new \DateTime();
        $settings = $this->getSettings('all');
        $types = [
            'pages',
            'posts',
            'categories',
            'tags',
            'emagazines',
            'infographics',
            'photos',
            'videos',
        ];
        $variables = [
            'settings' => $settings,
            'lastmod' => $now->format('Y-m-d')
        ];
        $type = (trim($this->params()->fromRoute('type', '')));
        if (substr($type, -4, 4) == '.xml') :
            $type = substr($type, 0, -4);
        endif;

        $template = 'dashboard/sitemap/sitemap';
        if (!in_array($type, $types)) :
            $type = '';
        endif;
        if ($type) :
            $template .= '-' . $type;
        endif;
        $limit = 300;
        $page = (($_page = (int) $this->request->getQuery('page', 0)) >= 0) ? $_page : 0;
        $variables['page'] = $page;
        if ($type == 'pages') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppPages::class)->createQueryBuilder('a', 'a.id')
                                ->where('a.status=1')->select('count(a.id) counter')
                                ->setMaxResults(1)->getQuery()->getOneOrNullResult();
                $variables['maxpage'] = ceil($total['counter'] / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppPages::class)->createQueryBuilder('a', 'a.id')
                        ->select("a.alias,a.isHome,SUBSTRING(a.created, 1,10) created")
                        ->where('a.status=1')
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.created', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = $items;
            endif;
        elseif ($type == 'posts') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id')
                                ->where('a.status=1')->select('count(a.id) counter')
                                ->setMaxResults(1)->getQuery()->getOneOrNullResult();
                $variables['maxpage'] = ceil($total['counter'] / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->leftJoin('a.category', 'c')
                        ->select("a.alias,c.alias as catalias,SUBSTRING(a.publishedFrom, 1,10) publishedFrom,a.image")
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.created', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = $items;
            endif;
        elseif ($type == 'emagazines') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppPostEMagazine::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('count(a.id)')
                        ->setMaxResults(1)->getQuery()
                        ->getSingleScalarResult();
                $variables['total'] = $total;
                $variables['maxpage'] = ceil($total / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppPostEMagazine::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('a.id,a.name,a.alias,a.image image,c.id category,a.excerpt')
                         ->leftJoin('a.category', 'c')
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.publishedFrom', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = $items;
            endif;
        elseif ($type == 'infographics') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppPostInfogaphic::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('count(a.id)')
                        ->setMaxResults(1)->getQuery()
                        ->getSingleScalarResult();
                $variables['maxpage'] = ceil($total / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppPostInfogaphic::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('a.id,a.name,a.alias,a.image image,c.id category,a.excerpt')
                         ->leftJoin('a.category', 'c')
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.publishedFrom', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = []; //$items;
            endif;
        elseif ($type == 'photos') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppPostImage::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('count(a.id)')
                        ->setMaxResults(1)->getQuery()
                        ->getSingleScalarResult();
                $variables['maxpage'] = ceil($total / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppPostImage::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('a.id,a.name,a.alias,a.featuredImage image,a.images,c.id category,a.excerpt')
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.publishedFrom', 'desc')
                         ->leftJoin('a.category', 'c')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = []; //$items;
            endif;
        elseif ($type == 'videos') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppPostVideo::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('count(a.id)')
                        ->setMaxResults(1)->getQuery()
                        ->getSingleScalarResult();
                $variables['maxpage'] = ceil($total / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppPostVideo::class)->createQueryBuilder('a', 'a.id')
                        ->where('a.status=3') //public
                        ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                        ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                        ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                        ->select('a.id,a.name,a.alias,a.youtubeUrl,a.youtubeId,a.youtubeThumbnail image,c.id category,a.excerpt')
                        ->leftJoin('a.category', 'c')
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.publishedFrom', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = []; //$items;
            endif;
        elseif ($type == 'categories') :
            if (!$page) :
                $total = $this->em->getRepository(\AppEntity\AppCategories::class)->createQueryBuilder('a', 'a.id')
                                ->where("a.status=1 and a.contenttype='post'")->select('count(a.id) counter')
                                ->setMaxResults(1)->getQuery()->getOneOrNullResult();
                $variables['maxpage'] = ceil($total['counter'] / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository(\AppEntity\AppCategories::class)->createQueryBuilder('a', 'a.id')
                        ->where("a.status=1 and a.contenttype='post'")
                        ->select("a.alias")
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.ordering', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = $items;
            endif;
        elseif ($type == 'tags') :
            if (!$page) :
                $total = $this->em->getRepository('AppEntity\AppTags')->createQueryBuilder('a', 'a.id')
                                ->select('count(a.id) counter')
                                ->setMaxResults(1)->getQuery()->getOneOrNullResult();
                $variables['maxpage'] = ceil($total['counter'] / $limit);
            else :
                $offset = ($page - 1) * $limit;
                $items = $this->em->getRepository('AppEntity\AppTags')->createQueryBuilder('a', 'a.id')
                        ->select("a.alias")
                        ->setMaxResults($limit)
                        ->setFirstResult($offset)
                        ->orderBy('a.id', 'desc')
                        ->getQuery()
                        ->getResult();
                $variables['items'] = $items;
            endif;
        endif;
        $response = $this->getResponse();
        $response->getHeaders()->addHeaderLine('Content-Type', 'application/xml; charset=UTF-8');
        $viewModel = new \Laminas\View\Model\ViewModel($variables);

        $viewModel->setTemplate($template);
        $viewModel->setTerminal(true);
        $viewrenderer = $this->container->get('ViewRenderer');
        $xmlContent = $viewrenderer->render($viewModel);
        $response->setContent($xmlContent);
        return $response;
    }

//    public function marketingAction() {
//        $timesession = 0;
//        $form = new \Frontend\Dashboard\Form\Contact($this->config);
//        $session = new \Laminas\Session\Container('marketing');
//        $sessionData = $session->getArrayCopy();
//        $time = (time() + (60 * 60 * 24 * 3)) * 1000;
//        $timecurent = time() * 1000;
//        $timesession = $sessionData['marketing'];
//        if (!isset($sessionData['marketing'])) {
//
//            $session->offsetSet('marketing', $time);
//        } else {
//            if ($sessionData['marketing'] <= $timecurent) {
//                $session->offsetSet('marketing', $time);
//            } else {
//                $timesession = $sessionData['marketing'];
//            }
//        }
//
//
//        // $csrf->setSession($session);
//        // $formSession->offsetSet('time-session', $data);
//        $formSession = new \Laminas\Session\Container('contact');
//        if ($this->request->isPost()) :
//            $captcha = new \Laminas\Captcha\Image();
//            $csrf = new \Laminas\Validator\Csrf();
//            $data = $this->request->getPost()->toArray();
//            $session = new \Laminas\Session\Container('Laminas_Validator_Csrf_salt_contact_csrf');
//            $csrf->setSession($session);
//            $formSession->offsetSet('contact-form', $data);
//            $form->setData($data);
//            if ($form->isValid()) :
//                if (!isset($data['name']) || !trim($data['name'])) :
//                    $this->flashMessenger()->addErrorMessage('Please enter your name');
//                    return $this->redirect()->toRoute('home/phong-marketing-thue-ngoai');
//                endif;
//                if (!isset($data['message']) || !trim($data['message'])) :
//                    $this->flashMessenger()->addErrorMessage('Please enter the messenge');
//                    return $this->redirect()->toRoute('home/phong-marketing-thue-ngoai');
//                endif;
//                if (!isset($data['phone']) || !trim($data['phone'])) :
//                    $this->flashMessenger()->addErrorMessage('Please enter the your phone number');
//                    return $this->redirect()->toRoute('home/phong-marketing-thue-ngoai');
//                endif;
//                $data['created'] = new \DateTime();
//                $data['status'] = 0;
//
//                $contact = new \AppEntity\AppContact();
//                foreach ($data as $key => $value) :
//                    $field = 'set' . ucfirst($key);
//                    if (method_exists($contact, $field)) :
//                        $contact->$field($value);
//                    endif;
//                endforeach;
//                $this->em->persist($contact);
//                if ($this->flush()) :
//                    $formSession->offsetUnset('contact-form');
//                    $adminUsers = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a', 'a.id')
//                                    ->where('a.state = 1')
//                                    ->getQuery()->getResult();
//                    if ($adminUsers) :
//                        $heading = 'Có khách vừa liên hệ với bạn.';
//                        $content = 'Khách hàng: ' . $data['name'] . ', Số điện thoại:' . $data['phone'] . ', Email:' . $data['email'] . ' vừa liên hệ với bạn.';
//                        $this->sendNotification($adminUsers, $heading, $content, '/admin/phong-marketing-thue-ngoai');
//                    endif;
//                    if (isset($this->config['settings']['general']['leadapi']) && $this->config['settings']['general']['leadapi']) :
//                        $_fields = [
//                            'jsonrpc' => '2.0',
//                            'params' => [
//                                'contact_name' => $data['name'],
//                                'request_type' => (isset($data['source']) && isset($this->config['settings']['source-contact'][$data['source']])) ? $this->config['settings']['source-contact'][$data['source']] : 'Yêu cầu tư vấn',
//                                'phone' => $data['phone'],
//                                'email_from' => '',
//                                'website' => (isset($data['website']) && $data['website']) ? $data['website'] : "",
//                                'description' => (!isset($data['message']) || !trim($data['message'])) ? '' : trim($data['message']),
//                            ]
//                        ];
//                        if (isset($data['projected_budget'])) :
//                            $_fields['params']['projected_budget'] = $data['projected_budget'];
//                        endif;
//                        $fields = json_encode($_fields);
//                        $curl = curl_init();
//
//                        curl_setopt_array($curl, array(
//                            CURLOPT_URL => $this->config['settings']['general']['leadapi'],
//                            CURLOPT_RETURNTRANSFER => true,
//                            CURLOPT_ENCODING => '',
//                            CURLOPT_MAXREDIRS => 10,
//                            CURLOPT_TIMEOUT => 0,
//                            CURLOPT_FOLLOWLOCATION => true,
//                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                            CURLOPT_CUSTOMREQUEST => 'POST',
//                            CURLOPT_POSTFIELDS => $fields,
//                            CURLOPT_HTTPHEADER => array(
//                                'Content-Type: application/json'
//                            ),
//                        ));
//
//                        $response = curl_exec($curl);
//                        curl_close($curl);
//                    endif;
//                    $this->flashMessenger()->addSuccessMessage('Thank you for your contact, we will reply you soon');
//                    return $this->redirect()->toRoute('home/phong-marketing-thue-ngoai');
//                endif;
//                $this->flashMessenger()->addSuccessMessage('Thank you for your contact, we will reply you soon');
//                return $this->redirect()->toRoute('home/phong-marketing-thue-ngoai');
//
//            endif;
//        endif;
//        $variables = [
//            'settings' => $this->getSettings('all'),
//            'form' => $form,
//            'timesession' => $timesession,
//            'layout' => "layout/layout-marketing"
//        ];
//        return $this->display($variables);
//    }

    public function statisticAction() {
        if ($this->request->isPost()) :
            $data = $this->request->getPost()->toArray();
            $sessionId = $data['ssId'] ?? '';
            $browserInfo = $this->getBrowser();
            $ip = $_SERVER['REMOTE_ADDR'];
            $now = new \DateTime();
            $pathname = $data['pathname'] ?? $_SERVER['REQUEST_URI'] ?? '/';
            $ipInfo = $this->em->getRepository('AppEntity\AppVisitorIp')->findOneBy(['ip' => $ip], ['id' => 'DESC']);
            $lastVisit = $this->em->getRepository('AppEntity\AppVisitorStatistic')->findOneBy(['ip' => $ip, 'sessionId' => $sessionId, 'pathname' => $pathname], ['id' => 'DESC']);

            if ($lastVisit):
                $lastView = $lastVisit->getViewDate();
                $diff = $lastView->diff($now);
                $totalMinutes = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
                if (!$ipInfo):
                    $ip_info_json = @file_get_contents("http://ipinfo.io/{$ip}/json");
                    $ip_info_arr = [];
                    if ($ip_info_json):
                        try {
                            $ip_info_arr = json_decode($ip_info_json, true);
                        } catch (\Exception $exc) {
                            $ip_info_arr = [];
                        }

                    endif;
                    $fullAddress = '';
                    $city = $ip_info_arr['city'] ?? '';
                    $country = $ip_info_arr['country'] ?? '';
                    if ($city):
                        $fullAddress .= $city;
                    endif;
                    if ($ip_info_arr['region'] ?? false):
                        $fullAddress .= ', ' . $ip_info_arr['region'];
                    endif;
                    if ($country):
                        $fullAddress .= ', ' . $country;
                    endif;
                    if ($ip_info_arr['timezone'] ?? false):
                        $fullAddress .= '\nTimeZone: ' . $ip_info_arr['timezone'];
                    endif;
                    if ($ip_info_arr['org'] ?? false):
                        $fullAddress .= '\nNetwork: ' . $ip_info_arr['org'];
                    endif;
                    $ipInfo = new \AppEntity\AppVisitorIp();
                    $ipInfo->setIp($ip);
                    $ipInfo->setCity($ip_info_arr['city'] ?? 'Unknown');
                    $ipInfo->setCountry($ip_info_arr['country'] ?? 'Unknown');
                    $ipInfo->setFullAddress($fullAddress);
                    $ipInfo->setLastViewDate($now);
                    $ipInfo->setTotal(1);
                    $this->em->persist($ipInfo);
                else:
                    $city = $ipInfo->getCity();
                    $country = $ipInfo->getCountry();
                endif;
                if ($totalMinutes >= 15):
                    $ipInfo->setLastViewDate($now);
                    $ipInfo->setTotal($ipInfo->getTotal() + 1);
                    $this->em->persist($ipInfo);
                    $lastVisit = new \AppEntity\AppVisitorStatistic();
                    $lastVisit->setBrowser($browserInfo['name'] . '_' . $browserInfo['version']);
                    $lastVisit->setCity($city);
                    $lastVisit->setCountry($country);
                    $lastVisit->setIp($ip);
                    $lastVisit->setReferred($_SERVER['HTTP_REFERER'] ?? '');
                    $lastVisit->setSessionId($sessionId);
                    $lastVisit->setUri($data['uri'] ?? $_SERVER['REQUEST_URI'] ?? '');
                    $lastVisit->setPathname($pathname);
                    $lastVisit->setUriTitle($data['uriTitle'] ?? '');
                    $lastVisit->setUserAgent($_SERVER['HTTP_USER_AGENT'] ?? '');
                    $lastVisit->setUtmCampaign($data['utm_campaign'] ?? '');
                    $lastVisit->setUtmContent($data['utm_content'] ?? '');
                    $lastVisit->setUtmMedium($data['utm_medium'] ?? '');
                    $lastVisit->setUtmSource($data['utm_source'] ?? '');
                    $lastVisit->setViewDate($now);
                    //                    $cacheFactory = $this->em->getConfiguration()->getSecondLevelCacheConfiguration()->getCacheFactory();
                    //                    if ($cacheFactory):
                    //                        $cacheFactory->getRegion(['region' => 'app_visitor_ip', 'usage' => 1])->evictAll();
                    //                    endif;
                    //                    $this->deleteByKey('app_visitor_ip');
                    //                    $this->deleteByKey('app_visitor_statistic');
                    $this->em->persist($lastVisit);
                    $this->flush();
                endif;
                echo 'updated';
                exit;
            else:

                if (!$ipInfo):
                    $ip_info_json = @file_get_contents("http://ipinfo.io/{$ip}/json");
                    $ip_info_arr = [];
                    if ($ip_info_json):
                        try {
                            $ip_info_arr = json_decode($ip_info_json, true);
                        } catch (\Exception $exc) {
                            $ip_info_arr = [];
                        }

                    endif;
                    $fullAddress = '';
                    $city = $ip_info_arr['city'] ?? '';
                    $country = $ip_info_arr['country'] ?? '';
                    if ($city):
                        $fullAddress .= $city;
                    endif;
                    if ($ip_info_arr['region'] ?? false):
                        $fullAddress .= ', ' . $ip_info_arr['region'];
                    endif;
                    if ($country):
                        $fullAddress .= ', ' . $country;
                    endif;
                    if ($ip_info_arr['timezone'] ?? false):
                        $fullAddress .= '\nTimeZone: ' . $ip_info_arr['timezone'];
                    endif;
                    if ($ip_info_arr['org'] ?? false):
                        $fullAddress .= '\nNetwork: ' . $ip_info_arr['org'];
                    endif;
                    $ipInfo = new \AppEntity\AppVisitorIp();
                    $ipInfo->setIp($ip);
                    $ipInfo->setCity($ip_info_arr['city'] ?? 'Unknown');
                    $ipInfo->setCountry($ip_info_arr['country'] ?? 'Unknown');
                    $ipInfo->setFullAddress($fullAddress);
                    $ipInfo->setLastViewDate($now);
                    $ipInfo->setTotal(1);
                    $this->em->persist($ipInfo);
                else:
                    $city = $ipInfo->getCity();
                    $country = $ipInfo->getCountry();
                endif;
                $lastVisit = new \AppEntity\AppVisitorStatistic();
                $lastVisit->setBrowser($browserInfo['name'] . '_' . $browserInfo['version']);
                $lastVisit->setCity($city);
                $lastVisit->setCountry($country);
                $lastVisit->setIp($ip);
                $lastVisit->setReferred($_SERVER['HTTP_REFERER'] ?? '');
                $lastVisit->setSessionId($sessionId);
                $lastVisit->setUri($data['uri'] ?? $_SERVER['REQUEST_URI'] ?? '');
                $lastVisit->setPathname($pathname);
                $lastVisit->setUriTitle($data['uriTitle'] ?? '');
                $lastVisit->setUserAgent($_SERVER['HTTP_USER_AGENT'] ?? '');
                $lastVisit->setUtmCampaign($data['utm_campaign'] ?? '');
                $lastVisit->setUtmContent($data['utm_content'] ?? '');
                $lastVisit->setUtmMedium($data['utm_medium'] ?? '');
                $lastVisit->setUtmSource($data['utm_source'] ?? '');
                $lastVisit->setViewDate($now);
                $this->em->persist($lastVisit);
                $this->flush(['app_visitor_ip', 'app_visitor_statistic']);
                echo 'success';
                exit;
            endif;
        else:
            return $this->redirect()->toRoute('home');
        endif;
    }

//    public function getimagescureAction() {
//        $viewrenderer = $this->container->get('ViewRenderer');
//        $form = new \Frontend\Dashboard\Form\Contact1($this->config);
//        echo $html = $viewrenderer->render('form', ['form' => $form]);
//        exit;
//    }

    public function commentAction() {
        $formSession = new \Laminas\Session\Container('comment');

        if ($this->request->isPost()) :
            $_user = $this->identity();
            if (!$_user):
                return $this->redirect()->toRoute('home/login');
            endif;
            $user = $this->em->getRepository(\AppEntity\AppCustomers::class)->find($_user->id);
            $form = new \Frontend\Dashboard\Form\Comment();
            $captcha = new \Laminas\Captcha\Image();
            $csrf = new \Laminas\Validator\Csrf();
            $data = $this->request->getPost()->toArray();
            $session = new \Laminas\Session\Container('Laminas_Validator_Csrf_salt_comment_csrf');
            $csrf->setSession($session);
            $formSession->offsetSet('comment-form', $data);
            $backUrl = ($_SERVER['HTTP_REFERER'] ?? '');
            $name = ($data['name'] ?? '');
            if ($name): // trigger dùng để bẫy robot, comment dạo
                return $this->redirect()->toRoute('home');
            endif;
            $form->setData($data);
            if ($form->isValid()) :
                if (!$captcha->isValid(['id' => $data['captcha']['id'], 'input' => $data['captcha']['input']])):
                    $this->flashMessenger()->addErrorMessage('The captcha code is wrong');
                    return ($backUrl) ? $this->redirect()->toUrl($backUrl) : $this->redirect()->toRoute('home');
                endif;
                if (!$csrf->isValid($data['comment_csrf'])) :
                    $this->flashMessenger()->addErrorMessage('Bạn nhập quá lâu. Vui lòng gửi lại yêu cầu');
                    return ($backUrl) ? $this->redirect()->toUrl($backUrl) : $this->redirect()->toRoute('home');
                endif;
                $lastTime = new \DateTime();
                $lastTime->sub(new \DateInterval('PT5M')); // 5p
                $total = ($user) ? (int) $this->em->getRepository('AppEntity\AppComments')->createQueryBuilder('a')
                                ->select('count(a.id)')
                                ->where('a.createdBy=' . $user->getId())
                                ->andWhere('a.created>:lasttime')
                                ->setParameter('lasttime', $lastTime->format('Y-m-d H:i:s'))
                                ->setMaxResults(1)
                                ->getQuery()
                                ->getSingleScalarResult() : 0;
                if ($total):
                    $this->flashMessenger()->addErrorMessage('Bạn nhận xét quá nhanh, vui lòng chờ thêm chút nữa');
                    return ($backUrl) ? $this->redirect()->toUrl($backUrl) : $this->redirect()->toRoute('home');
                endif;

                $data['created'] = new \DateTime();
                $data['status'] = 1; //
                $data['rating'] = (float) ($data['rating'] ?? 5); //
                $data['createdBy'] = $user;
                $target = (int) ($data['target'] ?? 0);
                $type = ($data['type'] ?? '');
                if ($type == 'product'):
                    $data['product'] = $this->em->getRepository(\AppEntity\AppProducts::class)
                            ->createQueryBuilder('a', 'a.id')
                            ->where('a.id =' . $target)
                            ->setMaxResults(1)
                            ->getQuery()
                            ->useQueryCache(true)
                            ->useResultCache(true, 86400, 'app-products-detail-' . $target)
                            ->getOneOrNullResult();
                    $currentRating = $this->em->getRepository(\AppEntity\AppComments::class)->createQueryBuilder('a', 'a.id')
                            ->where("a.type='product'")
                            ->andWhere("a.product={$target} and a.status=1")
                            ->select("SUM(CASE WHEN a.rating>0 THEN a.rating ELSE 0 END) AS totalStar")
                            ->addSelect("count(a.id) total")
                            ->getQuery()
                            ->useQueryCache(true)
                            ->useResultCache($this->cacheEnable, $this->cacheTime, "app-comments-rating-product-{$target}")
                            ->getSingleResult();
                    $totalStar = (float) $currentRating['totalStar'] + $data['rating'];
                    $countRate = (int) $currentRating['total'] + 1;
                    $avg = $totalStar / $countRate;
                    $data['product']->setRatingAvg($avg);
                    $data['product']->setTotalRating($countRate);
                    $this->em->persist($data['product']);
                elseif ($type == 'post'):
                    $data['post'] = $this->em->getRepository(\AppEntity\AppPosts::class)
                            ->createQueryBuilder('a', 'a.id')
                            ->where('a.id =' . $target)
                            ->setMaxResults(1)
                            ->getQuery()
                            ->useQueryCache(true)
                            ->useResultCache(true, 86400, 'app-posts-detail-' . $target)
                            ->getOneOrNullResult();
                endif;

                $comment = new \AppEntity\AppComments();
                foreach ($data as $key => $value) :
                    $field = 'set' . ucfirst($key);
                    if (method_exists($comment, $field)) :
                        $comment->$field($value);
                    endif;
                endforeach;
                $this->em->persist($comment);
                $this->flush(['app-comments', 'app-products']);
                $adminUsers = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a', 'a.id')
                                ->where('a.state = 1')
                                ->getQuery()->getResult();
                $newID = $comment->getId();
                if ($adminUsers) :
                    $heading = 'Có đánh giá, bình luận mới.';
                    $content = 'Có khách hàng vừa bình luận <a href="/admin/comments/edit/' . $newID . '">tại đây</a>';
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/comments/edit/' . $newID);
                endif;
                $this->flashMessenger()->addSuccessMessage('Cám ơn bạn cho chúng tôi nhận xét của bạn. Bình luận của bạn có thể sẽ sớm được hiển thị');
                return ($backUrl) ? $this->redirect()->toUrl($backUrl) : $this->redirect()->toRoute('home');

            endif;
        endif;
        return $this->redirect()->toRoute('home');
    }

    public function sendReplyAction() {
        if ($this->request->isPost()) :
            $_user = $this->identity();
            if (!$_user):
                return $this->redirect()->toRoute('home/login');
            endif;
            $user = $this->em->getRepository(\AppEntity\AppCustomers::class)->find($_user->id);
            $data = $this->request->getPost()->toArray();
            $name = ($data['name'] ?? '');
            if ($name): // trigger dùng để bẫy robot, comment dạo
                return $this->redirect()->toRoute('home');
            endif;
            $replyId = (int) ($data['reply'] ?? '');
            $reply = $this->em->getRepository('AppEntity\AppComments')->createQueryBuilder('a')
                    ->where('a.status=1 and a.id=' . $replyId)
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getSingleResult();
            if (!$reply):
                return $this->displayJSON(['code' => 201, 'msg' => 'Không thể trả lời bình luận không tồn tại']);
            endif;
            if ($replyOf = $reply->getReplyOf()):
                $reply = $replyOf;
                $replyId = $replyOf->getId();
            endif;
            $lastTime = new \DateTime();
            $lastTime->sub(new \DateInterval('PT1M')); // 1p
            $total = ($user) ? (int) $this->em->getRepository('AppEntity\AppComments')->createQueryBuilder('a')
                            ->select('count(a.id)')
                            ->where('a.createdBy=' . $user->getId())
                            ->andWhere('a.created>:lasttime')
                            ->setParameter('lasttime', $lastTime->format('Y-m-d H:i:s'))
                            ->setMaxResults(1)
                            ->getQuery()
                            ->getSingleScalarResult() : 0;
            if ($total):
                return $this->displayJSON(['code' => 201, 'msg' => 'Bạn trả lời quá nhanh, vui lòng chờ thêm chút nữa']);
            endif;
            $data['created'] = new \DateTime();
            $data['status'] = 1; //
            $data['rating'] = null; // ko có đánh giá ở đây
            $data['createdBy'] = $user;
            $data['target'] = null;
            $data['type'] = 'reply';
            $data['replyOf'] = $reply;
            $comment = new \AppEntity\AppComments();
            foreach ($data as $key => $value) :
                $field = 'set' . ucfirst($key);
                if (method_exists($comment, $field)) :
                    $comment->$field($value);
                endif;
            endforeach;
            $this->em->persist($comment);
            $this->flush(['app_comments']);
            $viewrenderer = $this->container->get('ViewRenderer');
            $type = $reply->getType();
            $html = '';
            if ($type == 'product'):
                $html = $viewrenderer->render('products/products/comment-item', ['item' => $comment, 'hideFrom' => true, 'itemId' => $replyId, 'settings' => $this->config['settings']]);
            elseif ($type == 'post'):
                $html = $viewrenderer->render('posts/posts/comment-item', ['item' => $comment, 'hideFrom' => true, 'itemId' => $replyId, 'settings' => $this->config['settings']]);
            endif;
            $adminUsers = $this->em->getRepository('AppEntity\AppAdminUsers')->createQueryBuilder('a', 'a.id')
                            ->where('a.state = 1')
                            ->getQuery()->getResult();
            $newID = $comment->getId();
            if ($adminUsers) :
                $heading = 'Có khách hàng mới trả lời bình luận.';
                $content = 'Có khách hàng mới trả lời bình luận <a href="/admin/comments/edit/' . $newID . '">tại đây</a>';
                $this->sendNotification($adminUsers, $heading, $content, '/admin/comments/edit/' . $newID);
            endif;
            return $this->displayJSON(['code' => 200, 'msg' => 'Trả lời thành công', 'html' => $html]);
        endif;
        return $this->redirect()->toRoute('home');
    }
}
