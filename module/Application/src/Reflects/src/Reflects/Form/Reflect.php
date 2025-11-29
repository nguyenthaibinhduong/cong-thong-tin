<?php

namespace Application\Reflects\Form;

use AppKernel\Form\AbstractForm;

class Reflect extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct($em, $item, $config);
         $settings = $config['settings']?? null;
        $isDisabled = !!($item?->id);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-8','disabled'=>$isDisabled]])
                ->addElement(['name' => 'phone', 'options' => ['label' => 'Phone'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-4','required'=>true,'disabled'=>$isDisabled]])
                ->addElement(['name' => 'email', 'options' => ['label' => 'Email'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-4','disabled'=>$isDisabled]])
                ->addElement(['name' => 'address', 'options' => ['label' => 'Address'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-8','disabled'=>$isDisabled]])
                ->addElement(['name' => 'subject', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12','disabled'=>$isDisabled]])
                ->addElement(['name' => 'message','type'=>'textarea', 'options' => ['label' => 'Reflect Content'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12','disabled'=>$isDisabled]])
                ->addElement(['name' => 'status','type'=>'select', 'options' => ['label' => 'Status','value_options'=>$settings['reflect-statuses']], 'attributes' => ['data-col' => 'right','disabled'=>$isDisabled]])
                ->addElement(['name' => 'created','type'=>'text', 'options' => ['label' => 'Time'], 'attributes' => ['data-col' => 'right','disabled'=>true]])
                ->addElement([
                        'name' => 'documents',
                        'type' => 'File',
                        'options' => ['label' => 'Attach document'],
                        'attributes' => [
                            'data-desc' => 'Tài liệu công dân gửi',
                            'data-col' => 'right',
                            'multiple'=>true,
                            'disabled'=>$isDisabled
                        ]
            ])
               
        ;
       
    }
}
