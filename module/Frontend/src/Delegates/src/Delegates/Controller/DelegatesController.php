<?php

declare(strict_types=1);

namespace Frontend\Delegates\Controller;

use AppKernel\Controller\AbstractApplicationController;
use Doctrine\ORM\EntityManager;

use AppEntity\AppDelegates;
use AppEntity\AppCommittees;
use AppEntity\AppTerms;

class DelegatesController extends AbstractApplicationController
{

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

    public function __construct(EntityManager $em, $translator, $config, $container)
    {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;

        $this->settings = $this->getSettings('all');
        $this->cacheEnable = (bool) ($this->settings['general']['cacheenable'] ?? false);
        $this->cacheTime = (int) ($this->settings['general']['cachetime'] ?? 0);
    }

    public function listAction()
    {
        $committeeAliasFromRoute = trim($this->params()->fromRoute('committee_alias', ''));
        $termAliasFromRoute = trim($this->params()->fromRoute('term_alias', ''));

        $currentQuery = $this->request->getQuery()->toArray();

        $committeeIdFromQuery = (int) ($currentQuery['committee'] ?? 0);
        $termIdFromQuery = (int) ($currentQuery['term'] ?? 0);
        $searchQuery = trim($currentQuery['search'] ?? '');

        $page = (isset($currentQuery['page']) && (int) $currentQuery['page'] >= 1) ? (int) $currentQuery['page'] : 1;
        $limit = (isset($currentQuery['limit']) && (int) $currentQuery['limit'] > 0) ? (int) $currentQuery['limit'] : 50; // Dùng limit từ query
        $offset = ($page - 1) * $limit;

        $committee = null;
        $term = null;
        $cacheKey = 'delegates-all';


        if ($committeeAliasFromRoute) {
            // Ưu tiên Alias từ Route
            $committee = $this->em->getRepository(AppCommittees::class)->findOneBy([
                'alias' => $committeeAliasFromRoute,
                'status' => 1
            ]);
        } elseif ($committeeIdFromQuery > 0) {
            // Hoặc tìm theo ID từ Query String
            $committee = $this->em->getRepository(AppCommittees::class)->findOneBy([
                'id' => $committeeIdFromQuery,
                'status' => 1
            ]);
        }

        if ($committee) {
            $cacheKey .= '-comm-' . $committee->getId();
        }

        if ($termAliasFromRoute) {
            $term = $this->em->getRepository(AppTerms::class)->findOneBy([
                'alias' => $termAliasFromRoute,
                'status' => 1
            ]);
        } elseif ($termIdFromQuery > 0) {
            $term = $this->em->getRepository(AppTerms::class)->findOneBy([
                'id' => $termIdFromQuery,
                'status' => 1
            ]);
        }

        if ($term) {
            $cacheKey .= '-term-' . $term->getId();
        }

        $qb = $this->em->getRepository(AppDelegates::class)->createQueryBuilder('d', 'd.id');
        $qb->where('d.status=1');

        if ($committee) {
            $qb->innerJoin('d.committees', 'c')
                ->andWhere('c.id = :committeeId')
                ->setParameter('committeeId', $committee->getId());
            $qb->distinct(true);
        }

        if ($term) {
            $qb->innerJoin('d.terms', 't')
                ->andWhere('t.id = :termId')
                ->setParameter('termId', $term->getId());
            $qb->distinct(true);
        }

        if (!empty($searchQuery)) {
            $qb->andWhere($qb->expr()->like('d.name', ':searchName'))
                ->setParameter('searchName', '%' . $searchQuery . '%');
        }

        $qb->orderBy('d.level', 'ASC')
            ->addOrderBy('d.ordering', 'ASC')
            ->addOrderBy('d.id', 'ASC');

        $_cacheKey = md5($cacheKey . '-limit-' . $limit . '-page-' . $page . '-search-' . $searchQuery); 

        $qbtotal = clone $qb;
        $total = (int) $qbtotal->select('count(d.id)')
            ->setMaxResults(1)->getQuery()
            ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-delegates-total-' . md5($cacheKey . '-search-' . $searchQuery))
            ->getSingleScalarResult();

        $delegates = $qb->setMaxResults($limit)->setFirstResult($offset)
            ->getQuery()
            ->useResultCache($this->cacheEnable, $this->cacheTime, 'app-delegates-list-' . $_cacheKey)
            ->getResult();

        $terms = $this->em->getRepository(AppTerms::class)->findBy(
            ['status' => 1],
            ['ordering' => 'ASC', 'id' => 'DESC']
        );

        $committees = $this->em->getRepository(AppCommittees::class)->findBy(
            ['status' => 1],
            ['ordering' => 'ASC', 'id' => 'DESC']
        );

        $variables = [
            'limit' => $limit,
            'page' => $page,
            'total' => $total,
            'committees' => $committees,
            'terms' => $terms,
            'currentCommittee' => $committee,
            'currentTerm' => $term,
            'delegates' => array_values($delegates),
            'currentQuery' => $currentQuery,
            'settings' => $this->settings,
        ];

        return $this->display($variables);
    }
}
