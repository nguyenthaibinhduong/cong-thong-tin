<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class FastLink extends AbstractForm {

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
            'name' => 'title',
            'type' => 'Text',
            'options' => array(
                'label' => 'Tên liên kết',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-12',
                'placeholder' => 'Tên liên kết'
            )
        ))->add(array(
            'name' => 'url',
            'type' => 'Text',
            'options' => array(
                'label' => 'Url/ Link',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-12',
                'placeholder' => 'https://'
            )
        ))->add(array(
                'name' => 'image',
                'type' => 'File',
                'options' => array(
                    'label' => 'Logo/Icon',
                )
                , 'attributes' => array(
                    //'class' => 'form-control',
                    'data-class' => 'col-sm-12',
                    'data-col' => 'right'
                )
        ));
        
       


            $this->add(array(
                'name' => 'type',
                'type' => 'Select',
                'options' => array(
                    'label' => 'Type',
                    'value_options' => [
                        1 => 'Document',
                        0 => 'Other'
                    ]
                ),
                'attributes' => array(
                    'class' => 'form-control selectpicker',
                    'data-class' => 'col-xs-12 col-sm-12',
                    'placeholder' => 'Status',
                    'data-live-search' => '1',
                    'data-size' => 8,
                    'data-col' => 'right',
                    'value'=>0
                )
            ))->add(array(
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
