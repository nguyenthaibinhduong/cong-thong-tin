<?php

namespace Application\Systems\Form;

use Laminas\Form\Form;

class SecurityForm extends Form {

    public function __construct($config = []) {
        // we want to ignore the name passed
        parent::__construct('Form');
        $this->add(array(
            'name' => 'loginCaptcha',
            'type' => 'Select',
            'options' => array(
                'label' => 'Bật captcha khi đăng nhập admin',
                'value_options' => $config['settings']['bool-statuses']
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'data-class' => 'col-sm-12',
                'value' => '0'
            )
        ));
    }
}
