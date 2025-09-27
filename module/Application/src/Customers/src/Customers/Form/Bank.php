<?php

namespace Application\Customers\Form;

use AppKernel\Form\AbstractForm;

class Bank extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
       $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name','options' => ['label' => 'Name'],'attributes' => ['data-class' => 'col-xs-12 col-sm-8']])
                ->addElement(['name' => 'shortName','type' => 'text','options' => ['label' => 'Tên Rút Gọn'],'attributes' => ['data-class' => 'col-xs-12 col-sm-4']])
                ->addElement(['name' => 'bankCode','type' => 'text','options' => ['label' => 'Mã Ngân hàng'],'attributes' => ['data-col' => 'right']])
               ;
        
    }

}
