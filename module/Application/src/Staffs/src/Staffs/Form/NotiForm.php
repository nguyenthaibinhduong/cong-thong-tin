<?php

namespace Application\Staffs\Form;

use AppKernel\Form\AbstractForm;

class NotiForm extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct() {
        // we want to ignore the name passed
        parent::__construct();
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'heading',
                    'options' => ['label' => 'Tiêu đề'],
                    'attributes' => [
                        'class' => 'form-control required',
                        'data-class' => 'col-sm-12',
                        'required' => true,
                        'placeholder' => 'Khoảng 10-15 từ'
                    ]
                ])
                ->addElement([
                    'name' => 'content',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Nội dung'],
                    'attributes' => [
                        'required' => true,
                        'placeholder' => 'Không quá 3 dòng'
                    ]
                ])
                ->addElement([
                    'name' => 'user',
                    'type' => 'Text',
                    'options' => ['label' => 'Id tài khoản admin'],
                    'attributes' => [
                        'data-class' => 'col-sm-12',
                        'placeholder' => '1'
                    ]
                ])
//                ->addElement([
//                    'name' => 'customer',
//                    'type' => 'Text',
//                    'options' => ['label' => 'Customer code (Ví dụ 01A)'],
//                    'attributes' => [
//                        'class' => 'form-control',
//                        'data-class' => 'col-sm-12',
//                        'placeholder' => '01A'
//                    ]
//        ])
                ;
    }
}
