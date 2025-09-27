<?php

namespace Application\Systems\Form;

use Laminas\Form\Form;

class ProductsForm extends Form {

    public function __construct() {
        // we want to ignore the name passed
        parent::__construct('Form');
        $this->add(array(
            'name' => 'webapp',
            'type' => 'Select',
            'options' => array(
                'label' => 'Backend',
                'value_options' => [
                    'default' => 'Mặc định',
                    'dashlite' => 'Dash Lite (v2.2.0)'
                ],
            ),
            'attributes' => array(
                'class' => 'form-control required selectpicker',
            )
        ))->add(array(
            'name' => 'frontend',
            'type' => 'Select',
            'options' => array(
                'label' => 'Frontend',
                'value_options' => [
                    'default' => 'Mặc định',
                ],
            ),
            'attributes' => array(
                'class' => 'form-control required selectpicker',
            )
        ));
    }

}
