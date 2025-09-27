<?php

namespace Application\Staffs\Form;

use AppKernel\Form\AbstractForm;

class Profile extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null) {
        // we want to ignore the name passed
        parent::__construct($em);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'name',
                    'options' => ['label' => 'Fullname'],
                    'attributes' => [
                        'data-class' => 'col-sm-4',
                    ]
                ])
                ->addElement([
                    'name' => 'username',
                    'options' => ['label' => 'Username'],
                    'attributes' => [
                        'data-class' => 'col-sm-4',
                        'readonly' => 1,
                    ]
                ])
                ->addElement([
                    'name' => 'email',
                    'type' => 'Email',
                    'options' => ['label' => 'Email'],
                    'attributes' => [
                        'data-class' => 'col-sm-4',
                    ]
                ])
                ->addElement([
                    'name' => 'birthday',
                    'type' => 'Text',
                    'options' => ['label' => 'Ngày sinh'],
                    'attributes' => [
                        'data-class' => 'col-sm-4',
                        'class' => 'form-control datepicker',
                        'placeholder' => 'dd-mm-YYYY',
                        'data-changemonth' => true,
                        'data-changeyear' => true
                    ]
                ])
                ->addElement([
                    'name' => 'gender',
                    'type' => 'Select',
                    'options' => array(
                        'label' => 'Giới tính',
                        'value_options' => array(
                            1 => 'Nam',
                            2 => 'Nữ'
                        ),
                        'empty_option' => '--- Vui lòng chọn ---'
                    ),
                    'attributes' => array(
                        'class' => 'form-control  selectpicker',
                        'data-class' => 'col-sm-4',
                    )
                ])
                ->addElement([
                    'name' => 'phone',
                    'type' => 'Text',
                    'options' => ['label' => 'Điện thoại'],
                    'attributes' => [
                        'class' => 'form-control',
                        'placeholder' => 'Điện thoại',
                        'data-class' => 'col-sm-4',
                    ]
                ])
                ->addElement([
                    'name' => 'address',
                    'options' => ['label' => 'Address']
                ])
                ->addElement([
                    'name' => 'avatar',
                    'type' => 'File',
                    'options' => ['label' => 'Avatar'],
                    'attributes' => [
                        'data-col' => 'right',
                        'file-type'=>'image'
                    ]
                ])
                ->addElement([
                    'name' => 'about',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Giới thiệu bản thân']
        ]);
    }
}
