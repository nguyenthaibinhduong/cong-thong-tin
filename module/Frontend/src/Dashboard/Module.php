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
        $this->setLocale('flang');
        $this->initAcl();
        $this->currentPathModule = __DIR__;
    }
}