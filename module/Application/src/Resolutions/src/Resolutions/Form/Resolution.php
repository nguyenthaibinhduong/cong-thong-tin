<?php

namespace Application\Resolutions\Form;

use AppKernel\Form\AbstractForm;

class Resolution extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct($em, $item, $config);
         $settings = $config['settings']?? null;
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'code', 'options' => ['label' => 'Số/ ký hiệu'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-8']])
                ->addElement(['name' => 'status','type'=>'select', 'options' => ['label' => 'Còn hiệu lực','value_options'=>$settings['bool-statuses']], 'attributes' => ['data-class' => 'col-xs-12 col-sm-4']])
                ->addElement(['name' => 'shortDesc','type'=>'textarea', 'options' => ['label' => 'Trích yếu'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                
//                ->addElement(['name' => 'created','type'=>'text', 'options' => ['label' => 'Time'], 'attributes' => ['data-col' => 'right','disabled'=>true]])
                ->addElement(['name' => 'dateOfIssue','type'=>'text', 'options' => ['label' => 'Ngày ban hành'], 'attributes' => ['data-col' => 'right',
                    'class' => 'form-control datepicker',
                        'data-changemonth' => '1',
                        'data-changeyear' => '1',
                        'placeholder' => 'dd-mm-yyyy h:i']])
                ->addElement(['name' => 'organization','type'=>'select', 'options' => ['label' => 'Organization','value_options'=>'getOrganizationsOptions','params'=>1], 'attributes' => ['data-col' => 'right']])
                ->addElement([
                        'name' => 'documentFile',
                        'type' => 'File',
                        'options' => ['label' => 'Attach document'],
                        'attributes' => [
                            'data-desc' => 'Nên sử dụng file pdf',
                            'data-col' => 'right',
                            'data-source'=>'/resolutions',
                            'data-file-type'=>'file'
                        ]
            ])
               
        ;
       
    }
}
