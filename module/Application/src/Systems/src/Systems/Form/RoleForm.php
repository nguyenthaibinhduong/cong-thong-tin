<?php

namespace Application\Systems\Form;

use Laminas\Form\Form;

class RoleForm extends Form {

    protected $em;

    public function __construct($em = null) {
        // we want to ignore the name passed
        $this->em = $em;
        parent::__construct('Form');
        // fix select box no required
        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'id',
            'type' => 'Hidden',
        ));

        $this->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Name',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'placeholder' => 'Name'
            )
        ));
        $this->add(array(
            'name' => 'isDefault',
            'type' => 'select',
            'options' => array(
                'label' => 'Mặc định khi đăng ký',
                'value_options'=>[
                    0=>'Không',
                    1=>'Có'
                ]
            ),
            'attributes' => array(
                'class' => 'form-control required selectpicker',
                
            )
        ));
        $this->add(array(
            'name' => 'description',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Description',
            ),
            'attributes' => array(
                'placeholder' => 'Description',
                'rows' => 5,
                'class' => 'form-control',
            )
        ));
    }

}
