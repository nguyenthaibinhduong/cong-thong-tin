<?php

namespace Application\Posts\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class PostsController extends AbstractApplicationController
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
        $this->mainEntity = \AppEntity\AppPosts::class;
        $this->listRoute = 'home/posts';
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
        $author = (!isset($datas['author']) || ((int) $datas['author'] < 1)) ? "" : (int) $datas['author'];
        $status = (!isset($datas['status']) || (trim($datas['status']) == '' || trim($datas['status']) == 'all')) ? '' : (int) $datas['status'];
        $featured = ($datas['featured'] ?? null) ? (array) ($datas['featured']) : null;
        $types = ($datas['type'] ?? null) ? (array) ($datas['type']) : null;
        //        $language = (!isset($datas['language']) || (trim($datas['language']) == '' || trim($datas['language']) == 'all')) ? '' : trim($datas['language']);

        $from_date = (!isset($datas['from-date'])) ? "" : $datas['from-date'];
        $to_date = (!isset($datas['to-date'])) ? "" : $datas['to-date'];
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $category = (!isset($datas['category']) || ((int) $datas['category'] < 1)) ? 0 : (int) $datas['category'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a', 'a.id');
        $qb->where('a.mainSystem = :mainsystem')->setParameter('mainsystem', CURRENT_SYSTEM);
        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        if (!$user->getIsAdmin()):
            $roles = $user->getRoles();
            $role = [];
            if ($roles && $rules = $roles->getRules()):
                $role = json_decode($rules, true);
            endif;
            $allowApproveOrEdit = (bool) ($role['home/posts/approve'] ?? 0) || (bool) ($role['home/posts/edit'] ?? 0);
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
        if ($featured) :
            $qb->andWhere("a.featured in(:features)")->setParameter('features', $featured);
        endif;
        if ($types) :
            $qb->andWhere("a.type in(:types)")->setParameter('types', $types);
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
            'categories' => $this->em->getRepository(\AppEntity\AppCategories::class)
                    ->createQueryBuilder('a')
                    ->where("a.contenttype = 'post'")
                    ->andWhere('a.mainSystem = :mainsystem')
                    ->setParameter('mainsystem', CURRENT_SYSTEM)
                    ->select('a.id value,a.name label')
                    ->orderBy('a.name', 'asc')
                    ->getQuery()
                    ->getResult()
        );
        return $this->display($variables);
    }

    public function approveAction()
    {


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

    public function form($id = 0)
    {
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
            $allowApprove = (bool) ($role['home/posts/approve'] ?? 0);
        endif;

        $item = ($id) ? $this->em->getRepository($this->mainEntity)->find($id) : null;
        if (in_array($router['action'], ['add', 'edit-own'])):
            if ($allowApprove):
                $form = new \Application\Posts\Form\Post($this->em, $item, $this->config, $allowApprove);
            else:
                $form = new \Application\Posts\Form\PostOwn($this->em, $item, $this->config);
            endif;

        elseif (in_array($router['action'], ['edit'])):
            $form = new \Application\Posts\Form\Post($this->em, $item, $this->config, $allowApprove);
        elseif (in_array($router['action'], ['approve'])):
            $form = new \Application\Posts\Form\PostApprove($this->em, $item, $this->config);
        endif;
        if ($request->isPost()) :


            $data = $request->getPost()->toArray();

            $form->setData($data);
            if ($form->isValid()):
                $change_fields = [];
                $sendtoreview = (isset($data['sendtoreview']));
                $isApproved = (isset($data['approve']));
                $changetoapprove = (isset($data['changetoapprove']));
                $isRejected = (isset($data['reject']));

                if ($data['id'] and $router['action'] != 'clone'):
                    if ($router['action'] == 'edit-own'):
                        $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM, 'createdBy' => $uid]);
                    else:
                        $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM]);
                    endif;

                    if ($item):
                        if (in_array($router['action'], ['edit-own', 'edit'])):
                            $item->getTags()->clear();
                        endif;
                    else:
                        echo '<pre>';
                        print_r($router['action']);
                        echo '</pre>';
                        exit;

                    endif;
                else:
                    $item = new $this->mainEntity();
                    $data['mainSystem'] = CURRENT_SYSTEM;
                    $data['createdBy'] = $loginUser;
                    $data['status'] = 0;
                    $data['views'] = 0;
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
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/posts/edit-own/' . $id);
                    // ghi log
                    $change_fields = ['action' => 'reject'];
                    $this->writeSystemLog(['entity' => $this->mainEntity, 'entityId' => $id], $change_fields);
                    return $this->redirect()->toRoute($this->listRoute . '/' . $router['action'], ['id' => $id]);
                endif;
                if (in_array($router['action'], ['add', 'edit-own', 'edit'])):
                    $data['modifiedBy'] = $loginUser;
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
                    if (($publishedFrom = $item->getPublishedFrom()) && ($publishedFrom != $data['publishedFrom'])):
                        $change_fields['publishedFrom'] = ['before' => $publishedFrom->format('Y-m-d H:i:s'), 'after' => $data['publishedFrom']->format('Y-m-d H:i:s')];
                    endif;
                    $publishedTo = $item->getPublishedTo();
                    if ($publishedTo != $data['publishedTo']):
                        $change_fields['publishedTo'] = ['before' => $publishedTo?->format('Y-m-d H:i:s') ?: '', 'after' => $data['publishedTo']?->format('Y-m-d H:i:s') ?: ''];
                    endif;
                    $change_fields = ['action' => 'approve'];
                endif;
                if ($changetoapprove):
                    $data['status'] = 2;
                    $data['modifiedBy'] = $loginUser;
                endif;

                $preview = (isset($data['preview']));
                if ($preview && (int) ($data['id'] ?? 0)):
                    $link = '/tin-tuc/';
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
                    $this->flush(['app-posts']);
                    $id = $item->id;
                    $change_fields = ['action' => 'cancelreview'];
                    $this->writeSystemLog(['entity' => $this->mainEntity, 'entityId' => $id], $change_fields);
                    return $this->redirect()->toRoute($this->listRoute . '/' . $router['action'], ['id' => $id]);
                endif;
                unset($data['id']);
                if ($sendtoreview):
                    $data['status'] = 1;
                endif;
                if (in_array($router['action'], ['add', 'edit-own', 'edit'])):
                    if (!$data['excerpt']):
                        $data['excerpt'] = $this->wordLimit($this->normalize(strip_tags($data['content'])));
                    else:
                        $data['excerpt'] = $this->normalize(strip_tags($data['excerpt']));
                    endif;
                    $excerpt = $item?->getExcerpt() ?? '';
                    if ($excerpt != $data['excerpt']):
                        $change_fields['excerpt'] = ['before' => $excerpt, 'after' => $data['excerpt']];
                    endif;
                    if (!$data['metadesc']):
                        $data['metadesc'] = $data['excerpt'];
                    else:
                        $data['metadesc'] = $this->normalize(strip_tags($data['metadesc']));
                    endif;
                    $metadesc = $item?->getMetadesc() ?? '';
                    if ($metadesc != $data['metadesc']):
                        $change_fields['metadesc'] = ['before' => $metadesc, 'after' => $data['metadesc']];
                    endif;
                    if (!$data['metakey']):
                        $topWords = $this->getTopkeywords($data['content']);
                        $data['metakey'] = ($topWords) ? implode(', ', array_keys($topWords)) : '';
                    else:
                        $data['metakey'] = $this->normalize(strip_tags($data['metakey']));
                    endif;
                    $metakey = $item?->getMetakey() ?? '';
                    if ($metakey != $data['metakey']):
                        $change_fields['metakey'] = ['before' => $metakey, 'after' => $data['metakey']];
                    endif;
                    $_category = (int) ($data['category'] ?? 0);
                    if ($_category):
                        $data['category'] = $this->em->getRepository(\AppEntity\AppCategories::class)->find($_category);
                    else:
                        $data['category'] = null;
                    endif;
                    $category = $item?->getCategory()?->id ?? 0;
                    if ($category != $_category):
                        $change_fields['category'] = ['before' => $category, 'after' => $_category, 'entity' => \AppEntity\AppCategories::class];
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
                    if (!trim($data['alias'])):
                        $data['alias'] = $this->createAlias($data['name']);
                    else:
                        $data['alias'] = $this->createAlias(trim($data['alias']));
                    endif;
                    $qbcheck = $this->em->getRepository($this->mainEntity)->createQueryBuilder('a');
                    $qbcheck->select('count(a.id) counter');
                    $qbcheck->where('a.alias =:alias')
                        ->setParameter('alias', $data['alias']);
                    $check = $qbcheck->andWhere("a.id!= $id")->setMaxResults(1)->getQuery()->getOneOrNullResult();
                    if ($check && $check['counter']):
                        $data['alias'] = $data['alias'] . '_' . $this->random(5);
                    endif;
                    $alias = $item?->getAlias() ?? '';
                    if ($alias != $data['alias']):
                        $change_fields['alias'] = ['before' => $alias, 'after' => $data['alias']];
                    endif;
                    $tags = (isset($data['tags']) && trim($data['tags'])) ? explode(',', $data['tags']) : [];
                    if ($tags):
                        foreach ($tags as $key => $_tag):
                            $_tagName = $this->makeSafe($_tag);
                            if (!$_tagName):
                                unset($tags[$key]);
                                continue;
                            endif;
                            $tag = $this->em->getRepository(\AppEntity\AppTags::class)->findOneBy(['alias' => $_tagName]);
                            if (!$tag):
                                $tag = new \AppEntity\AppTags();
                            endif;
                            $tag->setName($_tag);
                            $tag->setAlias($_tagName);
                            $this->em->persist($tag);
                            $item->addTag($tag);
                        endforeach;
                    endif;
                    $data['content'] = (isset($data['content'])) ? $this->replaceLinkFile($data['content']) : '';
                    $content = $item?->getContent() ?? '';

                    if ($content != $data['content']):
                        $htmlDiff = new \Caxy\HtmlDiff\HtmlDiff($content, $data['content']);
                        $_content = $htmlDiff->build();
                        $change_fields['content'] = ['diffed' => $_content];
                    endif;
                else:
                    unset($data['category']);
                endif;
                //                $data['likes'] = (int) $data['likes'];
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    $getfield = 'get' . ucfirst($key);
                    if (method_exists($item, $field)):
                        if (($router['action'] != 'add') && in_array($key, ['name', 'image', 'featured', 'type', 'ordering', 'status', 'note'])):
                            $old = $item?->$getfield() ?? '';
                            if ($old != $value):
                                $change_fields[$key] = ['before' => $old, 'after' => $value];
                            endif;
                        endif;
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-posts']);
                $id = $item->id;
                $this->writeSystemLog(['name' => $item->name, 'entity' => $this->mainEntity, 'entityId' => $id], $change_fields);
                $this->saveImage($item, $data);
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
                        ->andWhere("(a.isAdmin=1 or FIND_IN_SET('home/posts/approve', r.activeRules) > 0)")
                        ->getQuery()->getResult();
                    if ($adminUsers) :
                        $heading = 'Có bài viết mới cần duyệt.';
                        $content = $user->getName() . ' vừa gửi bài "' . $item->getName() . '"';
                        $this->sendNotification($adminUsers, $heading, $content, '/admin/posts/approve/' . $id);
                    endif;
                    return $this->redirect()->toRoute($this->listRoute);
                endif;
                if ($isApproved || in_array($router['action'], ['approve'])):
                    $adminUsers = [$item->getCreatedBy()];

                    $heading = 'Bài viết của bạn vừa được duyệt';
                    $content = $user->getName() . ' vừa duyệt bài "' . $item->getName() . '" của bạn';
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/posts/edit-own/' . $id);
                    return $this->redirect()->toRoute($this->listRoute);
                endif;

                return (isset($data['return'])) ? ($allowApprove ? $this->redirect()->toRoute($this->listRoute . '/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute($this->listRoute . '/edit-own', ['id' => $id], ['query' => $currentQuery])) : $this->redirect()->toRoute($this->listRoute, [], ['query' => $currentQuery]);
            endif;
        else:

            if ($id):
                if ($router['action'] == 'edit-own'):
                    $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM, 'createdBy' => $uid]);
                else:
                    $item = $this->em->getRepository($this->mainEntity)->findOneBy(['id' => $id, 'mainSystem' => CURRENT_SYSTEM]);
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
                    $this->sendNotification($adminUsers, $heading, $content, '/admin/posts/edit-own/' . $id);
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

    public function abilityAction()
    {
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

    public function everything_in_tags($string, $tagname, $case)
    {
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

    public function getability($Content)
    {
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
