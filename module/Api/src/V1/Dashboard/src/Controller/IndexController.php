<?php

namespace Api\V1\Dashboard\Controller;

use AppKernel\Controller\AbstractRestfulJsonController;

class IndexController extends AbstractRestfulJsonController {

    // using traits to define some interface's methods which was required by ElasticSearchAwareInterface
    // cai nay hay nha em Bai. khong can fai viet lai interface's method right here em nha.

    use \AppKernel\Traits\Utils,
        \AppKernel\Traits\UsersAwareTrait,
        \AppKernel\Traits\ViewAwareTrait;

    protected $container;  // using Dependency Injection
    protected $em;  // using Dependency Injection
    protected $config;  // using Dependency Injection
    protected $translator;  // using Dependency Injection
    protected $cacheEnable;  
    protected $cacheTime;  

    public function __construct($em, $translator, $config,$container=null) {
        
        $this->em = $em;
        $this->translator = $translator;
        $this->config = $config;
        $this->container = $container;
        
       $this->cacheEnable = (bool) ($this->config['settings']['general']['cacheenable']??false);
        $this->cacheTime = (int) ($this->config['settings']['general']['cachetime']??0);
    }

    /**
     * @SWG\Swagger(
     *     schemes={"http","https"},
     *     host="itimer.net",
     *     basePath="/",
     *     @SWG\Info(
     *         version="1.0.0",
     *         title="Itimer Api",
     *         description="Api dùng trên itimer, phát triển bởi minasoft team",
     *         termsOfService="",
     *         @SWG\Contact(
     *             email="bainguyendeveloper@gmail.com"
     *         ),
     *         @SWG\License(
     *             name="Private License",
     *             url="https://minasoft.vn"
     *         )
     *     ),
     *     @SWG\ExternalDocumentation(
     *         description="Xem chi tiết trên",
     *         url="https://minasoft.vn"
     *     )
     * )
     * @SWG\Definition(
     *         definition="resp",
     *         type="object",
     *          @SWG\Property(
     *             property="code",
     *             type="integer",
     *             format="int32"
     *          ),
     *          @SWG\Property(
     *             property="msg",
     *             type="string"
     *          )
     *     )
     */
    public function indexAction() {
        return $this->display(['msg' => 'Connect success']);
    }

    public function homeAction() {
        $data = $this->getRequestDatas();
        return $this->display(['data' => $data, 'file' => $_FILES]);
    }

}
