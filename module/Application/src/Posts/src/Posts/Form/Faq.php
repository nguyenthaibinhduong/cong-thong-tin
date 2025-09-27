<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class Faq extends AbstractForm {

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
            'name' => 'question',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Câu hỏi',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-12',
                'placeholder' => 'Câu hỏi'
            )
        ))->add(array(
            'name' => 'answer',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Câu trả lời',
            ),
            'attributes' => array(
                'class' => 'form-control editor',
                'id'=>'editor1',
                'data-class' => 'col-xs-12 col-sm-12',
                'placeholder' => 'Câu trả lời'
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
