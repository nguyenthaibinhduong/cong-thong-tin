<?php

namespace Application\Reflects\Form;

use AppKernel\Form\AbstractForm;

class ReflectReply extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct($em, $item, $config);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'organization','type'=>'select', 'options' => ['label' => 'Organization','value_options'=>'getOrganizationsOptions','params'=>0], 'attributes' => ['data-col' => 'right']])
                ->addElement(['name' => 'message','type'=>'textarea', 'options' => ['label' => 'Reply Content'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                ->addElement([
                        'name' => 'images',
                        'type' => 'File',
                        'options' => ['label' => 'Attach document'],
                        'attributes' => [
                            'data-desc' => 'Tài liệu trả lời',
                            'data-col' => 'right',
                            'multiple'=>true
                        ]
            ])
               
        ;
       
    }
}
