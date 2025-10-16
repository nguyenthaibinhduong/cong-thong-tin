<?php

namespace Application\Staffs\Form;

use AppKernel\Form\AbstractForm;

class Login extends AbstractForm {

    public function __construct($settings = []) {
        // we want to ignore the name passed
        parent::__construct();
        $enableCaptcha = !!($settings['security']['loginCaptcha'] ?? false);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'name',
                    'options' => ['label' => 'Display Name']
                ])->addElement([
                    'name' => 'username',
                    'options' => ['label' => 'Username']
                ])
                ->addElement([
                    'name' => 'email',
                    'type' => 'email',
                    'options' => ['label' => 'Email']
                ])
                ->addElement([
                    'name' => 'password',
                    'type' => 'Password',
                    'options' => ['label' => 'Password'],
                    'attributes' => ['class' => 'form-control underline', 'id' => 'password', 'placeholder' => '••••••••••']
                ])
                ->addElement([
                    'name' => 'repassword',
                    'type' => 'Password',
                    'options' => ['label' => 'Confirm Password'],
                    'attributes' => ['class' => 'form-control underline', 'id' => 'repassword', 'placeholder' => '••••••••••']
        ]);
        if ($enableCaptcha):
            $this->addElement([
                'type' => 'captcha',
                'name' => 'captcha',
                'options' => ['label' => 'Captcha']
            ]);
        endif;
        $this->addElement(array(
            'name' => 'submit',
            'type' => 'Submit',
            'attributes' => [
                'class' => 'btn btn-primary',
                'value' => 'Sign Up',
            ],
        ));
    }
}
