<?php

namespace Application\Contact\Controller;

// zend libs
use AppKernel\Controller\AbstractApplicationController;
// doctrine
use Doctrine\ORM\EntityManager;

// we can use Interface injection like this, but not need, we have many ways to do
// class IndexController extends AbstractApplicationController implements ElasticSearchAwareInterface {
class ContactController extends AbstractApplicationController {

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\ViewAwareTrait;

    protected $em;
    protected $translator;
    protected $config;
    protected $container;
    protected $mainEntity;
    protected $listRoute;

    public function __construct(EntityManager $em, $translator, $config, $container = null) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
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
        $page = (!isset($datas['page']) || ((int) $datas['page'] < 1)) ? 1 : (int) $datas['page'];
        $status = (!isset($datas['status']) || trim($datas['status']) == '') ? '' : (int) $datas['status'];
        if (!$page || $page < 0):
            $page = 1;
        endif;

        $qb = $this->em->getRepository('AppEntity\AppContact')->createQueryBuilder('a', 'a.id');

        $ordering = isset($datas['ordering']) ? $datas['ordering'] : 'a.id DESC';
        list($order, $typeOrder) = explode(' ', $ordering, 2);
        $search = (isset($datas['search']) && trim($datas['search'])) ? trim($datas['search']) : '';
//        $qb->leftJoin('a.user', 'u');
        $firstResult = ($limit > -1) ? ($page - 1) * $limit : 0;
        if ($search) :
            $qb->andWhere('a.name LIKE :like or a.phone LIKE :like or a.email LIKE :like or a.message LIKE :like')
                    ->setParameter('like', '%' . $search . '%');
        endif;
        if ($status !== ''):
            $qb->andWhere('a.status=' . $status);
        endif;
        if (($limit > -1) && (int) $limit):
            $qb->setMaxResults($limit);
        endif;
        $qb->orderBy('a.id', 'desc');
        $items = $qb->addOrderBy($order, $typeOrder)->getQuery()->setFirstResult($firstResult)->getResult();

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
            'limit' => $limit,
            'total' => $total,
            'title' => $this->translator->translate('Contact'),
            'page' => $page,
            'from' => $firstResult,
            'ordering' => $ordering,
            'items' => $items,
            'settings' => $this->config
        );
        return $this->display($variables);
    }

    public function form($id = 0) {
        $request = $this->getRequest();
        $currentQuery = $request->getQuery()->toArray();
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        $form = new \Application\Contact\Form\Contact($this->em, $this->config);

        $item = null;

        $router = $this->params()->fromRoute();
        if ($request->isPost()) :
            $data = $request->getPost()->toArray();
            $form->setData($data);
            if ($form->isValid()):
                if ($data['id'] and $router['action'] != 'clone'):
                    $item = $this->em->getRepository('AppEntity\AppContact')->find($data['id']);
                    if (!$item):
                        $item = new \AppEntity\AppContact();
                    endif;
                else:
                    $item = new \AppEntity\AppContact();
                endif;

                unset($data['id']);
                foreach ($data as $key => $value):
                    $field = 'set' . ucfirst($key);
                    if (method_exists($item, $field)):
                        $item->$field($value);
                    endif;
                endforeach;
                $this->em->persist($item);
                $this->flush(['app-contact']);
                $id = $item->getId();
                $this->saveMedia($item, $data);
                return (isset($data['return'])) ? $this->redirect()->toRoute('home/contact/edit', ['id' => $id], ['query' => $currentQuery]) : $this->redirect()->toRoute('home/contact', [], ['query' => $currentQuery]);
            endif;
        else:
            if ($id):
                if (!($item = $this->em->getRepository('\AppEntity\AppContact')->find($id))):
                    $this->flashMessenger()->addErrorMessage(sprintf($this->translator->translate('Item do not exist')));
                    return $this->redirect()->toRoute('home/contact');
                endif;
                $form->bindForm($item);
            endif;

        endif;
        return array(
            'currentQuery' => $currentQuery,
            'item' => $item,
            'form' => $form,
            'title' => ($id) ? $this->translator->translate('Edit contact') : $this->translator->translate('Add new contact'),
            'config' => $this->config['settings']
        );
    }

    public function deleteAction() {
        return parent::deleteEntity('AppEntity\AppContact');
    }

    public function replyAction() {
        $params = $this->params();
        $cid = (int) $params->fromRoute('id', 0);
        if (!$cid || !($contact = $this->em->getRepository('AppEntity\AppContact')->find($cid) )):
            $this->flashMessenger()->addErrorMessage('Dữ liệu đã bị xoá hoặc không tồn tại');
            return $this->redirect()->toRoute('home/contact');
        endif;
        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;
        if ($this->request->isPost()):
            if (($email = $contact->getEmail()) && (filter_var($email, FILTER_VALIDATE_EMAIL))):
                $data = $this->request->getPost()->toArray();
                $subject = (isset($data['subject']) && trim($data['subject'])) ? trim($data['subject']) : '';
                $message = (isset($data['message']) && trim($data['message'])) ? trim($data['message']) : '';
                if (!$subject):
                    $subject = 'Re:';
                endif;
                if (!$message):
                    $this->flashMessenger()->addErrorMessage('Vui lòng nhập nội dung');
                    return $this->redirect()->toRoute('home/contact');
                endif;
                $template = 'emails/reply-contact.phtml';
                $info = [
                    'name' => $contact->getName(),
                    'message' => $message,
                ];
                if ($this->sendEmail($info, $template, $email, $subject)):
                    $entity = new \AppEntity\AppContactReply();
                    $entity->setContact($contact);
                    $entity->setCreated(new \DateTime());
                    $entity->setCreatedBy($user);
                    $entity->setMessage($message);
                    $entity->setName($subject);
                    $this->em->persist($entity);
                    $this->flush();
                    $this->flashMessenger()->addSuccessMessage('Nội dung đã được gửi đến email khách hàng');
                    return $this->redirect()->toRoute('home/contact');
                else:
                    $this->flashMessenger()->addErrorMessage('Hiện không thể gửi email');
                    return $this->redirect()->toRoute('home/contact');
                endif;
            else:
                $this->flashMessenger()->addErrorMessage('Email khách hàng không đúng định dạng');
                return $this->redirect()->toRoute('home/contact');
            endif;
        endif;
        return $this->redirect()->toRoute('home/contact');
    }
}
