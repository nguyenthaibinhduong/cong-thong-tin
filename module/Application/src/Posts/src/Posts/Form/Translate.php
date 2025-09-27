<?php

namespace Application\Posts\Form;

use Laminas\Form\Form;

class Translate extends Form {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $createdBy = null, $languages) {
        $this->createdBy = $createdBy;
        $this->em = $em;
        parent::__construct('Form');
        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'id',
            'type' => 'Hidden',
        ))->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Title',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-12',
                'placeholder' => 'Title',
                'data-col' => 'left'
            )
        ))->add(array(
            'name' => 'language',
            'type' => 'Select',
            'options' => array(
                'label' => 'Language',
                'value_options' => $languages
            ),
            'attributes' => array(
                'class' => 'form-control selectpicker',
                'data-class' => 'col-xs-12 col-sm-12',
                'data-desc' => 'Choose language',
                'data-col' => 'right'
            )
//                ))->add(array(
//                    'name' => 'status',
//                    'type' => 'Select',
//                    'options' => array(
//                        'label' => 'Status',
//                        'value_options' => [
//                            1 => 'Publish',
//                            0 => 'UnPublish',
//                        ]
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control selectpicker',
//                        'data-class' => 'col-xs-12 col-sm-12',
//                        'data-col' => 'right'
//                    )
        ))->add(array(
            'name' => 'excerpt',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Excerption',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12 col-sm-12',
                'placeholder' => '',
                'rows' => 3,
                'data-desc' => 'Excerption will be displayed on list page',
                'data-col' => 'left'
            )
        ))->add(array(
            'name' => 'content',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Content',
            ),
            'attributes' => array(
                'class' => 'form-control editor',
                'id' => 'editor1',
                'data-class' => 'col-xs-12 col-sm-12',
                'data-col' => 'left',
                'rows' => 10,
                'placeholder' => 'Content'
            )
//                ))->add(array(
//                    'name' => 'views',
//                    'type' => 'Text',
//                    'options' => array(
//                        'label' => 'Views',
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control',
//                        'data-class' => 'col-xs-12 col-sm-6',
//                        'placeholder' => '0',
////                        'data-desc' => 'Chỉ nhập số nguyên dương',
//                        'data-col' => 'right'
//                    )
//                ))->add(array(
//                    'name' => 'ordering',
//                    'type' => 'Text',
//                    'options' => array(
//                        'label' => 'Ordering',
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control',
//                        'data-class' => 'col-xs-12 col-sm-6',
//                        'placeholder' => '0',
////                        'data-desc' => 'Chỉ nhập số nguyên dương, số lớn sẽ hiển thị trước',
//                        'data-col' => 'right'
//                    )
        ))
//                ->add(array(
//                    'name' => 'seopreview',
//                    'type' => 'Textarea',
//                    'options' => array(
//                        'label' => 'Snippet Preview',
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control',
//                        'data-class' => 'col-xs-12 col-sm-12',
//                        'data-seo-type' => 'blogs',
//                        'data-partial' => "customfield/seopreview",
//                        'data-col' => 'left'
//                    ))
//                )
//                ->add(array(
//                    'name' => 'Readability',
//                    'type' => 'Textarea',
//                    'options' => array(
//                        'label' => 'Readability',
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control',
//                        'data-class' => 'col-xs-12 col-sm-12',
//                        'data-seo-type' => 'blogs',
//                        'data-partial' => "customfield/readability",
//                        'data-col' => 'left'
//                    ))
        ;
    }

}
