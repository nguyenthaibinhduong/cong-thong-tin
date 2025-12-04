<?php

declare(strict_types=1);

namespace Frontend\Delegates\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// Entities cần thiết
use AppEntity\AppDelegates; // Entity Đại biểu
use AppEntity\AppCommittees; // Entity Ban/Ủy ban
use AppEntity\AppTerms; // Entity Nhiệm kỳ
// Giả định AppResolution không cần thiết ở đây, nếu cần, bạn phải định nghĩa lại downloadAction
// use AppEntity\AppResolution; 

class DelegatesController extends AbstractApplicationController {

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
    
    /**
     * Action chính để hiển thị danh sách Đại biểu.
     * Route: /bo-may-to-chuc[/:committee_alias[/:term_alias]]
     * Lọc theo committee_alias (route) và term (query param hoặc route param).
     * @return \Laminas\View\Model\ViewModel
     */
    public function listAction() {
        $committeeAlias = trim($this->params()->fromRoute('committee_alias', ''));
        // Lấy term_alias từ route, nhưng ưu tiên query string (?term=alias-nhiem-ky)
        $termAliasFromRoute = trim($this->params()->fromRoute('term_alias', ''));
        
        $currentQuery = $this->request->getQuery()->toArray();
        $termAlias = $currentQuery['term'] ?? $termAliasFromRoute; // Ưu tiên query param

        $page = (isset($currentQuery['page']) && (int) $currentQuery['page'] >= 1) ? (int) $currentQuery['page'] : 1;
        $limit = 50;
        $offset = ($page - 1) * $limit;
        
        $committee = null;
        $term = null;
        $cacheKey = 'delegates-all';
        
        $currentCommitteeAlias = $committeeAlias; // Lưu lại để dùng cho pagination

        // 1. Tìm Committee theo alias (nếu có)
        if ($committeeAlias) {
            $committee = $this->em->getRepository(AppCommittees::class)->findOneBy(['alias' => $committeeAlias, 'status' => 1]);
            if ($committee) {
                $cacheKey .= '-comm-' . $committee->getId();
            } else {
                $committeeAlias = '';
            }
        }
        
        // 2. Tìm Term theo alias (nếu có TermAlias)
        if ($termAlias) {
            $term = $this->em->getRepository(AppTerms::class)->findOneBy(['alias' => $termAlias, 'status' => 1]);
            if ($term) {
                $cacheKey .= '-term-' . $term->getId();
            }
        }

        // 3. Xây dựng truy vấn Delegates
        $qb = $this->em->getRepository(AppDelegates::class)->createQueryBuilder('d', 'd.id');
        $qb->where('d.status=1'); // Chỉ lấy các Delegate public
        
        // Lọc theo Committee (Many-to-Many)
        if ($committee) {
            // JOIN với collection committees và lọc theo ID của committee
            $qb->innerJoin('d.committees', 'c')
               ->andWhere('c.id = :committeeId')
               ->setParameter('committeeId', $committee->getId());
            // Loại bỏ các delegates bị trùng lặp do JOIN Many-to-Many
            $qb->distinct(true); 
        }

        // Lọc theo Term (Many-to-Many)
        if ($term) {
            // JOIN với collection terms và lọc theo ID của term
            $qb->innerJoin('d.terms', 't')
               ->andWhere('t.id = :termId')
               ->setParameter('termId', $term->getId());
            // Loại bỏ các delegates bị trùng lặp do JOIN Many-to-Many
            $qb->distinct(true);
        }
        
        // Sắp xếp: Dùng d.name vì Entity bạn cung cấp có protected $name
        $qb->orderBy('d.ordering', 'ASC')
           ->addOrderBy('d.name', 'ASC');

        $_cacheKey = md5($cacheKey);
        
        // Đếm tổng số lượng
        $qbtotal = clone $qb;
        $total = (int) $qbtotal->select('count(d.id)')->setMaxResults(1)->getQuery()
                        ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-delegates-total-' . $_cacheKey)
                        ->getSingleScalarResult();

        // Lấy danh sách Delegates
        $delegates = $qb->setMaxResults($limit)->setFirstResult($offset)
                ->getQuery()
                ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-delegates-list-' . $_cacheKey)
                ->getResult();

        // Lấy danh sách Nhiệm kỳ (Terms) và Committees cho Sidebar
        // Giả định AppTerms và AppCommittees có trường 'status' và 'ordering'
        $terms = $this->em->getRepository(AppTerms::class)->findBy(['status' => 1], ['ordering' => 'ASC', 'id' => 'DESC']);
        $committees = $this->em->getRepository(AppCommittees::class)->findBy(['status' => 1], ['ordering' => 'ASC', 'id' => 'DESC']);
                
        // 4. Trả về View
        $variables = [
            'limit' => $limit,
            'page' => $page,
            'total' => $total,
            
            // Dữ liệu cho Sidebar
            'committees' => $committees, 
            'terms' => $terms,
            
            // Dữ liệu lọc hiện tại
            'currentCommittee' => $committee, 
            'currentTerm' => $term,
            
            // Dữ liệu hiển thị
            'delegates' => array_values($delegates),
            'currentQuery' => $currentQuery,
            'settings' => $this->settings,
        ];

        // Mặc định view là 'delegates/list' (hoặc tên action là 'list' -> view là 'list')
        return $this->display($variables); 
    }
    
    // Bạn cần bổ sung hoặc loại bỏ các action khác nếu cần thiết (ví dụ: downloadAction)
}