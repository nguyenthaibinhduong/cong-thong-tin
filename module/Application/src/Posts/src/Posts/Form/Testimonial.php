<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class Testimonial extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
//        $languages = [];
//        $settings = $config['settings'];
//        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
//            foreach ($config['translator']['languages'] as $k => $lang):
//                $languages[$k] = $lang['title'];
//            endforeach;
//        endif;
        // we want to ignore the name passed
        parent::__construct($em, $item, $config);
        $this->add(array(
            'name' => 'id',
            'type' => 'Hidden',
        ))->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Họ và tên',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-6',
                'placeholder' => 'Họ và tên'
            )
        ))->add(array(
            'name' => 'position',
            'type' => 'Text',
            'options' => array(
                'label' => 'Chức vụ - Công ty',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-6',
                'placeholder' => 'Chức vụ'
            )
        ))->add(array(
            'name' => 'content',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Nội dung đánh giá',
            ),
            'attributes' => array(
                'class' => 'form-control editor',
                'id' => 'editor1',
                'data-class' => 'col-xs-12 col-sm-12',
            )
        ));
       


            $this->add(array(
            'name' => 'image',
            'type' => 'File',
            'options' => array(
                'label' => 'Avatar',
            )
            , 'attributes' => array(
                //'class' => 'form-control',
                'data-class' => 'col-sm-12',
                'data-col' => 'right'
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
                'name' => 'star',
                'type' => 'Select',
                'options' => array(
                    'label' => 'Sao',
                    'value_options' => [
                        5 => '5 Sao',
                        4 => '4 Sao',
                        3 => '3 Sao',
                        2 => '2 Sao',
                        1 => '1 Sao',
                    ]
                ),
                'attributes' => array(
                    'class' => 'form-control selectpicker',
                    'data-class' => 'col-xs-12 col-sm-12',
                    'placeholder' => 'Số sao',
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
