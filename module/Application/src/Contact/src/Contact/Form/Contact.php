<?php

namespace Application\Contact\Form;

use AppKernel\Form\AbstractForm;

class Contact extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em, null, $config);
        $statuses = $config['settings']['contact-statuses'] ?? [];
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Fullname'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement([
                    'name' => 'email',
                    'options' => ['label' => 'Email'],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
                ])->addElement([
                    'name' => 'phone',
                    'options' => ['label' => 'Phone'],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
                ])
                ->addElement([
                    'name' => 'status',
                    'type' => 'Select',
                    'options' => [
                        'label' => 'Status',
                        'value_options' => $statuses
                    ],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
                ])
                ->addElement([
                    'name' => 'source',
                    'type' => 'text',
                    'options' => ['label' => 'Address']
                ])
                ->addElement([
                    'name' => 'message',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Contact Content']
        ]);
    }
}
