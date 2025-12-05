<?php

namespace Frontend\Resolutions\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class ResolutionsController extends AbstractApplicationController {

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
//        $template = 'list';
//        $cate = ($_cate = trim($this->params()->fromRoute('cate', 'c'))) ? $_cate : 'c';
        $currentQuery = $this->request->getQuery()->toArray();
        $page = (isset($currentQuery['page']) && (int) $currentQuery['page'] >= 1) ? (int) $currentQuery['page'] : 1;
        $year = isset($currentQuery['year']) ? (int) $currentQuery['year'] : 0;
        
        $search = (isset($currentQuery['search']) && trim($currentQuery['search'])) ? trim($currentQuery['search']) : '';
        $qb = $this->em->getRepository(\AppEntity\AppResolution::class)->createQueryBuilder('a', 'a.id');
//        $now = new \DateTime();
//        $qb->where('a.status=1'); //public
//                ->leftJoin('a.category', 'c'); // parameter thay đổi nên ko cache được
        $cacheKey = '';

        if (strlen($search) > 2):
            $cacheKey .= '-s-' . $this->createAlias($search);
            $qb->andWhere('a.code LIKE :like or a.shortDesc LIKE :like')
                    ->setParameter('like', '%' . strtolower($search) . '%');
//            $_search = $this->createAlias($search);
//            $visitorSearch = new \AppEntity\AppVisitorSearch();
//            $visitorSearch->setKeyword($search);
//            $visitorSearch->setAlias($_search);
//            $visitorSearch->setType('reflect');
//            $visitorSearch->setSearchDate(new \DateTime());
//            $this->em->persist($visitorSearch);
//            $this->flush();
        endif;

        if ($year) :
            $qb->andWhere('substring(a.dateOfIssue,1,4) = :year')->setParameter('year', $year);
        endif;
        $limit = 50;
        $offset = ($page - 1) * $limit;
        $qbtotal = clone $qb;
        $_cacheKey = md5($cacheKey);

        $total = (int) $qbtotal->select('count(a.id)')->setMaxResults(1)->getQuery()
                        ->useQueryCache(true)
                        ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-resolution-total' . $_cacheKey)
                        ->getSingleScalarResult();
        $posts = $qb->setMaxResults($limit)->setFirstResult($offset)->orderBy('a.dateOfIssue', 'desc')
                ->getQuery()
                ->useQueryCache(true)
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-resolution-list' . $_cacheKey)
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

        $variables = [
            'limit' => $limit,
            'page' => $page,
            'total' => $total,
            'search' => $search,
            'currentQuery' => $currentQuery,
            'settings' => $this->settings,
//            'category' => $category,
//            'form' => $form,
//            'categories' => $categories,
            'posts' => array_values($posts),
        ];
        return $this->display($variables);
    }

    public function downloadAction() {
        $alias = (($_alias = trim($this->params()->fromRoute('alias', ''))) ) ? $_alias : '';
        if (!$alias):
            return $this->redirect()->toRoute('home/resolutions');
        endif;
        $qb = $this->em->getRepository(\AppEntity\AppResolution::class)->createQueryBuilder('a');
        $qb->where('a.id = :alias')->setParameter('alias', (int) $alias);
        $post = $qb->select('a.id,a.documentFile')->getQuery()
                ->useQueryCache(true)
                ->setMaxResults(1)
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-resolution-detail-id-' . $alias)
                ->getOneOrNullResult();
        if (!$post || !($post['documentFile'] ?? '')):
            return $this->redirect()->toRoute('home/resolutions');
        endif;
        // Đặt tên tệp tải xuống
        $filename = basename($post['documentFile']);
        $filepath = PATH_ROOT . DS . $post['documentFile'];
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename. '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');

        header('Content-Length: ' . filesize($filepath));

        flush();
        readfile($filepath);

        exit;
    }
}
