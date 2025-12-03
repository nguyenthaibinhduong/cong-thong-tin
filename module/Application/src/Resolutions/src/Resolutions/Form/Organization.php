<?php

namespace Application\Resolutions\Form;

use AppKernel\Form\AbstractForm;

class Organization extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct($em, $item, $config);
//         $_bannerSettings = ($item) ? $item->settings : null;
//        $bannerSettings = ($_bannerSettings)?json_decode($_bannerSettings, true):[];
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'type', 'type' => 'hidden','attributes' =>['value'=>1]])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Organization Name'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
               
        ;
       
    }
}
