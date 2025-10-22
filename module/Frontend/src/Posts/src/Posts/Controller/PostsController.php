<?php

namespace Frontend\Posts\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class PostsController extends AbstractApplicationController {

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
        $template = 'spotlight';
        $cate = ($_cate = trim($this->params()->fromRoute('cate', 'c'))) ? $_cate : 'c';
        $currentQuery = $this->request->getQuery()->toArray();
        $page = (isset($currentQuery['page']) && (int) $currentQuery['page'] >= 1) ? (int) $currentQuery['page'] : 1;
        $search = (isset($currentQuery['search']) && trim($currentQuery['search'])) ? trim($currentQuery['search']) : '';
        $tag = (isset($currentQuery['tag']) && trim($currentQuery['tag'])) ? trim($currentQuery['tag']) : '';
        $qb = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
        $now = new \DateTime();
        $qb->where('a.status=3') //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $category = null;

        $cacheKey = '';
        if ($cate && $cate != 'c'):
            $template = 'list';
            $cacheKey .= '-c-' . $cate;
            $category = $this->em->getRepository(\AppEntity\AppCategories::class)
                    ->createQueryBuilder('a')
//                    ->select('a.name,a.alias,a.id')
                    ->where("a.contenttype='post' and a.alias='$cate' and a.status=1")
                    ->setMaxResults(1)
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-categories-detail-alias-' . $cate)
                    ->getOneOrNullResult();
            $cid = ($category) ? $category->getId() : 0;

            if ($cid):
                $childIds = $this->em->getRepository(\AppEntity\AppCategories::class)
                        ->createQueryBuilder('a', 'a.id')
                        ->select('a.id')
                        ->where("a.contenttype='post' and a.parent=" . $cid . " and a.status=1")
                        ->orderBy('a.parent', 'desc')->addOrderBy('a.ordering', 'asc')
                        ->getQuery()
                        ->useQueryCache(true)
                        ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-categories-list-parent-' . $cid)
                        ->getResult();
                if ($childIds):
                    $childIds = array_keys($childIds);
                endif;
                $childIds[] = $cid;
                $qb->andWhere('a.category in (' . implode(',', $childIds) . ')');
            elseif ($_tag = $this->em->getRepository(\AppEntity\AppTags::class)
                    ->createQueryBuilder('a')
                    ->select('a.name,a.alias,a.id')
                    ->where("a.alias='$cate'")
                    ->setMaxResults(1)
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-tags-detail-alias-' . $cate)
                    ->getOneOrNullResult()):
                $tag = $cate;
            endif;
        endif;

        if (strlen($search) > 2):
            $cacheKey .= '-s-' . $this->createAlias($search);
            $qb->andWhere('a.excerpt LIKE :like or a.name LIKE :like or a.content LIKE :like')
                    ->setParameter('like', '%' . strtolower($search) . '%');
            $_search = $this->createAlias($search);
            $visitorSearch = new \AppEntity\AppVisitorSearch();
            $visitorSearch->setKeyword($search);
            $visitorSearch->setAlias($_search);
            $visitorSearch->setType('post');
            $visitorSearch->setSearchDate(new \DateTime());
            $this->em->persist($visitorSearch);
            $this->flush();
        endif;

        if ($tag) :
            $cacheKey .= '-t-' . $tag;
            $qb->leftJoin('a.tags', 't')
                    ->andWhere('t.alias=:tag')
                    ->setParameter('tag', $tag);
        endif;
        $limit = ($template == 'spotlight') ? 50 : 24;
        $offset = ($page - 1) * $limit;
        $qbtotal = clone $qb;
        $_cacheKey = md5($cacheKey);

        $total = (int) $qbtotal->select('count(a.id)')->setMaxResults(1)->getQuery()
                        ->useQueryCache(true)
                        ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-posts-total' . $_cacheKey)
                        ->getSingleScalarResult();
        $posts = $qb->setMaxResults($limit)->setFirstResult($offset)->orderBy('a.created', 'desc')->getQuery()
                ->useQueryCache(true)
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-posts-list' . $_cacheKey)
                ->getResult();
        // danh mục tin tuc
        $qbcate = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
        $qbcate->leftJoin('a.category', 'c')
                ->groupBy('c.id');
        $qbcate->select('c.name,c.alias,c.id,count(a.id) counter');
        $qbcate->where("c.contenttype='post' and a.status=3 and c.status=1")
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'));

        $categories = $qbcate->setMaxResults(10)
                ->orderBy('c.lft', 'asc')
                ->addOrderBy('c.ordering', 'asc')
                ->getQuery()
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'top-categories')
                ->getResult();
        // Xem nhieu
        if ($template == 'list'):

            $qbMostViews = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
            $qbMostViews->where('a.status = 3')
                    ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                    ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                    ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
            ;
            $mostViews = $qbMostViews->setMaxResults(5)->orderBy('a.views', 'desc')
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'most-views')
                    ->getResult();

        endif;

        $variables = [
            'limit' => $limit,
            'page' => $page,
            'total' => $total,
            'search' => $search,
            'currentQuery' => $currentQuery,
            'settings' => $this->settings,
            'category' => $category,
            'categories' => $categories,
            'posts' => array_values($posts),
            'mostViews' => ($mostViews ?? []),
            'template' => $template,
        ];
        return $this->display($variables);
    }

    public function feedsAction() {
        $cate = ($_cate = trim($this->params()->fromRoute('cate', 'c'))) ? $_cate : 'c';
        $category = null;
        if ($cate && $cate != 'c'):
            $cacheKey = '-c-' . $cate;
            $category = $this->em->getRepository(\AppEntity\AppCategories::class)
                    ->createQueryBuilder('a')
//                    ->select('a.name,a.alias,a.id')
                    ->where("a.contenttype='feed' and a.alias='$cate' and a.status=1")
                    ->setMaxResults(1)
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-categories-detail-feed-alias-' . $cacheKey)
                    ->getOneOrNullResult();
        endif;
        $items = $this->getFeedByCategory($category);
        if (!$category || !$items):
            return $this->redirect()->toRoute('home/blogs');
        endif;
        $variables = [
            'settings' => $this->settings,
            'category' => $category,
            'posts' => array_values($items),
        ];
        return $this->display($variables);
    }

    public function detailAction() {
//        $user = $this->identity();
        $alias = (($_alias = trim($this->params()->fromRoute('alias', ''))) ) ? $_alias : '';
        $now = new \DateTime();
        if (!$alias):
            $variables['template'] = 'posts/error';
            return $this->display($variables);
        endif;
        $qb = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a');
        $qb->where('a.alias = :alias')->setParameter('alias', $alias);
        $cacheKey = 'post-' . $alias;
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
        if (!$isPreview && !isset($_COOKIE['viewed'])):
            $url = $this->request->getRequestUri();
            setcookie('viewed', 1, $now->getTimestamp() + 10 * 60, "$url"); // 10 phút
            $post->setViews((int) $post->getViews() + 1);
            $this->em->persist($post);
            $this->flush();
        endif;

        $qbcate = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
        $qbcate->leftJoin('a.category', 'c')
                ->groupBy('c.id');
        $qbcate->select('c.name,c.alias,c.id,count(a.id) counter');
        $qbcate->where("c.contenttype='post' and a.status=3 and c.status=1")
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'));

        $categories = $qbcate->setMaxResults(10)
                ->orderBy('c.lft', 'asc')
                ->addOrderBy('c.ordering', 'asc')
                ->getQuery()
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'top-categories')
                ->getResult();
        $settings = $this->settings;
        // tin tuc lien quan
        $pid = $post->getId();
        $qbrelated = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
        $qbrelated->where('a.status = 3 and a.id !=' . $pid);
        $cate = $post->getCategory();
        $_cate = [];
        if ($cate):
            $_cate[] = $cate->getId();
            $qbrelated->andWhere('(a.category in (:category))')
                    ->setParameters([
                        'category' => $_cate,
            ]);
        endif;
        $relatedNews = $qbrelated->setMaxResults(4)
//                ->orderBy('a.type', 'desc')
//                ->addOrderBy('a.featured', 'desc')
                ->addOrderBy('a.publishedFrom', 'desc')
                ->orderBy('a.ordering', 'asc')
                ->addOrderBy('a.id', 'desc')
                ->getQuery()
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'post-related-' . $alias)
                ->getResult();
//
        $qbMostViews = $this->em->getRepository(\AppEntity\AppPosts::class)->createQueryBuilder('a', 'a.id');
        $qbMostViews->where('a.status = 3 and a.id !=' . $pid)
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
        ;
        $mostViews = $qbMostViews->setMaxResults(5)->orderBy('a.views', 'desc')
                ->getQuery()
                ->useQueryCache(true)
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'most-views')
                ->getResult();
//        // có thể check điều kiện là cho phép comment ở đây hay không
//        $commentForm = new \Frontend\Dashboard\Form\Comment(!!$user);
//        $commentForm->get('type')->setValue('post');
//        $commentForm->get('target')->setValue($pid);
//        if (!$user):
//            $formSession = new \Laminas\Session\Container('comment');
//            $sessionData = $formSession->getArrayCopy('comment-form');
//            $commentForm->get('createdName')->setValue($sessionData['comment-form']['createdName'] ?? '');
//            $commentForm->get('email')->setValue($sessionData['comment-form']['email'] ?? '');
//            $commentForm->get('phone')->setValue($sessionData['comment-form']['phone'] ?? '');
//        endif;
        $variables = [
            'relatedNews' => $relatedNews,
            'settings' => $settings,
            'categories' => $categories,
            'category' => $cate,
            'post' => $post,
            'mostViews' => $mostViews,
//            'commentForm' => $commentForm
        ];
        return $this->display($variables);
    }

    public function likeAction() {
        if ($this->request->isPost()):
            $id = (($_id = (int) ($this->params()->fromRoute('id', 0)))) ? $_id : 0;

            if (!$id || !($post = $this->em->getRepository(\AppEntity\AppPosts::class)->findOneBy(['id' => $id, 'status' => 1]))):
                $rest = [
                    'code' => 201,
                    'msg' => 'Bài viết không tồn tại',
                ];
                return new \Zend\View\Model\JsonModel($rest);
            endif;
            $newLike = (int) $post->getLikes() + 1;
            $post->setLikes($newLike);
            $this->em->persist($post);
            $this->flush();
            $rest = [
                'code' => 200,
                'msg' => 'Bạn đã like thành công',
                'newLike' => $newLike,
            ];
            return new \Zend\View\Model\JsonModel($rest);
        endif;
        return $this->redirect()->toRoute('home/blogs');
    }

    public function getPostCommentsAction() {
        if ($this->request->isPost()) :
            $data = $this->request->getPost()->toArray();
            $pid = (int) ($data['target'] ?? 0);
            $limit = 10;
            $page = max(1, (int) ($data['page'] ?? 1));
            $offset = ($page - 1) * $limit;

            $comments = $this->em->getRepository('AppEntity\AppComments')->createQueryBuilder('a', 'a.id')
                    ->where("a.type='post'")
                    ->andWhere("a.post=$pid and a.status=1")
                    ->setMaxResults($limit)
                    ->setFirstResult($offset)
                    ->orderBy('a.id', 'desc')
                    ->getQuery()
                    ->useQueryCache(true)
                    ->useResultCache($this->cacheEnable, $this->cacheTime, "app-comments-list-post-{$pid}-page-{$page}")
                    ->getResult();
            $viewrenderer = $this->container->get('ViewRenderer');
            if ($page == 1):
                $rating = $this->em->getRepository('AppEntity\AppComments')->createQueryBuilder('a', 'a.id')
                        ->where("a.type='post'")
                        ->andWhere("a.post=$pid and a.status=1")
                        ->select("SUM(CASE WHEN a.rating=5 THEN 1 ELSE 0 END) AS total5Star")
                        ->addSelect("SUM(CASE WHEN a.rating=4 THEN 1 ELSE 0 END) AS total4Star")
                        ->addSelect("SUM(CASE WHEN a.rating=3 THEN 1 ELSE 0 END) AS total3Star")
                        ->addSelect("SUM(CASE WHEN a.rating=2 THEN 1 ELSE 0 END) AS total2Star")
                        ->addSelect("SUM(CASE WHEN a.rating=1 THEN 1 ELSE 0 END) AS total1Star")
                        ->getQuery()
                        ->useQueryCache(true)
                        ->useResultCache($this->cacheEnable, $this->cacheTime, "app-comments-rating-post-{$pid}")
                        ->getSingleResult();

                $html = $viewrenderer->render('posts/posts/comments', ['comments' => $comments, 'rating' => $rating, 'pid' => $pid, 'settings' => $this->settings, 'page' => $page]);
                return $this->displayJSON(['html' => $html]);
            else:
                $html = '';
                foreach ($comments as $comment):
                    $html .= $viewrenderer->render('posts/posts/comment-item', ['item' => $comment, 'settings' => $this->settings]);
                endforeach;
                return $this->displayJSON(['html' => $html]);
            endif;

        endif;
        return $this->redirect()->toRoute('home');
    }
}
