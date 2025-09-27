<?php

namespace Application\Customers\Form;

use AppKernel\Form\AbstractForm;

class BankAccount extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
       $this->addElement(['name' => 'id', 'type' => 'hidden'])
               ->addElement(['name' => 'owner','type' => 'select','options' => ['label' => 'Khách hàng','value_options'=>'getCustomerOptions'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
               ->addElement(['name' => 'bank','type' => 'select','options' => ['label' => 'Ngân hàng','value_options'=>'getBankOptions'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'accountName','options' => ['label' => 'Tên tài khoản'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'accountNumber','type' => 'text','options' => ['label' => 'Số tài khoản'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'isDefault','type' => 'select','options' => ['label' => 'Mặc định','value_options'=>$config['settings']['bool-statuses']],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                
               ;
        
    }

}
