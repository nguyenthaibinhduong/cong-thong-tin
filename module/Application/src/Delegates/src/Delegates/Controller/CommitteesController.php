<?php

declare(strict_types=1);

namespace Application\Delegates\Controller;

use AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;
use Application\Committees\Form\Committee as CommitteeForm;

class CommitteesController extends AbstractApplicationController
{
    // Sử dụng các traits như trong TermsController
    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    /**
     * Khởi tạo các dependency
     */
    public function __construct(EntityManager $em, $translator, $config, $container)
    {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        
        // Entity và Route cần thiết
        $this->mainEntity = \AppEntity\AppCommittees::class;
        $this->listRoute = 'home/committees'; 
    }

    /**
     * Hiển thị danh sách các Ban/Ủy ban (có phân trang, tìm kiếm)
     */
    public function listAction()
    {
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        $request = $this->getRequest();
        $default_limit = 20;
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? $default_limit : (int) $datas['limit'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];

        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];

        if (!$page || $page < 0):
            $page = 1;
        endif;

        // Query Builder để lấy dữ liệu (sao chép logic từ TermsController)
        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('c', 'c.id');

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'c.ordering ASC, c.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;

        if ($search) :
            $qb->andWhere('c.name LIKE :like')
                ->setParameter('like', '%' . $search . '%');
        endif;

        if ($status !== ''):
            $qb->andWhere('c.status=' . $status);
        endif;

        $qb->addOrderBy($order, $typeOrder)
            ->setMaxResults($limit)
            ->getQuery()
            ->setFirstResult($firstResult)
            ->getResult();
            
        $items = $qb->getQuery()->getResult();

        $totalQb = clone $qb;
        $total = $totalQb->select('count(c.id)')->setMaxResults(null)->setFirstResult(0)->getQuery()->getSingleScalarResult();

        $variables = array(
            'user' => $user,
            'search' => $search,
            'currentQuery' => $datas,
            'status' => $status,
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items,
            'settings' => $this->config['settings'],
            'title' => $this->translator->translate('Quản lý Ban/Ủy ban') // Thêm title
        );
        return $this->display($variables);
    }

    /**
     * Thêm/Sửa một Ban/Ủy ban
     * @param int $id ID của Ban cần sửa (0 nếu thêm mới)
     */
    public function form($id = 0)
    {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();

        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        $router = $this->params()->fromRoute();

        // Khởi tạo Form mới
        $form = new CommitteeForm($this->em, $item, $this->config);

        if ($request->isPost()) :
            $data = $request->getPost()->toArray();

            $form->setData($data);

            if ($form->isValid()):

                if (isset($data['id']) && $data['id'] && $router['action'] != 'clone'):
                    $item = $this->em->getRepository($this->mainEntity)->find($data['id']);
                else:
                    $item = new $this->mainEntity();
                endif;

                if (!$item) {
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Error initializing item.')));
                    return $this->redirect()->toRoute($this->listRoute);
                }
                
                if (!trim(string: $data['alias'])):
                    $data['alias'] = $this->createAlias($data['name']);
                else:
                    $data['alias'] = $this->createAlias(trim($data['alias']));
                endif;
                
                // Gán dữ liệu cho Entity
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                
                $this->em->persist($item);
                $this->flush(['app-committees']); // Flush/Lưu thay đổi

                $id = $item->getId();

                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('The committee has been saved successfully')));

                // Xử lý chuyển hướng
                $routeAction = ($router['action'] == 'add' || $router['action'] == 'clone') ? 'edit' : $router['action'];
                return (isset($data['return'])) ?
                    $this->redirect()->toRoute($this->listRoute . '/' . $routeAction, ['id' => $id], ['query' => $currentQuery]) :
                    $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;

        else:
            if ($id):
                if (!($item = $this->em->getRepository($this->mainEntity)->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;

                $form->bindForm($item); 
            endif;
        endif;

        // Trả về dữ liệu cho View
        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit Committee') : $this->translator->translate('Add Committee'),
            'config' => $this->config['settings']
        );
    }

    /**
     * Xóa một hoặc nhiều Ban/Ủy ban
     */
    public function deleteAction()
    {
        $params = $this->params();
        $cid = (array) $params->fromQuery('cid', array()) ?: (array) $params->fromPost('cid', array());

        if (empty($cid)):
            $cid = (array) $params->fromRoute('id', array());
        endif;

        if (empty($cid)):
            $this->flashMessenger()->addErrorMessage('Please select at least an item');
            return $this->redirect()->toRoute($this->listRoute);
        endif;

        // Sử dụng Query Builder để xóa hàng loạt (như trong TermsController)
        $qb = $this->em->createQueryBuilder()->delete($this->mainEntity, 'ac'); // ac: AppCommittees

        $qb->where('ac.id IN (' . implode(',', $cid) . ') ')->getQuery()->execute();

        $this->flashMessenger()->addSuccessMessage($this->translator->translate('Xóa thành công'));

        return $this->redirect()->toRoute($this->listRoute);
    }
}