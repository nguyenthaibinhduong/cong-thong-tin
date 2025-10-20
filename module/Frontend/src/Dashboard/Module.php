<?php

/**
 * @see https://framework.zend.com/manual/2.0/en/modules/zend.view.quick-start.html
 */

namespace Frontend\Dashboard;

use AppKernel\Module\AbstractModule;

class Module extends AbstractModule {

    /**
     * 1. getConfig()
     * 2. getAutoloaderConfig() [nếu dùng]
     * 3. getServiceConfig()
     * 4. getControllerConfig() / getControllerPluginConfig()
     * 5. getViewHelperConfig()
     * 6. onBootstrap(MvcEvent $e)
     */
    public $currentPathModule;

    public function __construct() {
        $this->currentPathModule = __DIR__;
    }

    public function onBootstrap($event) {
        parent::onBootstrap($event);
        $this->setLocale('vi');
//        $this->initAcl();
        $config = $this->sm->get('config');

        
        $general = $config['settings']['general' . CURRENT_SYSTEM] ?? $config['settings']['general'] ?? [];
        if ($general['cacheenable']):
            $listener = $this->sm->get(\AppKernel\Listeners\StaticCacheListener::class);
            $listener->attach($this->eventManager);
            $this->eventManager->attach(\Laminas\Mvc\MvcEvent::EVENT_ROUTE, [$this, 'checkCache'], 10000);
        endif;
        $sitemode = (int) ($general['sitemode'] ?? 1);
        $mainColor = ($sitemode == 1) ? 'blue' : 'gray';
        defined("MAINCOLOR") || define("MAINCOLOR", $mainColor);
        defined("SITEMODE") || define("SITEMODE", $sitemode);
        $this->currentPathModule = __DIR__;
    }

    public function checkCache(\Laminas\Mvc\MvcEvent $e) {
        $request = $e->getRequest();
        if (!$request instanceof \Laminas\Http\Request) {
            return;
        }
        $path = $request->getUri()->getPath();
        $cacheFile = realpath(PATH_ROOT . '/cache' . $path);
        if (is_dir($cacheFile)) {
            $cacheFile .= '/index.html';
        }

        if (file_exists($cacheFile)) {
            // Thời gian hết hạn (ví dụ 30 phút)
            $expireSeconds = 15 * 60;
            // Nếu file còn hạn
            if (time() - filemtime($cacheFile) < $expireSeconds):
                $response = $e->getResponse();
                $response->setContent(file_get_contents($cacheFile));
                $e->stopPropagation(true); // dừng toàn bộ xử lý MVC
                return $response;
            endif;
            // Hết hạn -> xóa để tạo lại
            unlink($cacheFile);
        }
    }
}
