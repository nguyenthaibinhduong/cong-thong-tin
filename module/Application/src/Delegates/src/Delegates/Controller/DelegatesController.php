<?php
declare(strict_types=1);

namespace Application\Delegates\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController,
    Laminas\ServiceManager\ServiceLocatorInterface;
use Laminas\File\Transfer\Adapter\Http; // Giữ lại adapter upload nếu cần xử lý hình ảnh đại biểu
// doctrine
use Doctrine\ORM\EntityManager;

// Entities
use AppEntity\AppDelegates;
use AppEntity\AppTerms;

class DelegatesController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;

    // Dependency Injection qua constructor
    public function __construct(EntityManager $em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
    }

    // Phương thức hiển thị danh sách Đại biểu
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
        $status = (!isset($datas['status']) || trim($datas['status']) == '') ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        // Bắt đầu truy vấn cho Đại biểu
        $qb = $this->em->getRepository(AppDelegates::class)->createQueryBuilder('a', 'a.id');
        // Thêm JOIN để có thể truy vấn hoặc hiển thị thông tin Nhiệm kỳ
        $qb->leftJoin('a.term', 't');

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
        
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        
        if ($search) :
            // Tìm kiếm theo tên Đại biểu hoặc có thể là tên Nhiệm kỳ (t.name) nếu cần
            $qb->andWhere('a.name LIKE :like OR t.name LIKE :like')
                        ->setParameter('like', '%' . $search . '%');
        endif;
        
        if ($status !== ''):
            $qb->andWhere('a.enabled=' . $status);
        endif;
        
        // Sắp xếp
        $qb->orderBy('a.id', 'desc');
        $items = $qb->addOrderBy($order, $typeOrder)
                    ->setMaxResults($limit)
                    ->getQuery()
                    ->setFirstResult($firstResult)
                    ->getResult();

        // Đếm tổng số lượng
        $total = $this->em->getRepository(AppDelegates::class)->countBySearch($search, $status); 
        // (Bạn nên tạo phương thức countBySearch trong Delegate Repository để tối ưu hơn)
        
        // Cách đếm đơn giản hơn nếu không có Repository tùy chỉnh
        if ($search || $status !== '') {
             $totalQb = clone $qb;
             $total = $totalQb->select('count(a.id)')->setMaxResults(null)->setFirstResult(0)->getQuery()->getSingleScalarResult();
        } else {
             $total = $this->em->getRepository(AppDelegates::class)->count([]); // count tất cả nếu không search
        }
        
        $variables = array(
            'user' => $user,
            'search' => $search,
            'currentQuery' => $datas,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items
        );
        return $this->display($variables);
    }

    // Phương thức thêm/sửa Đại biểu
    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        // Khởi tạo Form Đại biểu
        $form = new \Application\Delegates\Form\Delegate($this->em, $this->config);

        $item = null;
        $router = $this->params()->fromRoute();
        
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            
            if ($form->isValid()):
                
                // 1. Lấy hoặc tạo mới Entity Đại biểu
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository(AppDelegates::class)->find($data['id']);
                    if (!$item):
                        $item = new AppDelegates();
                    endif;
                else:
                    $item = new AppDelegates();
                endif;

                unset($data['id']);

                if ($item):
                    // 2. Xử lý trường Nhiệm kỳ (Term)
                    $termId = (int) ($data['term_id'] ?? 0);
                    $term = $termId ? $this->em->getRepository(AppTerms::class)->find($termId) : null;
                    
                    // Gán Term Entity vào trường 'term' của Delegate Entity
                    $item->setTerm($term); 
                    
                    // 3. Gán các trường dữ liệu còn lại
                    foreach ($data as $key => $value):
                        if ($key == 'term_id') continue; // Bỏ qua field ID đã xử lý ở trên
                        $field = 'set' . ucfirst($key);
                        if (method_exists($item, $field)):
                            $item->$field($value);
                        endif;
                    endforeach;
                    
                    // 4. (Tùy chọn) Xử lý Upload Ảnh Đại biểu nếu cần (giữ lại logic từ Medias)
                    // Logic upload ảnh/file ở đây nếu bạn muốn Đại biểu có ảnh
                    // ... (Đoạn mã xử lý upload tương tự MediasController nếu có)
                    
                    // 5. Lưu Entity
                    $this->em->persist($item);
                    $this->flush(['app-delegates']);
                    
                    $id = $item->getId();
                    $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('The item has been saved successfully')));
                    
                    // Chuyển hướng
                    return (isset($data['return'])) ? 
                        $this->redirect()->toRoute('home/delegates/edit', ['id' => $id], ['query' => $currentQuery]) : 
                        $this->redirect()->toRoute('home/delegates', [], ['query' => $currentQuery]);
                endif;

            endif; // end form->isValid()
            
        else: // request is GET
            if ($id):
                if (!($item = $this->em->getRepository(AppDelegates::class)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/delegates');
                endif;
                
                // Nếu có Entity, cần thêm trường term_id vào form để hiển thị
                $data = $item->toArray();
                if ($item->getTerm()) {
                    $data['term_id'] = $item->getTerm()->getId();
                }
                $form->setData($data); // Bind dữ liệu vào form, bao gồm cả term_id
                
            endif;
        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings']
        );
    }

    // Phương thức xóa Đại biểu
    public function deleteAction() {
        // Tên Entity Đại biểu
        return $this->deleteEntity(AppDelegates::class, 'home/delegates');
    }

}