<?php

namespace Application\Customers\Form;

use AppKernel\Form\AbstractForm;

class District extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name','options' => ['label' => 'Title'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'city','type' => 'Select','options' => ['label' => 'City','value_options'=>'getCitiesOptions'],'attributes' => ['required'=>1,'data-class' => 'col-xs-12 col-sm-6']])
                ;
        
    }
     
}
