<?php

namespace Frontend\Reflects\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class ReflectsController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $settings;
    protected $container;
    protected $cacheEnable;
    protected $cacheTime;

    public function __construct(EntityManager $em, $translator, $config, $container) {

        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->settings = $this->getSettings('all');
        $this->cacheEnable = (bool) ($this->settings['general']['cacheenable'] ?? false);
        $this->cacheTime = (int) ($this->settings['general']['cachetime'] ?? 0);
    }

    public function listAction() {
//        $locale = (isset($_COOKIE['flang'])) ? $_COOKIE['flang'] : 'vi';
        $template = 'list';
//        $cate = ($_cate = trim($this->params()->fromRoute('cate', 'c'))) ? $_cate : 'c';
        $currentQuery = $this->request->getQuery()->toArray();
        $page = (isset($currentQuery['page']) && (int) $currentQuery['page'] >= 1) ? (int) $currentQuery['page'] : 1;
        $search = (isset($currentQuery['search']) && trim($currentQuery['search'])) ? trim($currentQuery['search']) : '';
        $qb = $this->em->getRepository(\AppEntity\AppReflect::class)->createQueryBuilder('a', 'a.id');
//        $now = new \DateTime();
        $qb->where('a.status=1'); //public
//                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $cacheKey = '';

        if (strlen($search) > 2):
            $cacheKey .= '-s-' . $this->createAlias($search);
            $qb->andWhere('a.subject LIKE :like or a.name LIKE :like or a.message LIKE :like')
                    ->setParameter('like', '%' . strtolower($search) . '%');
            $_search = $this->createAlias($search);
            $visitorSearch = new \AppEntity\AppVisitorSearch();
            $visitorSearch->setKeyword($search);
            $visitorSearch->setAlias($_search);
            $visitorSearch->setType('reflect');
            $visitorSearch->setSearchDate(new \DateTime());
            $this->em->persist($visitorSearch);
            $this->flush();
        endif;

//        if ($tag) :
//            $cacheKey .= '-t-' . $tag;
//            $qb->leftJoin('a.tags', 't')
//                    ->andWhere('t.alias=:tag')
//                    ->setParameter('tag', $tag);
//        endif;
        $limit = ($template == 'spotlight') ? 50 : 24;
        $offset = ($page - 1) * $limit;
        $qbtotal = clone $qb;
        $_cacheKey = md5($cacheKey);

        $total = (int) $qbtotal->select('count(a.id)')->setMaxResults(1)->getQuery()
                        ->useQueryCache(true)
                        ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-reflect-total' . $_cacheKey)
                        ->getSingleScalarResult();
        $posts = $qb->setMaxResults($limit)->setFirstResult($offset)->orderBy('a.created', 'desc')
                ->getQuery()
                ->useQueryCache(true)
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-reflect-list' . $_cacheKey)
                ->getResult();
        // danh mục tin tuc
//        $qbcate = $this->em->getRepository(\AppEntity\AppPostVideo::class)->createQueryBuilder('a', 'a.id');
//        $qbcate->leftJoin('a.category', 'c')
//                ->groupBy('c.id');
//        $qbcate->select('c.name,c.alias,c.id,count(a.id) counter');
//        $qbcate->where("c.contenttype='post' and a.status=3 and c.status=1")
//                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
//                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
//                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'));
//        $categories = $qbcate->setMaxResults(10)
//                ->orderBy('c.lft', 'asc')
//                ->addOrderBy('c.ordering', 'asc')
//                ->getQuery()
//                ->useResultCache($this->cacheEnable, $this->cacheTime, 'top-categories')
//                ->getResult();
        $form = new \Frontend\Dashboard\Form\Reflect($this->em, null, $this->config);
        $formSession = new \Laminas\Session\Container('reflect');
        $sessionData = $formSession->getArrayCopy('reflect-form');
        $form->setData($sessionData['reflect-form']??[]);
        $variables = [
            'limit' => $limit,
            'page' => $page,
            'total' => $total,
            'search' => $search,
            'currentQuery' => $currentQuery,
            'settings' => $this->settings,
//            'category' => $category,
            'form' => $form,
//            'categories' => $categories,
            'posts' => array_values($posts),
        ];
        return $this->display($variables);
    }

    public function detailAction() {
        $alias = (($_alias = trim($this->params()->fromRoute('alias', ''))) ) ? $_alias : '';
        $now = new \DateTime();
        if (!$alias):
            $variables['template'] = 'posts/error';
            return $this->display($variables);
        endif;
        $qb = $this->em->getRepository(\AppEntity\AppPostVideo::class)->createQueryBuilder('a');
        $qb->where('a.alias = :alias')->setParameter('alias', $alias);
        $cacheKey = 'postvideo-' . $alias;
        $isPreview = ($_REQUEST['preview'] ?? '');
        if (!$isPreview):
            $qb->andWhere("a.status=3"); //public
            $qb->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                    ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                    ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'));
        else:
            $cacheKey .= '-preview';
        endif;
        $post = $qb->getQuery()
                ->useQueryCache(true)
                ->setMaxResults(1)
                ->useResultCache($this->cacheEnable, $this->cacheTime, $cacheKey)
                ->getOneOrNullResult();
        if (!$post):
            $variables['template'] = 'posts/error';
            return $this->display($variables);
        endif;
        $variables = ['post' => $post];
        $variables['releated'] = $this->em->getRepository(\AppEntity\AppPostVideo::class)->createQueryBuilder('a')
                ->select('a.id,a.name,a.alias,a.youtubeUrl,a.youtubeId,a.youtubeThumbnail image,c.id category,a.excerpt')
                ->leftJoin('a.category', 'c')
                ->where("a.status=3 and a.id!=" . $post->id) //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->setMaxResults(7)
                ->orderBy('a.featured', 'desc')
                ->addOrderBy('a.ordering', 'asc')
                ->addOrderBy('a.publishedFrom', 'desc')
                ->addOrderBy('a.id', 'desc')
                ->getQuery()
                ->useQueryCache(true)
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-post-video-7')
                ->getResult();

        return $this->display($variables);
    }

    public function formAction() {
        $form = new \Frontend\Dashboard\Form\Reflect($this->em, null, $this->config);
        $formSession = new \Laminas\Session\Container('reflect');

        if ($this->request->isPost()) :
            $refer = $_SERVER['HTTP_REFERER'] ?? '';
            $captcha = new \Laminas\Captcha\Image();
            $csrf = new \Laminas\Validator\Csrf();
            $data = $this->request->getPost()->toArray();
            $session = new \Laminas\Session\Container('Laminas_Validator_Csrf_salt_reflect_csrf');
            $csrf->setSession($session);
            $formSession->offsetSet('reflect-form', $data);
            $form->setData($data);
            if ($form->isValid()) :
                if (!$captcha->isValid(['id' => $data['captcha']['id'], 'input' => $data['captcha']['input']])) :
                    $this->flashMessenger()->addErrorMessage('The captcha code is wrong');
                    return ($refer) ? $this->redirect()->toUrl($refer) : $this->redirect()->toRoute('home/reflects');
                endif;
                if (!$csrf->isValid($data['reflect_csrf'])) :
                    $this->flashMessenger()->addErrorMessage('Bạn nhập quá lâu. Vui lòng gửi lại yêu cầu');
                    return ($refer) ? $this->redirect()->toUrl($refer) : $this->redirect()->toRoute('home/reflects');
                endif;

                if (!isset($data['name']) || !trim($data['name'])) :
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập tên của bạn');
                    return ($refer) ? $this->redirect()->toUrl($refer) : $this->redirect()->toRoute('home/reflects');
                endif;
                if (!isset($data['message']) || !trim($data['message'])):
                    $this->flashMessenger()->addErrorMessage('Please enter the reflect content');
                    return ($refer) ? $this->redirect()->toUrl($refer) : $this->redirect()->toRoute('home/reflects');
                endif;
                $data['phone'] = (isset($data['phone'])) ? $this->validatePhoneNumber($data['phone']) : '';
                if (!$data['phone']) :
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập số điện thoại của bạn');
                    return ($refer) ? $this->redirect()->toUrl($refer) : $this->redirect()->toRoute('home/reflects');
                endif;
                $data['email'] = isset($data['email']) ? $this->validateEmail($data['email']) : '';

                $data['created'] = new \DateTime();
                $data['status'] = 0;
                
                $item = new \AppEntity\AppReflect();
                foreach ($data as $key => $value) :
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)) :
                        $item->$field($value);
                    endif;
                endforeach;
               
                $this->em->persist($item);

                if ($this->flush()) :
                    $this->upload($item,'setDocuments');
//                    $formSession->offsetUnset('reflect-form');
                    $adminUsers = $this->em->getRepository(\AppEntity\AppAdminUsers::class)->createQueryBuilder('a', 'a.id')->where('a.state = 1')->getQuery()->getResult();
                    if ($adminUsers) :
                        $heading = 'Có góp ý - phản ánh mới.';
                        $content = 'Họ và tên: ' . $data['name'] . ', Số điện thoại:' . $data['phone'] . ', Email:' . $data['email'] . ' vừa gửi nội dung phản ánh. Nhấn vào đây để kiểm tra';
                        $this->sendNotification($adminUsers, $heading, $content, '/admin/reflects');
                    endif;
                endif;
                $this->flashMessenger()->addSuccessMessage('Nội dung góp ý, phản ánh đã được ghi nhận.');
                return ($refer) ? $this->redirect()->toUrl($refer) : $this->redirect()->toRoute('home/reflects');

            endif;

        endif;
        
        $variables = [
            'settings' => $this->getSettings('all'),
            'form' => $form
        ];
        return $this->display($variables);
    }
}
