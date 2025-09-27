<?php

namespace Application\Contact\Form;

use AppKernel\Form\AbstractForm;

class Branch extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em,$config = []) {
        // we want to ignore the name passed
        parent::__construct($em,null,$config);
        $statuses = $config['settings']['bool-statuses'];
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'email', 'options' => ['label' => 'Email'], 'attributes' => ['data-col' => 'right']])
                ->addElement(['name' => 'phone', 'options' => ['label' => 'Phone'], 'attributes' => ['data-col' => 'right']])
                ->addElement(['name' => 'status','type' => 'Select', 'options' => ['label' => 'Status','value_options' =>$statuses], 'attributes' => ['data-col' => 'right']])
                ->addElement(['name' => 'region','type' => 'Select', 'options' => ['label' => 'Khu vực','value_options' =>$config['settings']['regions']], 'attributes' => ['data-col' => 'right']])
                ->addElement(['name' => 'ordering','type' => 'number', 'options' => ['label' => 'Ordering'], 'attributes' => ['data-col' => 'right']])
                ->addElement(['name' => 'address', 'options' => ['label' => 'Address'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'gmapLink', 'options' => ['label' => 'Google Map Url'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                ->addElement(['name' => 'gmap','type' => 'Textarea', 'options' => ['label' => 'Google Map']])
                ;
    }

}
