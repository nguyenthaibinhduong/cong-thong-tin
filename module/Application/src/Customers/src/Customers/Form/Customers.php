<?php

namespace Application\Customers\Form;

use AppKernel\Form\AbstractForm;

class Customers extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null,$config = []) {
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
        $statuses = $config['settings']['bool-statuses']??[];
        $levels = $config['settings']['customer-levels']??[];
         $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name','options' => ['label' => 'Fullname'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'email','options' => ['label' => 'Email'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'phone','options' => ['label' => 'Phone'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6','required' => true]])
                ->addElement(['name' => 'password','type'=>'password','options' => ['label' => 'Password'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6','placeholder' => '**********']])
                ->addElement(['name' => 'gender','type'=>'radio','options' => ['label' => 'Gender','value_options'=>[ 1 => 'Nam', 2 => 'Nữ']],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'state','type'=>'Select','options' => ['label' => 'Cho phép đăng nhập','value_options'=>$statuses],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'created','type'=>'Text','options' => ['label' => 'Ngày đăng ký tài khoản'],'attributes' => ['class' => 'form-control datepicker','placeholder' => 'dd-mm-YYYY','data-changemonth' => true,'data-changeyear' => true,'data-col'=>'right']])
                ->addElement(['name' => 'address','type'=>'Text','options' => ['label' => 'Address'],'attributes' => ['data-class' => 'col-sm-12']])
                ->addElement(['name' => 'businessName','type'=>'Text','options' => ['label' => 'Tên công ty/cửa hàng'],'attributes' => ['data-class' => 'col-sm-12','data-desc'=>'Theo giấy ĐKKD']])
                ->addElement(['name' => 'avatar','type'=>'file','options' => ['label' => 'Avatar'],'attributes' => ['data-col'=>'right']])
                ->addElement(['name' => 'sellerStatus','type'=>'Select','options' => ['label' => 'Tình trạng hồ sơ bán hàng','value_options'=>$levels],'attributes' => ['data-col'=>'right','data-trigger' => 'change','onchange'=>'App.changeBlockTemplate(this)']])
//                ->addElement(['name' => 'allowSetDiscount','type'=>'Select','options' => ['label' => 'Allow custom discount amount','value_options'=>$statuses],'attributes' => ['data-col'=>'right','data-class' => 'col-sm-12 col-xs-12 col-12 showbyblocktype blocktype-1 blocktype-2 blocktype-3','data-col'=>'right']])
//                 
                ->addElement(['name' => 'about','type'=>'Textarea','options' => ['label' => 'About','value_options'=>$statuses]])
                ;
    }


}
