<?php

namespace Application\Customers\Form;

use AppKernel\Form\AbstractForm;

class City extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
       $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name','options' => ['label' => 'Title'],'attributes' => ['data-class' => 'col-xs-12 col-sm-8']])
                ->addElement(['name' => 'ordering','type' => 'number','options' => ['label' => 'Ordering'],'attributes' => ['data-class' => 'col-xs-12 col-sm-4']])
               ;
        
    }

}
