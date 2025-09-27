<?php

namespace Application\Staffs\Form;

use AppKernel\Form\AbstractForm;

class Staff extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $config = []) {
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
                        'required' => 1,
                    ]
                ])
                ->addElement([
                    'name' => 'password',
                    'type' => 'Password',
                    'options' => ['label' => 'Password'],
                    'attributes' => ['placeholder' => '**********', 'data-class' => 'col-sm-4']
                ])
                ->addElement([
                    'name' => 'email',
                    'type' => 'Email',
                    'options' => ['label' => 'Email'],
                    'attributes' => [
                        'class' => 'form-control',
                        'placeholder' => 'Email',
                         'data-class' => 'col-sm-4',
                    ]
                ])
                ->addElement([
                    'name' => 'birthday',
                    'type' => 'Text',
                    'options' => ['label' => 'Ngày sinh'],
                    'attributes' => [
                        'class' => 'form-control datepicker',
                        'placeholder' => 'dd-mm-YYYY',
                        'data-changemonth' => true,
                        'data-changeyear' => true,
                         'data-class' => 'col-sm-4',
                    ]
                ])
                ->addElement([
                    'name' => 'created',
                    'type' => 'Text',
                    'options' => ['label' => 'Ngày đăng ký'],
                    'attributes' => array(
                        'class' => 'form-control datepicker',
                        'placeholder' => 'dd-mm-YYYY',
                        'data-changemonth' => true,
                        'data-changeyear' => true,
                         'data-class' => 'col-sm-4',
                    )
                ])
                ->addElement([
                    'name' => 'state',
                    'type' => 'Select',
                    'options' => [
                        'label' => 'State',
                        'value_options' => $config['settings']['bool-statuses']
                    ],
                    'attributes' => [
                        'data-col' => 'right'
                    ]
                ])
                ->addElement([
                    'name' => 'gender',
                    'type' => 'radio',
                    'options' => [
                        'label' => 'Giới tính',
                        'value_options' => [
                            1 => 'Nam',
                            2 => 'Nữ'
                        ]
                    ],
                    'attributes' => [
                        'data-col' => 'right',
                    ]
                ])
                ->addElement([
                    'name' => 'address',
                    'type' => 'Text',
                    'options' => ['label' => 'Địa chỉ'],
                    'attributes' => [
                        'class' => 'form-control',
                        'data-class' => 'col-sm-8',
                    ]
                ])
                ->addElement([
                    'name' => 'phone',
                    'type' => 'Text',
                    'options' => ['label' => 'Phone']
                    , 'attributes' => [
                        'data-class' => 'col-sm-4'
                    ]
                ])
                ->addElement([
                    'name' => 'roles',
                    'type' => 'Select',
                    'options' => [
                        'label' => 'Quyền hạn',
                        'value_options' => 'getRoleOptions',
                    ],
                    'attributes' => [
                          'data-col' => 'right',
                    ]
                ])
                ->addElement([
                    'name' => 'avatar',
                    'type' => 'File',
                    'options' => ['label' => 'Avatar'],
                    'attributes' => [
                        'data-col' => 'right'
                    ]
                ])
                ->addElement([
                    'name' => 'about',
                    'type' => 'Textarea',
                    'options' => ['label' => 'About']
        ]);
    }
}
