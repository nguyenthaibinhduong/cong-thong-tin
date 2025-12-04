<?php

declare(strict_types=1);

namespace Application\Delegates\Controller;

use AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;

use AppEntity\AppDelegates;
use AppEntity\AppTerms;
use AppEntity\AppCommittees; // Import Entity mới

class DelegatesController extends AbstractApplicationController
{

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container)
    {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppDelegates::class;
        $this->listRoute = 'home/delegates';
    }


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

        // Lấy termId
        $termId = (!isset($datas['term']) || ((int) $datas['term'] < 1)) ? 0 : (int) $datas['term'];
        
        // Lấy committeeId mới
        $committeeId = (!isset($datas['committee']) || ((int) $datas['committee'] < 1)) ? 0 : (int) $datas['committee'];

        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');

        $qb->leftJoin('a.terms', 't');
        $qb->leftJoin('a.committees', 'c'); // Join với Committees

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;

        if ($search) :
            // Cập nhật tìm kiếm để bao gồm cả Committees
            $qb->andWhere('a.name LIKE :like OR t.name LIKE :like OR c.name LIKE :like')
                ->setParameter('like', '%' . $search . '%');
        endif;

        if ($termId) :
            // Lọc theo Term
            $qb->andWhere(':termMember OF a.terms')
                ->setParameter('termMember', $termId);
        endif;

        if ($committeeId) :
            // Lọc theo Committee (MỚI)
            $qb->andWhere(':committeeMember OF a.committees')
                ->setParameter('committeeMember', $committeeId);
        endif;


        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
        endif;

        if ($termId || $committeeId || $search) { // Cập nhật điều kiện DISTINCT
            $qb->distinct();
        }

        $qb->orderBy('a.id', 'desc');
        $items = $qb->addOrderBy($order, $typeOrder)
            ->setMaxResults($limit)
            ->getQuery()
            ->setFirstResult($firstResult)
            ->getResult();

        $totalQb = clone $qb;
        $total = $totalQb->select('count(a.id)')->setMaxResults(null)->setFirstResult(0)->getQuery()->getSingleScalarResult();

        $terms = $this->em->getRepository(AppTerms::class)->findBy(['status' => 1], ['name' => 'ASC']);
        $committees = $this->em->getRepository(AppCommittees::class)->findBy(['status' => 1], ['name' => 'ASC']); // Lấy danh sách Committees


        $variables = array(
            'user' => $user,
            'search' => $search,
            'currentQuery' => $datas,
            'status' => $status,
            'termId' => $termId,
            'committeeId' => $committeeId, // Thêm committeeId
            'limit' => $limit,
            'total' => $total,
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items,
            'terms' => $terms,
            'committees' => $committees, // Thêm committees
            'settings' => $this->config['settings'],
        );
        return $this->display($variables);
    }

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

        // Khởi tạo Form
        $form = new \Application\Delegates\Form\Delegate($this->em, $item, $this->config);

        if ($request->isPost()) :
            $data = $request->getPost()->toArray();

            // Form data chứa 'term' và 'committees' là mảng IDs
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
                
                // ===============================================
                // Xử lý Mối quan hệ Many-to-Many: Terms
                // ===============================================
                if ($item->getTerms()->count() > 0) {
                    foreach ($item->getTerms() as $term) {
                        $item->removeTerm($term);
                    }
                }

                if (isset($data['terms']) && $data['terms']) :
                    foreach ($data['terms'] as $termId) :
                        $term = $this->em->getRepository(AppTerms::class)->find($termId);
            
                        if ($term) :
                            $item->addTerm($term);
                        endif;
                    endforeach;
                endif;
                
                // ===============================================
                // Xử lý Mối quan hệ Many-to-Many: Committees (MỚI)
                // ===============================================
                if ($item->getCommittees()->count() > 0) {
                    foreach ($item->getCommittees() as $committee) {
                        $item->removeCommittee($committee);
                    }
                }

                if (isset($data['committees']) && $data['committees']) :
                    foreach ($data['committees'] as $committeeId) :
                        $committee = $this->em->getRepository(AppCommittees::class)->find($committeeId);
            
                        if ($committee) :
                            $item->addCommittee($committee);
                        endif;
                    endforeach;
                endif;


                // Xử lý DateOfBirth
                if (!empty($data['dateOfBirth'])) {
                    try {
                        $data['dateOfBirth'] = new \DateTime($data['dateOfBirth']);
                    } catch (\Exception $e) {
                        $data['dateOfBirth'] = null;
                        // Bạn có thể thêm flashMessenger ở đây nếu cần thông báo lỗi định dạng ngày
                    }
                } else {
                    $data['dateOfBirth'] = null;
                }


                foreach ($data as $key => $value):
                    // Bỏ qua các trường many-to-many đã được xử lý riêng
                    if (in_array($key, ['terms', 'committees'])): 
                        continue;
                    endif;

                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;

                $this->em->persist($item);
                $this->flush(['app-delegates']);

                $id = $item->getId();

                $this->saveImage($item, $data);
                $this->flashMessenger()->addSuccessMessage(sprintf($this->translator->translate('The delegate has been saved successfully')));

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

                $fieldTypes = [
                    // Thêm 'committees' vào đây để bind dữ liệu từ Entity ra Form
                    'manytomanyfields' => ['terms', 'committees'], 
                    'datefields' => ['dateOfBirth'],
                ];


                $form->bindForm($item, $fieldTypes);

            endif;
        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit Delegate') : $this->translator->translate('Add Delegate'),
            'config' => $this->config['settings']
        );
    }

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

        $qb = $this->em->createQueryBuilder()->delete($this->mainEntity, 'au');


        $qb->where('au.id IN (' . implode(',', $cid) . ') ')->getQuery()->execute();


        $this->flashMessenger()->addSuccessMessage('Xóa thành công');

        return $this->redirect()->toRoute($this->listRoute);
    }
}