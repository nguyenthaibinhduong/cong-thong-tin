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
        if (!$user) {
            return $this->redirect()->toRoute('home/login');
        }

        $request = $this->getRequest();
        $datas = $request->getQuery()->toArray();

        $default_limit = 20;
        $limit = (!isset($datas['limit']) || (int)$datas['limit'] < 1) ? $default_limit : (int)$datas['limit'];
        $page  = (!isset($datas['page'])  || (int)$datas['page']  < 1) ? 1 : (int)$datas['page'];

        $status = (!isset($datas['status']) || $datas['status'] === '' || $datas['status'] === 'all')
            ? ''
            : (int)$datas['status'];

        $termId = (!isset($datas['term']) || (int)$datas['term'] < 1)
            ? 0
            : (int)$datas['term'];

        $committeeId = (!isset($datas['committee']) || (int)$datas['committee'] < 1)
            ? 0
            : (int)$datas['committee'];

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);

        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';

        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;


        $qb = $this->em->getRepository($this->mainEntity)
            ->createQueryBuilder('a', 'a.id');

        $qb->leftJoin('a.terms', 't')
            ->leftJoin('a.committees', 'c');

        if ($search) {
            $qb->andWhere('a.name LIKE :s OR t.name LIKE :s OR c.name LIKE :s')
                ->setParameter('s', '%' . $search . '%');
        }

        if ($termId) {
            $qb->andWhere('t.id = :termId')
                ->setParameter('termId', $termId);
        }

        if ($committeeId) {
            $qb->andWhere('c.id = :committeeId')
                ->setParameter('committeeId', $committeeId);
        }

        if ($status !== '') {
            $qb->andWhere('a.status = :status')
                ->setParameter('status', $status);
        }

        if ($termId || $committeeId || $search) {
            $qb->distinct();
        }

        $qb->orderBy('a.id', 'DESC')
            ->addOrderBy($order, $typeOrder)
            ->setMaxResults($limit)
            ->setFirstResult($firstResult);

        $items = $qb->getQuery()->getResult();

        $totalQb = clone $qb;
        $total   = $totalQb->select('COUNT(DISTINCT a.id)')
            ->setMaxResults(null)
            ->setFirstResult(0)
            ->getQuery()
            ->getSingleScalarResult();

        $terms = $this->em->getRepository(AppTerms::class)
            ->findBy(['status' => 1], ['name' => 'ASC']);

        $committees = $this->em->getRepository(AppCommittees::class)
            ->findBy(['status' => 1], ['name' => 'ASC']);


        $variables = [
            'user'         => $user,
            'search'       => $search,
            'currentQuery' => $datas,
            'status'       => $status,
            'termId'       => $termId,
            'committeeId'  => $committeeId,
            'limit'        => $limit,
            'total'        => $total,
            'page'         => $page,
            'from'         => $firstResult,
            'ordering'     => $ordering,
            'items'        => $items,
            'terms'        => $terms,
            'committees'   => $committees,
            'settings'     => $this->config['settings'],
        ];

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

        $form = new \Application\Delegates\Form\Delegate($this->em, $item, $this->config);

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


    public function importAction()
    {
        if ($this->request->isPost()):
            $data = $this->request->getPost()->toArray();
            $adapter = new \Laminas\File\Transfer\Adapter\Http();
            $_files = $adapter->getFileInfo();
            // Tùy chọn: Cập nhật Delegate nếu đã tồn tại (dựa trên tên, vì Delegate không có mã duy nhất 'code' như Resolution,
            // hoặc bạn có thể chọn một trường duy nhất khác như 'email' nếu có, hoặc dùng 'name' và 'birthPlace' kết hợp)
            $isUpdateItem = (($data['actionitem'] ?? '') == 'override');

            if (!empty($_files)) :
                $allowed = ['zip'];
                foreach ($_files as $key => $files) :

                    if ($files['error'] == 0) :

                        $fileInfo = pathinfo($files["name"]);
                        $ext = strtolower($fileInfo['extension']);
                        $fileName = $this->makeSafe($fileInfo['filename']) . '.' . $ext;

                        if (!in_array(strtolower($ext), $allowed)) :
                            $this->flashMessenger()->addErrorMessage('The file is not in the correct format');
                            return $this->redirect()->toRoute($this->listRoute . '/import');
                        endif;

                        // Đường dẫn tạm thời để lưu file zip và giải nén
                        $dest = realpath(PATH_DATA . '/tmp');
                        $folder = 'import-delegates'; // Thay đổi thư mục tạm
                        $path = $dest . DS . $folder;
                        if (!file_exists($path)) :
                            mkdir($path, 0755, true);
                        endif;

                        $file = sprintf('%s/%s', $folder, $fileName);
                        $adapter->addFilter(
                            'Rename',
                            array(
                                'target' => $dest . DS . $file,
                                'overwrite' => true
                            ),
                            $files['name']
                        );

                        if (!$adapter->receive($files['name'])) :
                            $this->flashMessenger()->addErrorMessage('Không thể tải tệp lên');
                            return $this->redirect()->toRoute($this->listRoute . '/import');
                        else :
                            $zip = new \ZipArchive;
                            if ($zip->open($dest . DS . $file) === TRUE):
                                $extractedFiles = [];
                                $_fileMath = '';
                                $_ext = '';

                                // Kiểm tra file import.xls/xlsx bên trong file zip
                                for ($i = 0; $i < $zip->numFiles; $i++):
                                    $stat = $zip->statIndex($i);
                                    $extractedFiles[] = $stat['name'];
                                    // Kiểm tra tên file Excel
                                    if (in_array($stat['name'], ['import.xlsx', 'import.xls'])):
                                        $_fileMath = $stat['name'];
                                        $_ext = str_replace('import.', '', $_fileMath);
                                    endif;
                                endfor;

                                if (!$_fileMath):
                                    $this->flashMessenger()->addErrorMessage('Không tìm thấy tệp import.xls hoặc import.xlsx');
                                    $zip->close();
                                    @unlink($dest . DS . $file);
                                    return $this->redirect()->toRoute($this->listRoute . '/import');
                                endif;

                                $zip->extractTo($dest . DS . $folder); // Giải nén vào thư mục tạm
                                $zip->close();
                                unlink($dest . DS . $file); // Xóa file zip đã tải lên

                                $excelFile = $dest . DS . sprintf('%s/%s', $folder, $_fileMath);

                                // Đọc file Excel
                                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader(ucfirst($_ext));
                                $spreadsheet = $reader->load($excelFile)->getActiveSheet()->toArray();

                                if ($spreadsheet) :
                                    unset($spreadsheet[0]); // Bỏ qua hàng tiêu đề
                                endif;

                                if ($spreadsheet):
                                    $items = [];
                                    // Khởi tạo Entity Manager cho các mối quan hệ nếu cần (ví dụ Terms/Committees)
                                    $termRepository = $this->em->getRepository(\AppEntity\AppTerms::class);
                                    $committeeRepository = $this->em->getRepository(\AppEntity\AppCommittees::class);

                                    foreach ($spreadsheet as $importData) :
                                        // Cột 0: Tên Đại biểu (Name)
                                        $name = trim($importData[0] ?? '');
                                        if (!$name) {
                                            continue; // Bỏ qua nếu không có tên
                                        }

                                        // Cột 1: Ngày sinh (DateOfBirth) - Yêu cầu định dạng 'dd/mm/yyyy'
                                        $dateOfBirth = $this->dateClean($importData[1] ?? '');

                                        // Cột 2: Quê quán/Nơi sinh (BirthPlace)
                                        $birthPlace = $this->normalize(trim($importData[2] ?? ''));

                                        // Cột 3: Trình độ học vấn (EducationLevel)
                                        $educationLevel = $this->normalize(trim($importData[3] ?? ''));

                                        // Cột 4: Chức vụ (Position)
                                        $position = $this->normalize(trim($importData[4] ?? ''));

                                        // Cột 5: Thứ tự sắp xếp (Ordering)
                                        $ordering = (int) ($importData[5] ?? 1);

                                        // Cột 6: Cấp bậc (Level)
                                        $level = (int) ($importData[6] ?? 1);

                                        // Cột 7: Tình trạng (Status)
                                        $status = (int) ($importData[7] ?? 1);

                                        // Cột 8: Nhiệm kỳ (Terms - VD: 2021-2026,2016-2021) - Có thể là chuỗi ngăn cách bởi dấu phẩy
                                        $termNames = array_map('trim', explode(',', $importData[8] ?? ''));

                                        // Cột 9: Ban/Ủy ban (Committees - VD: Ban Văn hóa, Ban Xã hội)
                                        $committeeNames = array_map('trim', explode(',', $importData[9] ?? ''));


                                        $isNew = false;
                                        // Tìm kiếm Đại biểu đã tồn tại (có thể dựa trên Name và BirthPlace để tăng độ chính xác)
                                        // Hoặc chỉ dựa trên Name nếu bạn chắc chắn Name là duy nhất
                                        $delegateKey = md5($name . $birthPlace);

                                        if (!isset($items[$delegateKey])) {
                                            $items[$delegateKey] = $this->em->getRepository($this->mainEntity)->findOneBy(['name' => $name, 'birthPlace' => $birthPlace]);

                                            if (!$items[$delegateKey]) {
                                                $isNew = true;
                                                $items[$delegateKey] = new $this->mainEntity();
                                                $items[$delegateKey]->setName($name);
                                            }
                                        }

                                        // Chỉ cập nhật nếu là mới hoặc được chọn 'override'
                                        if ($isNew || $isUpdateItem) {
                                            $item = $items[$delegateKey];

                                            $item->setDateOfBirth($dateOfBirth);
                                            $item->setBirthPlace($birthPlace);
                                            $item->setEducationLevel($educationLevel);
                                            $item->setPosition($position);
                                            $item->setOrdering($ordering);
                                            $item->setLevel($level);
                                            $item->setStatus($status);
                                            // Image column (cột 5 trong mẫu Nghị quyết) bị bỏ qua

                                            // Xử lý Mối quan hệ Many-to-Many: Terms
                                            // Xóa mối quan hệ cũ trước khi thêm cái mới (nếu cập nhật)
                                            if (!$isNew) {
                                                foreach ($item->getTerms() as $term) {
                                                    $item->removeTerm($term);
                                                }
                                            }

                                            foreach ($termNames as $termName) {
                                                if ($termName) {
                                                    // Tìm hoặc tạo mới Term (chưa rõ logic tạo mới có cần không)
                                                    // Giả định bạn đã có hàm findOrCreateByField hoặc chỉ tìm kiếm
                                                    $term = $termRepository->findOneBy(['name' => $termName]);
                                                    if ($term) {
                                                        $item->addTerm($term);
                                                    }
                                                }
                                            }

                                            // Xử lý Mối quan hệ Many-to-Many: Committees
                                            if (!$isNew) {
                                                foreach ($item->getCommittees() as $committee) {
                                                    $item->removeCommittee($committee);
                                                }
                                            }

                                            foreach ($committeeNames as $committeeName) {
                                                if ($committeeName) {
                                                    $committee = $committeeRepository->findOneBy(['name' => $committeeName]);
                                                    if ($committee) {
                                                        $item->addCommittee($committee);
                                                    }
                                                }
                                            }

                                            $this->em->persist($item);
                                        }

                                    endforeach;
                                endif;
                            else:
                                $this->flashMessenger()->addErrorMessage('Không thể giải nén');
                                return $this->redirect()->toRoute($this->listRoute . '/import');
                            endif;

                        endif;
                    endif;
                endforeach;
                $this->flush(['app-delegates']); // Xóa cache liên quan nếu có
            endif;

            // Dọn dẹp thư mục tạm sau khi hoàn thành
            if (isset($path) && is_dir($path)) {
                // Hàm xóa thư mục đệ quy (chưa có trong code mẫu, cần tự thêm hoặc sử dụng thư viện)
                // Ví dụ: $this->rmdirRecursive($path);
            }

            $this->flashMessenger()->addSuccessMessage('Nhập liệu thành công');
            return $this->redirect()->toRoute($this->listRoute);
        endif;

        // Nếu là GET request, hiển thị form import
        return $this->display(['config' => $this->config['settings']]);
    }
}
