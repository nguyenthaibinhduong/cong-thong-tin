<?php

namespace Application\CustomFields;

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
}