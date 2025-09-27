<?php

namespace Api\V1\Dashboard;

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
        $this->setLocale('alang');
        $this->currentPathModule = __DIR__;
        $this->baseModel = new \Laminas\View\Model\JsonModel();
    }
}