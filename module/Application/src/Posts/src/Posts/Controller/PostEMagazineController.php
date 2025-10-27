<?php

namespace Application\Posts\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class PostEMagazineController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        $this->mainEntity = \AppEntity\AppPostEMagazine::class;
        $this->listRoute = 'home/emagazines';
    }

    public function listAction() {


        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $request = $this->getRequest();
        $default_limit = 20;
        $datas = $request->getQuery()->toArray();
        $limit = (!isset($datas['limit']) || ((int) $datas['limit'] < 1)) ? $default_limit : (int) $datas['limit'];
        $author = (!isset($datas['author']) || ((int) $datas['author'] < 1)) ? "" : (int) $datas['author'];
        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];
//        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);

        $from_date = (!isset($datas['from-date'])) ? "" : $datas['from-date'];
        $to_date = (!isset($datas['to-date'])) ? "" : $datas['to-date'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $category = (!isset($datas['category']) || ((int) $datas['category'] < 1)) ? 0 : (int) $datas['category'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        if (!$user->getIsAdmin()):
            $roles = $user->getRoles();
            $role = [];
            if ($roles && $rules = $roles->getRules()):
                $role = json_decode($rules, true);
            endif;
            $allowApproveOrEdit = (bool) ($role['home/emagazines/approve'] ?? 0) || (bool) ($role['home/emagazines/edit'] ?? 0);
            if (!$allowApproveOrEdit):
                $uid = $user->getId();
                $qb->andWhere('a.createdBy = ' . $uid);
            endif;

        endif;
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like or a.excerpt LIKE :like or a.content LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;
        if ($category) :
            $qb->andWhere("a.category =$category");
        endif;
        if ($author) :
            $qb->andWhere("a.createdBy =$author");
        endif;
        if ($from_date) :
            $from_date = new \DateTime($from_date);
            $qb->andWhere("a.created >= :fromdate")->setParameter('fromdate', $from_date->format('Y-m-d 00:00:00'));
        endif;
        if ($to_date) :
            $to_date = new \DateTime($to_date);
            $qb->andWhere("a.created <= :todate")->setParameter('todate', $to_date->format('Y-m-d 23:59:59'));
        endif;
//        if ($to_date) :
//            $from_date = date("Y-m-d H:i:s",strtotime($from_date));
//            $to_date = date("Y-m-d H:i:s",strtotime($to_date));
//            $qb->andWhere("a.created > '$from_date' AND a.created < '$to_date'");
//        endif;
        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
        endif;
//        if ($language !== ''):
//            $qb->andWhere("a.language='$language'");
//        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->orderBy('a.id', 'desc');
        $items = $qb->addOrderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getResult();
//        echo $items = $qb->addOrderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getSQL();die;
        $total = $qb->select('count(a.id)')->getQuery()->setFirstResult(0)->setMaxResults(null)->getSingleResult();
        if ($total):
            $total = (int) array_shift($total);
        else:
            $total = 0;
        endif;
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
        );
        return $this->display($variables);
    }

    public function approveAction() {


        $id = $this->params()->fromRoute('id', '');
        if (!$id && $this->request->isGet()):
            $rm = $this->getEvent()->getRouteMatch();
            $matched = $rm->getMatchedRouteName();
            $routers = explode('/', $matched);
            array_pop($routers);
            $router = implode('/', $routers);
            $this->flashMessenger()->addErrorMessage('Item do not exist');
            return $this->redirect()->toRoute($router);
        endif;
        $variables = $this->form($id);
        if ($variables instanceof \Laminas\Http\PhpEnvironment\Response):
            return $variables;
        endif;
        return $this->display($variables);
    }

    public function form($id = 0) {
        $router = $this->params()->fromRoute();
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $uid = $user->getId();
        $loginUser = $this->em->getRepository(\AppEntity\AppAdminUsers::class)->find($uid);
        $allowApprove = !!($user->getIsAdmin());
        if (!$allowApprove):
            $roles = $loginUser->getRoles();
            $role = [];
            if ($roles && $rules = $roles->getRules()):
                $role = json_decode($rules, true);
            endif;
            $allowApprove = (bool) ($role['home/emagazines/approve'] ?? 0);
        endif;

        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        if (in_array($router['action'], ['add'])):
            $form = new \Application\Posts\Form\Magazine($this->em, $item, $this->config, $allowApprove);
        elseif (in_array($router['action'], ['edit', 'edit-own'])):
            $form = new \Application\Posts\Form\MagazineEdit($this->em, $item, $this->config, $allowApprove);
        elseif (in_array($router['action'], ['approve'])):
            $form = new \Application\Posts\Form\MagazineApprove($this->em, $item, $this->config);
        endif;
        if ($request->isPost()) :

            $data = $request->getPost()->toArray();

            $form->setData($data);
            if ($form->isValid()):
                $sendtoreview = (isset($data['sendtoreview']));
                $isApproved = (isset($data['approve']));
                $changetoapprove = (isset($data['changetoapprove']));
                $isRejected = (isset($data['reject']));

                if ($data['id'] and $router['action'] != 'clone'):
                    if ($router['action'] == 'edit-own'):
                        $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'createdBy' => $uid]);
                    else:
                        $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id]);
                    endif;

                else:
                    $item = new $this->mainEntity();
                    $data['createdBy'] = $loginUser;
                endif;
                if ($isRejected):
                    $item->setNote($data['note']);
                    $item->setStatus(-2);
                    $this->em->persist($item);
                    $this->flush(['app-posts']);
                    $id = $item->id;
                    $this->flashMessenger()->addSuccessMessage('The article was rejected for publication.');
                    $adminUsers = [$item->getCreatedBy()];

                    $heading = 'Bài viết của bạn vừa bị từ chối';
                    $content = $user->getName() . ' vừa từ chối bài "' . $item->getName() . '" của bạn';
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/emagazines/edit-own/' . $id);
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                if (in_array($router['action'], ['add', 'edit-own', 'edit'])):
                    $data['modifiedBy'] = $loginUser;
                    if($data['customstyle']??false):
                        $data['customstyle'] = json_encode ($data['customstyle']);
                    else:
                        $data['customstyle'] = null;
                    endif;
                endif;
                if (in_array($router['action'], ['add', 'edit', 'edit-own'])):
                    $oldFieldIds = $item->getSections()->getKeys();
                    $updateKeys = [];
                    $newordering = 0;
                    if ($data['sections'] ?? false):
                        foreach ($data['sections']['id'] as $index => $sectionId):
                            if ($sectionId && !in_array($sectionId, $updateKeys)):
                                $updateKeys[] = $sectionId;
                            endif;
                            $session = ($sectionId) ? $this->em->getRepository(\AppEntity\AppPostMagazineSection::class)->find($sectionId) : new \AppEntity\AppPostMagazineSection();
                            $type = $data['sections']['type'][$index];
                            $content = preg_replace('/[\s]+$/u', '', $data['sections']['content'][$index]);
                            $session->setType($type);
                            if ($type == 'video'):
                                $youtubeInfo = $this->getYoutubeId($content);
                               
                                if (!$youtubeInfo):
                                    $this->flashMessenger()->addErrorMessage('Liên kết video không đúng, vui lòng kiểm tra lại');
                                    return $this->redirect()->toRoute($this->listRoute . '/' . $router['action'], ['id' => $data['id']]);
                                endif;

                                $youtubeInfo['youtubeUrl'] = $content= "https://www.youtube.com/watch?v={$youtubeInfo['youtubeId']}";
                                $session->setData(json_encode($youtubeInfo));
                            endif;
                         
                            $session->setContent($content);
                            $session->setOrdering($newordering);
                            $session->setPosition($data['sections']['position'][$index]);
                            $session->setPost($item);
                            $this->em->persist($session);
                            $newordering++;
                        endforeach;
                    endif;

                    $deleteItem = array_diff($oldFieldIds, $updateKeys);
                    if ($deleteItem):
                        $this->em->createQueryBuilder()->delete(\AppEntity\AppPostMagazineSection::class, 'au')->where('au.id IN (' . implode(',', $deleteItem) . ') ')->getQuery()->execute();
                    endif;
                endif;
                if ($isApproved || in_array($router['action'], ['approve'])):
                    $data['status'] = 3;
                    $data['approvedBy'] = $loginUser;
                    if ($data['publishedFrom']):
                        $data['publishedFrom'] = new \DateTime($data['publishedFrom']);
                    else:
                        $data['publishedFrom'] = new \DateTime();
                    endif;
                    if ($data['publishedTo']):
                        $data['publishedTo'] = new \DateTime($data['publishedTo']);
                    else:
                        $data['publishedTo'] = null;
                    endif;
                    if ($data['publishedFrom'] && $data['publishedTo'] && ($data['publishedFrom'] > $data['publishedTo'])):
                        $this->flashMessenger()->addErrorMessage('Thời gian xuất bản không hợp lệ');
                        return $this->redirect()->toRoute($this->listRoute . '/approve', ['id' => $data['id']]);
                    endif;
                endif;
                if ($changetoapprove):
                    $data['status'] = 2;
                    $data['modifiedBy'] = $loginUser;
                endif;

                $preview = (isset($data['preview']));
                if ($preview && (int) ($data['id'] ?? 0)):
                    $link = '/emagazines/';
                    $cate = $item->getCategory();
                    if ($cate):
                        $link .= $cate->getAlias() . '/';
                    else:
                        $link .= 'c/';
                    endif;
                    $link .= $item->getAlias() . '?preview=1';
                    echo $link;
                    exit;
                endif;
                $cancelreview = (isset($data['cancelreview']));
                if ($cancelreview && (int) ($data['id'] ?? 0)):
                    $item->setStatus(0);
                    $this->em->persist($item);
                    $this->flush(['app_post_e_magazine']);
                    $id = $item->id;
                    return $this->redirect()->toRoute($this->listRoute . '/' . $router['action'], ['id' => $id]);
                endif;
                unset($data['id']);
                if ($sendtoreview):
                    $data['status'] = 1;
                endif;
                if (in_array($router['action'], ['add', 'edit-own', 'edit'])):
                    if ($data['category'] ?? false):
                        $data['category'] = $this->em->getRepository(\AppEntity\AppCategories::class)->find($data['category']);
                    else:
                        $data['category'] = null;
                    endif;

                    if (in_array($router['action'], ['add'])):
                        if ($data['created'] ?? false):
                            $data['created'] = new \DateTime($data['created']);
                        else:
                            $data['created'] = new \DateTime();
                        endif;
                    else:
                        unset($data['created']);
                    endif;
                    if (!trim($data['alias'] ?? '')):
                        $data['alias'] = $this->createAlias($data['name']);
                    endif;
                else:
                    unset($data['category']);
                endif;
//                $data['likes'] = (int) $data['likes'];
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app_post_e_magazine']);
                $id = $item->id;
                $this->saveImage($item, $data);
                $this->saveImages($item, $data);
                if (isset($data['autosave']) && $data['autosave'] == 1):
                    echo $id;
                    exit;
                endif;
                if ($changetoapprove):
                    return $this->redirect()->toRoute($this->listRoute . '/approve', ['id' => $id]);
                endif;
                if ($data['sendtoreview'] ?? false):
                    $this->flashMessenger()->addSuccessMessage('Sent for review, please wait');

                    $adminUsers = $this->em->getRepository(\AppEntity\AppAdminUsers::class)->createQueryBuilder('a', 'a.id')
                                    ->leftJoin('a.roles', 'r')
                                    ->where('a.state = 1')
                                    ->andWhere("(a.isAdmin=1 or FIND_IN_SET('home/emagazines/approve', r.activeRules) > 0)")
                                    ->getQuery()->getResult();
                    if ($adminUsers) :
                        $heading = 'Có bài viết mới cần duyệt.';
                        $content = $user->getName() . ' vừa gửi bài "' . $item->getName() . '"';
                        $this->sendNotification($adminUsers, $heading, $content, '/admin/emagazines/approve/' . $id);
                    endif;
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                if ($isApproved || in_array($router['action'], ['approve'])):
                    $adminUsers = [$item->getCreatedBy()];

                    $heading = 'Bài viết của bạn vừa được duyệt';
                    $content = $user->getName() . ' vừa duyệt bài "' . $item->getName() . '" của bạn';
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/emagazines/edit-own/' . $id);
                    return $this->redirect()->toRoute($this->listRoute);
                endif;

                return (isset($data['return'])) ? $this->redirect()->toRoute($this->listRoute . '/edit-own', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:

            if ($id):
                if ($router['action'] == 'edit-own'):
                    $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'createdBy' => $uid]);
                else:
                    $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id]);
                endif;
                if (!$item):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                if (($router['action'] == 'approve') && ($item->getStatus() == 1)):
                    $item->setStatus(2); // đang review
                    $adminUsers = [$item->getCreatedBy()];

                    $heading = 'Bài viết của bạn đang được xem xét';
                    $content = $user->getName() . ' đang được xem xét bài "' . $item->getName() . '" của bạn';
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/emagazines/edit-own/' . $id);
                endif;
                $fieldTypes = [
                    'manytoonefields' => ['category', 'createdBy', 'modifiedBy', 'approvedBy'],
                    'datetimefields' => ['created', 'publishedFrom', 'publishedTo'],
                    'tagsFields' => ['tags']
                ];
                $form->bindForm($item, $fieldTypes);
            endif;
        endif;

        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit') : $this->translator->translate('Add'),
            'config' => $this->config['settings'],
        );
    }

    public function deleteAction() {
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

    public function abilityAction() {
        $item = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a')
                        ->getQuery()->getResult();
        foreach ($item as $value):
            $ability = "";
            if ($value->getContent()):
                $ability = $this->getability($value->getContent());
            endif;

            $arr = $this->em->getRepository($this->mainEntity)->find($value->getId());
            $arr->setReadability($ability);
            $this->em->persist($arr);
            $this->flush(['app-posts']);
        endforeach;
        return $this->display("");
    }

    public function everything_in_tags($string, $tagname, $case) {
        switch ($case) {
            case 'h':
                $pattern = "#<\s*?$tagname\b[^>]*>(.*?)</$tagname\b[^>]*>#s";
                preg_match_all($pattern, $string, $matches);
                $matches = $matches[1];
                if (empty($matches)):
                    $html = "<dev lass='dev-tag'><b>Thẻ " . $tagname . ": " . count($matches) . "</b> </dev>";
                    return $html;
                endif;
                $html = "<dev class='dev-tag'><b>Thẻ " . $tagname . ": " . count($matches) . "</b> ";
                foreach ($matches as $key => $row):
                    $html .= "<p>" . ($key + 1) . " : " . strip_tags($row) . " </p>";
                endforeach;
                $html .= "</dev>";
                return $html;
                break;
            case 'p':
                $pattern = "#<\s*?$tagname\b[^>]*>(.*?)</$tagname\b[^>]*>#s";
                preg_match_all($pattern, $string, $matches);
                return $matches[1];
                break;
            case 'tieu-de-phu':
                $html = "";
                $explode_row = explode($tagname, $string);
                $stt = 0;
                if (count($explode_row) >= 1):
                    foreach ($explode_row as $key => $row):
                        $explode_row0 = explode("</h", $row);
                        if (count($explode_row0) > 1):
                            $explode_row1 = explode(' ', $explode_row0['1']);
                            if (count($explode_row1) >= 300):
                                $stt++;
                                $explode_row0['1'] = str_replace('2>', '', $explode_row0['1']);
                                $explode_row0['1'] = str_replace('3>', '', $explode_row0['1']);
                                $explode_row0['1'] = str_replace('4>', '', $explode_row0['1']);
                                $explode_row0['1'] = str_replace('5>', '', $explode_row0['1']);
                                $explode_row0['1'] = str_replace('6>', '', $explode_row0['1']);
                                $html .= "<p>" . $stt . " : " . $explode_row0['1'] . " </p>";
                            endif;
                        endif;
                    endforeach;
                endif;
                return [
                    '1' => $stt,
                    '2' => $html
                ];
                break;
        }
    }

    public function getability($Content) {
        $explode_paragraph = $this->everything_in_tags($Content, "p", "p");

        $explode_content = "";
        foreach ($explode_paragraph as $row):
            $explode_content .= $row . ". ";
        endforeach;

        $explode_content = explode('. ', strip_tags($explode_content));
        $tatol_row = count($explode_content);
        $count_row_more_20 = 0;
        $count_error_word = 0;
        foreach ($explode_content as $row):
            $check = explode('?', $row);

            if (count($check) > 1):
                $tatol_row = $tatol_row + count($check) - 1;
                foreach ($check as $row0):
                    $explode_row = explode(' ', $row0);
                    $first = substr($row0, 0, 1);
                    if ($first != strtoupper($first)) {
                        if (($first >= 'a' && $first <= 'z') || ($first >= 'A' && $first <= 'Z')) :
                            $count_error_word += 1;
                        endif;
                    }
                    if (count($explode_row) > 20):
                        $count_row_more_20 += 1;
                    endif;
                endforeach;
            else:
                $explode_row = explode(' ', trim($row));
                $first = substr($row, 0, 1);
                if ($first != strtoupper($first)) {
                    if (($first >= 'a' && $first <= 'z') || ($first >= 'A' && $first <= 'Z')) :
                        $count_error_word += 1;
                    endif;
                }
                if (count($explode_row) < 2):
                    $tatol_row -= 1;
                endif;
                if (count($explode_row) > 20):
                    $count_row_more_20 += 1;
                endif;
            endif;
        endforeach;
        if ($tatol_row < 1):
            return;
        endif;
        $percent = round(($count_row_more_20 / $tatol_row) * 100, 2);
        if ($percent < 20):
            $readability = "circle-green";
        elseif ($percent < 30):
            $readability = "circle-orange";
        else:
            $readability = "circle-red";
        endif;
        $arr = $this->everything_in_tags($Content, "<h", "tieu-de-phu");
        if ($arr[1] > 1):
            $readability = "circle-red";
        elseif ($arr[1] == 0):
            $readability = "circle-red";
        endif;
        return $readability;
    }
}
