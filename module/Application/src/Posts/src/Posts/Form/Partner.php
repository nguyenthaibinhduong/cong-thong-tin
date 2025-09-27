<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class Partner extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        
        // we want to ignore the name passed
        parent::__construct($em, $item, $config);
        $this->add(array(
            'name' => 'id',
            'type' => 'Hidden',
        ))->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Tên đối tác',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-6',
                'placeholder' => 'Tên đối tác'
            )
        ))->add(array(
            'name' => 'homepage',
            'type' => 'Text',
            'options' => array(
                'label' => 'Trang chủ',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-6',
                'placeholder' => 'Trang chủ'
            )
        ))->add(array(
                'name' => 'image',
                'type' => 'File',
                'options' => array(
                    'label' => 'Logo',
                )
                , 'attributes' => array(
                    //'class' => 'form-control',
                    'data-class' => 'col-sm-12',
                    'data-col' => 'right'
                )
        ));
        
       


            $this->add(array(
                'name' => 'status',
                'type' => 'Select',
                'options' => array(
                    'label' => 'Status',
                    'value_options' => [
                        1 => 'Publish',
                        0 => 'UnPublish'
                    ]
                ),
                'attributes' => array(
                    'class' => 'form-control selectpicker',
                    'data-class' => 'col-xs-12 col-sm-12',
                    'placeholder' => 'Status',
                    'data-live-search' => '1',
                    'data-size' => 8,
                    'data-col' => 'right'
                )
            ))->add(array(
                'name' => 'ordering',
                'type' => 'Text',
                'options' => array(
                    'label' => 'Ordering',
                ),
                'attributes' => array(
                    'class' => 'form-control',
                    'data-class' => 'col-xs-12 col-sm-12',
                    'placeholder' => 'Ordering',
                    'data-col' => 'right'
                )
            ));
    }
}
