<?php

namespace Application\Systems\Form;

use Laminas\Form\Form;

class LanguagesForm extends Form {

    public function __construct($config = []) {
        $allLanguages = [];
        foreach ($config['translator']['languages'] as $key => $language):
            $allLanguages[$key] = $language['title'];
        endforeach;

        // we want to ignore the name passed
        parent::__construct('Form');
        $this->add(array(
            'name' => 'statusFrontend',
            'type' => 'Select',
            'options' => array(
                'label' => 'Enabled multi language on frontend',
                'value_options' => [
                    0 => 'boolNo',
                    1 => 'boolYes'
                ],
            ),
            'attributes' => array(
                'class' => 'form-control required selectpicker',
                'required' => true,
            )
        ))->add(array(
            'name' => 'statusBackend',
            'type' => 'Select',
            'options' => array(
                'label' => 'Enabled multi language on Backend',
                'value_options' => [
                    0 => 'boolNo',
                    1 => 'boolYes'
                ],
            ),
            'attributes' => array(
                'class' => 'form-control required selectpicker',
                'required' => true,
            )
        ))->add(array(
            'name' => 'frontendLanguages',
            'type' => 'Select',
            'options' => array(
                'label' => 'Frontend Languages',
                'value_options' => $allLanguages,
            ),
            'attributes' => array(
                'class' => 'form-control  selectpicker',
                'required' => true,
                'multiple' => true
            )
        ))->add(array(
            'name' => 'backendLanguages',
            'type' => 'Select',
            'options' => array(
                'label' => 'Backend Languages',
                'value_options' => $allLanguages,
            ),
            'attributes' => array(
                'class' => 'form-control  selectpicker',
                'required' => true,
                'multiple' => true
            )
        ));
    }

}
