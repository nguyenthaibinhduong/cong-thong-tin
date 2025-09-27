<?php

/**
 * @see       https://github.com/laminas/laminas-mvc-skeleton for the canonical source repository
 * @copyright https://github.com/laminas/laminas-mvc-skeleton/blob/master/COPYRIGHT.md
 * @license   https://github.com/laminas/laminas-mvc-skeleton/blob/master/LICENSE.md New BSD License
 */
declare(strict_types=1);

namespace Application\Dashboard\Controller;

use AppKernel\Controller\AbstractApplicationController;

class IndexController extends AbstractApplicationController {

    // using traits to define some interface's methods which was required by ElasticSearchAwareInterface
    // cai nay hay nha em Bai. khong can fai viet lai interface's method right here em nha.

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $cache;  // using Dependency Injection
    protected $em;  // using Dependency Injection
    protected $translator;
    protected $config;
    protected $container;

    public function __construct($em, $translator, $config, $container) {
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
       
    }

    public function switchLanguageAction() {
        $query = $this->getRequest()->getQuery()->toArray();
        $redirectUrl = (isset($query['backurl']) && $query['backurl']) ? $query['backurl'] : '';

        $redirectRoute = (isset($query['backroute']) && $query['backroute']) ? $query['backroute'] : '';
        $redirectRouteParams = (isset($query['params']) && $query['params']) ? $query['params'] : [];
        $redirectUrlRouteQuery = (isset($query['query']) && $query['query']) ? $query['query'] : [];
        $lang = $this->params()->fromRoute('lang', 'ko');
        setcookie('blang', $lang, time() + 365 * 24 * 3600, '/admin');
        $this->translator->getTranslator()->setLocale($lang);
        if ($redirectRoute):
            return $this->redirect()->toRoute($redirectRoute, $redirectRouteParams, $redirectUrlRouteQuery);
        elseif ($redirectUrl):
            return $this->redirect()->toUrl(urldecode($redirectUrl));
//            return $this->redirect()->toUrl($redirectUrl);
        else:
            return $this->redirect()->toRoute('home');
        endif;
    }

    public function indexAction() {
        
        $settings = $this->config['settings'];
        if (php_sapi_name() != 'cli'):
            if (empty($settings)):
                return $this->redirect()->toRoute('home/systems');
            endif;
            $user = $this->identity();
            if (!$user):
                return $this->redirect()->toRoute('home/login');
            endif;
        endif;
        $variables = [
            'settings' => $settings
        ];
        return $this->display($variables);
    }

    public function visitorStatisticAction() {
        $datas = $this->request->getQuery()->toArray();
        $year = (int) ($datas['year'] ?? 0);
        $qb = $this->em->getRepository('AppEntity\AppVisitorStatistic')->createQueryBuilder('a');
        $month = 0;
        $date = 0;
        $viewType = 'year';
        if ($year):

            $month = (int) ($datas['month'] ?? 0);
            $date = (int) ($datas['date'] ?? 0);
            if ($month && $date):
                $viewType = 'date';
                if ($month < 10):
                    $month = '0' . $month;
                endif;
                if ($date < 10):
                    $date = '0' . $date;
                endif;
                $qb->where('SUBSTRING(a.viewDate, 1, 10) = :viewDate')->setParameter('viewDate', "{$year}-{$month}-{$date}");
            elseif ($month):
                if ($month < 10):
                    $month = '0' . $month;
                endif;
                $viewType = 'month';
                $qb->where('SUBSTRING(a.viewDate, 1, 7) = :viewDate')->setParameter('viewDate', "{$year}-{$month}");
            else:
                $qb->where('SUBSTRING(a.viewDate, 1, 4) = ' . $year);
            endif;
        endif;
        $qbByDate = clone $qb;
        $qbByHour = clone $qb;
        $qbByMonth = clone $qb;
        $qb->select('count(a.id)');

        $visitorStatistic = $qb->getQuery()->getSingleScalarResult();
        $dataByDate = [];
        if ($viewType != 'date'):
            $dataByDate = $qbByDate->select('DAYOFWEEK(a.viewDate) AS weekday')
                            ->addSelect('COUNT(a.id) AS total_views')
                            ->groupBy('weekday')
                            ->orderBy('weekday')
                            ->getQuery()->getResult();
        endif;

        $dataByHour = $qbByHour->select('SUBSTRING(a.viewDate, 12, 2) athour')
                        ->addSelect('COUNT(a.id) AS total_views')
                        ->groupBy('athour')
                        ->orderBy('athour')
                        ->getQuery()->getResult();
        $dataByMonth = [];
        $dataByCity = $qbByMonth->select('trim(a.city) city,a.country')
                        ->addSelect('COUNT(a.id) AS total_views')
                        ->groupBy('a.city')
                        ->orderBy('COUNT(a.id)', 'desc')
                        ->setMaxResults(30)
                        ->getQuery()->getResult();
        $dataByPage = $qbByMonth->select('a.uriTitle,a.uri,a.pathname')
                        ->addSelect('COUNT(a.id) AS total_views')
                        ->groupBy('a.pathname')
                        ->orderBy('COUNT(a.id)', 'desc')
                        ->setMaxResults(30)
                        ->getQuery()->getResult();
        $dataByDomain = $qbByMonth->select("SUBSTRING_INDEX(SUBSTRING_INDEX(a.uri, '/', 3), '/', -1) as domain")
                        ->addSelect('COUNT(a.id) AS total_views')
                        ->groupBy('domain')
                        ->getQuery()->getResult();
        $dataByBrowser = $qbByMonth->select("SUBSTRING_INDEX(SUBSTRING_INDEX(a.browser, '_', 1), ',', -1) as browser")
                        ->addSelect('COUNT(a.id) AS total_views')
                        ->groupBy('browser')
                        ->orderBy('browser')
                        ->orderBy('COUNT(a.id)', 'desc')
                        ->setMaxResults(30)
                        ->getQuery()->getResult();
        $dataByDays = [];
        if ($viewType == 'year'):
            $dataByMonth = $qbByMonth->select('SUBSTRING(a.viewDate, 6,2) bymonth')
                            ->addSelect('COUNT(a.id) AS total_views')
                            ->groupBy('bymonth')
                            ->orderBy('bymonth')
                            ->getQuery()->getResult();
        elseif ($viewType == 'month'):
            $dataByDays = $qbByDate->select('SUBSTRING(a.viewDate, 1,10) byday')
                            ->addSelect('COUNT(a.id) AS total_views')
                            ->groupBy('byday')
                            ->orderBy('byday')
                            ->getQuery()->getResult();
        endif;
        $variables = [
            'visitorStatistic' => $visitorStatistic,
            'dataByDate' => $dataByDate,
            'dataByHour' => $dataByHour,
            'dataByMonth' => $dataByMonth,
            'dataByCity' => $dataByCity,
            'dataByPage' => $dataByPage,
            'dataByDomain' => $dataByDomain,
            'dataByBrowser' => $dataByBrowser,
            'viewType' => $viewType,
            'dataByDays' => $dataByDays,
            'currentQuery' => $datas,
        ];
        return $this->display($variables);
    }

    public function ordersStatisticAction() {
        $datas = $this->request->getQuery()->toArray();
        $year = (int) ($datas['year'] ?? 0);
        $month = 0;
        $date = 0;
        $viewType = 'all';
        $qb = $this->em->getRepository('AppEntity\AppOrders')->createQueryBuilder('a');
        $cacheKey = '';
        if ($year):

            $month = (int) ($datas['month'] ?? 0);
            $date = (int) ($datas['date'] ?? 0);
            if ($month && $date):
                $viewType = 'date';
                if ($month < 10):
                    $month = '0' . $month;
                endif;
                if ($date < 10):
                    $date = '0' . $date;
                endif;
                $_date = "{$year}-{$month}-{$date}";
                $cacheKey = "{$viewType}-{$_date}";
                $qb->where('SUBSTRING(a.created, 1, 10) = :created')->setParameter('created', $_date);
            elseif ($month):
                if ($month < 10):
                    $month = '0' . $month;
                endif;
                $viewType = 'month';
                $_date = "{$year}-{$month}";
                $cacheKey = "{$viewType}-{$_date}";
                $qb->where('SUBSTRING(a.created, 1, 7) = :created')->setParameter('created', "{$year}-{$month}");
            else:
                $viewType = 'year';
                $_date = "{$year}";
                $cacheKey = "{$viewType}-{$_date}";
                $qb->where('SUBSTRING(a.created, 1, 4) = ' . $year);
            endif;
        endif;
        $qbByDate = clone $qb;
        $qbByMonth = clone $qb;
        $total_orders = $qb
                ->select('SUM(CASE WHEN a.status IN (8,9,10) THEN 1 ELSE 0 END) AS success')
                ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN 1 ELSE 0 END) AS pending')
                ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN 1 ELSE 0 END) AS spam')
                ->addSelect('count(a.id) total')
                ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS successSale')
                ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS pendingSale')
                ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS spamSale')
                ->addSelect('SUM(a.total - a.discount - a.customDiscount) totalSale')
                ->getQuery()
                ->useQueryCache(true)
                ->useResultCache(true, 3600, 'total-orders-statistic-' . $cacheKey)
                ->getOneOrNullResult();
        $dataByDate = [];
        $dataByDays = [];
        $dataByMonth = [];
        $dataByYear = [];
        if ($viewType != 'date'):
            $dataByDate = $qbByDate->select('DAYOFWEEK(a.created) AS weekday')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN 1 ELSE 0 END) AS success')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN 1 ELSE 0 END) AS pending')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN 1 ELSE 0 END) AS spam')
                            ->addSelect('count(a.id) total')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS successSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS pendingSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS spamSale')
                            ->addSelect('SUM(a.total - a.discount - a.customDiscount) totalSale')
                            ->groupBy('weekday')
                            ->orderBy('weekday')
                            ->getQuery()->getResult();
        endif;
        if ($viewType == 'all'):
            $dataByYear = $qbByMonth->select('SUBSTRING(a.created, 1,4) byyear')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN 1 ELSE 0 END) AS success')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN 1 ELSE 0 END) AS pending')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN 1 ELSE 0 END) AS spam')
                            ->addSelect('count(a.id) total')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS successSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS pendingSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS spamSale')
                            ->addSelect('SUM(a.total - a.discount - a.customDiscount) totalSale')
                            ->groupBy('byyear')
                            ->orderBy('byyear')
                            ->getQuery()->getResult();
        elseif ($viewType == 'year'):
            $dataByMonth = $qbByMonth->select('SUBSTRING(a.created, 6,2) bymonth')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN 1 ELSE 0 END) AS success')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN 1 ELSE 0 END) AS pending')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN 1 ELSE 0 END) AS spam')
                            ->addSelect('count(a.id) total')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS successSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS pendingSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS spamSale')
                            ->addSelect('SUM(a.total - a.discount - a.customDiscount) totalSale')
                            ->groupBy('bymonth')
                            ->orderBy('bymonth')
                            ->getQuery()->getResult();
        elseif ($viewType == 'month'):
            $dataByDays = $qbByDate->select('SUBSTRING(a.created, 1,10) byday')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN 1 ELSE 0 END) AS success')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN 1 ELSE 0 END) AS pending')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN 1 ELSE 0 END) AS spam')
                            ->addSelect('count(a.id) total')
                            ->addSelect('SUM(CASE WHEN a.status IN (8,9,10) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS successSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (0,1,3,4,5,6,7) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS pendingSale')
                            ->addSelect('SUM(CASE WHEN a.status IN (11,12) THEN (a.total - a.discount - a.customDiscount) ELSE 0 END) AS spamSale')
                            ->addSelect('SUM(a.total - a.discount - a.customDiscount) totalSale')
                            ->groupBy('byday')
                            ->orderBy('byday')
                            ->getQuery()->getResult();
        endif;
        $variables = [
            'totalOrders' => $total_orders,
            'dataByDate' => $dataByDate,
            'dataByDays' => $dataByDays,
            'dataByMonth' => $dataByMonth,
            'dataByYear' => $dataByYear,
            'currentQuery' => $datas
        ];
        return $this->display($variables);
    }

    public function importPostAction() {

        $user = $this->identity();
        if (!$user):
            return $this->redirect()->toRoute('home/login');
        endif;

        if ($this->request->isPost()):
            $wordpress = new \AppKernel\Plugin\ImportData\Wordpress($this->em, $this->config);
            $response = $wordpress->importPost();
            $status = $response['status'] ?? 'error';
            $msg = $response['msg'] ?? 'Have error when uploading. Please submit again';
            if ($status == 'success'):
                $this->flashMessenger()->addSuccessMessage($msg);
            else:
                $this->flashMessenger()->addErrorMessage($msg);
            endif;
            return $this->redirect()->toRoute('home/import-post');
        endif;
        $variables = [
            'settings' => $this->config['settings']
        ];
        return $this->display($variables);
    }
}
