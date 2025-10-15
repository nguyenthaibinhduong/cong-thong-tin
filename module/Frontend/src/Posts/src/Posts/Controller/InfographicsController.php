<?php

namespace Frontend\Posts\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class InfographicsController extends AbstractApplicationController {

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

    public function detailAction() {
        $alias = (($_alias = trim($this->params()->fromRoute('alias', ''))) ) ? $_alias : '';
        $now = new \DateTime();
        if (!$alias):
            $variables['template'] = 'posts/error';
            return $this->display($variables);
        endif;
        $qb = $this->em->getRepository(\AppEntity\AppPostInfogaphic::class)->createQueryBuilder('a');
        $qb->where('a.alias = :alias')->setParameter('alias', $alias);
        $cacheKey = 'infographic-' . $alias;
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
                ->useResultCache($this->cacheEnable, $this->cacheTime,$cacheKey)
                ->getOneOrNullResult();
        if (!$post):
            $variables['template'] = 'posts/error';
            return $this->display($variables);
        endif;
        $variables = ['post' => $post];
        $layout = $this->params()->fromRoute('layout', '');
        if ($layout == 'infographic'):
            $variables['layout'] = "layout/layout-{$layout}";
        endif;
         $variables['releated'] = $this->em->getRepository(\AppEntity\AppPostInfogaphic::class)->createQueryBuilder('a')
                ->select('a.id,a.name,a.alias,a.image image,c.id category,a.excerpt')
                ->leftJoin('a.category', 'c')
                ->where("a.status=3 and a.id!=".$post->id) //public
                ->andWhere("(a.publishedFrom <= :tocreateddate or a.publishedFrom is null)")
                ->andWhere("(a.publishedTo >= :tocreateddate or a.publishedTo is null)")
                ->setParameter('tocreateddate', $now->format('Y-m-d H:i:s'))
                ->setMaxResults(5)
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
}
