<?php
declare(strict_types=1);

namespace Application\Delegates\Controller;

use AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;
use AppEntity\AppTerms;

class TermsController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;

    public function __construct(EntityManager $em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
    }

    // --- 1. listAction: Hiển thị danh sách Nhiệm kỳ ---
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

        $qb = $this->em->getRepository(AppTerms::class)->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.startDate DESC, a.id DESC';

        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        
        if ($search) :
            $qb->andWhere('a.name LIKE :like')
               ->setParameter('like', '%' . $search . '%');
        endif;

        $items = $qb->addOrderBy($order, $typeOrder)
                    ->setMaxResults($limit)
                    ->getQuery()
                    ->setFirstResult($firstResult)
                    ->getResult();

        // Đếm tổng số lượng
        $totalQb = clone $qb;
        $total = $totalQb->select('count(a.id)')->setMaxResults(null)->setFirstResult(0)->getQuery()->getSingleScalarResult();
        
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

    // --- 2. form: Phương thức thêm/sửa Nhiệm kỳ ---
    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        // Khởi tạo Form Nhiệm kỳ
        $form = new \Application\Delegates\Form\Term($this->em, $this->config);
        
        $item = null;
        $router = $this->params()->fromRoute();

        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            
            if ($form->isValid()):
                
                // Lấy hoặc tạo mới Entity Nhiệm kỳ
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository(AppTerms::class)->find($data['id']);
                    if (!$item):
                        $item = new AppTerms();
                    endif;
                else:
                    $item = new AppTerms();
                endif;

                unset($data['id']);
                
                if ($item):
                    // Chuyển đổi chuỗi ngày tháng sang đối tượng \DateTime nếu cần
                    // (Giả định form trả về chuỗi ngày tháng, cần chuẩn hóa theo định dạng yyyy-mm-dd)
                    if (!empty($data['startDate'])) {
                        $data['startDate'] = new \DateTime($data['startDate']);
                    } else { unset($data['startDate']); }
                    if (!empty($data['endDate'])) {
                        $data['endDate'] = new \DateTime($data['endDate']);
                    } else { unset($data['endDate']); }
                    
                    // Gán các trường dữ liệu
                    foreach ($data as $key => $value):
                        $field = 'set' . ucfirst($key);
                        if (method_exists($item, $field)):
                            $item->$field($value);
                        endif;
                    endforeach;
                    
                    $this->em->persist($item);
                    $this->flush(['app-terms']); // Flush cache/entity
                    
                    $id = $item->getId();
                    $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('The term has been saved successfully')));
                    
                    // Chuyển hướng
                    return (isset($data['return'])) ? 
                        $this->redirect()->toRoute('home/terms/edit', ['id' => $id], ['query' => $currentQuery]) : 
                        $this->redirect()->toRoute('home/terms', [], ['query' => $currentQuery]);
                endif;

            endif;
            
        else: // request is GET
            if ($id):
                if (!($item = $this->em->getRepository(AppTerms::class)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/terms');
                endif;
                
                // Bind Entity vào Form
                $form->bindForm($item); 
                // Lưu ý: Nếu trường ngày tháng trong form là Text thay vì Date, 
                // bạn cần format lại ngày tháng trước khi bind:
                /* $data = $item->toArray();
                if ($item->getStartDate()) $data['startDate'] = $item->getStartDate()->format('Y-m-d');
                if ($item->getEndDate()) $data['endDate'] = $item->getEndDate()->format('Y-m-d');
                $form->setData($data); 
                */
            endif;
        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'config' => $this->config['settings']
        );
    }

    // --- 3. deleteAction: Phương thức xóa Nhiệm kỳ ---
    public function deleteAction() {
        // Tên Entity Nhiệm kỳ và route chuyển hướng
        return $this->deleteEntity(AppTerms::class, 'home/terms');
    }

}