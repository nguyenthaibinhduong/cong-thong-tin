<?php

namespace Application\Staffs\Form;

use AppKernel\Form\AbstractForm;

class ChangePassword extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct() {
        parent::__construct();
        $this->setAttribute('class', 'change-password');
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'password',
                    'type' => 'Password',
                    'options' => ['label' => 'Mật khẩu ( Ít nhất 6 ký tự )'],
                    'attributes' => [
                        'data-class' => 'col-xs-12 col-sm-12',
                        'required' => true,
                        'placeholder' => '**********'
                    ]
                        ]
                )->add([
            'name' => 'repassword',
            'type' => 'Password',
            'options' => ['label' => 'Nhập lại mật khẩu'],
            'attributes' => [
                'class' => 'form-control required',
                'data-class' => 'col-sm-12',
                'required' => true,
                'placeholder' => '**********'
            ]
        ]);
    }
}
