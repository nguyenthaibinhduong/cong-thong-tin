<?php

namespace Application\Customers\Form;

use AppKernel\Form\AbstractForm;

class Transaction extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
        $statuses = $config['settings']['status-transaction']??[];
        $types = $config['settings']['type-transaction']??[];
        $isDisabled = !!$item;
       $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'code','options' => ['label' => 'Mã giao dịch'],'attributes' => ['data-class' => 'col-xs-12 col-sm-8','readonly'=>'1','data-desc'=>'Mã sẽ được mã hoá tạo tự động']])
               
                ->addElement(['name' => 'type','type' => 'select','options' => ['label' => 'Transaction type','value_options'=>$types],'attributes' => ['data-class' => 'col-xs-12 col-sm-4','disabled'=>$isDisabled]])
                ->addElement(['name' => 'status','type' => 'select','options' => ['label' => 'Status','value_options'=>$statuses],'attributes' => ['data-col' => 'right','disabled'=>$item?->status==1]])
                ->addElement(['name' => 'created','type' => 'text','options' => ['label' => 'Created'],'attributes' => ['data-col' => 'right','disabled'=>'1']])
                ->addElement(['name' => 'wallet','type' => 'select','options' => ['label' => 'Wallet','value_options'=>'getWalletOptions'],'attributes' => ['data-class' => 'col-xs-12 col-sm-12','required'=>!$isDisabled,'disabled'=>$isDisabled]])
                ->addElement(['name' => 'amount','type' => 'number','options' => ['label' => 'Amount'],'attributes' => ['data-col' => 'right','readonly'=>$isDisabled]])
                ->addElement(['name' => 'description','type' => 'textarea','options' => ['label' => 'Description'],'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
               ;
        
    }

}
