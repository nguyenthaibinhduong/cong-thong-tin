<?php

namespace Application\Medias\Form;

use AppKernel\Form\AbstractForm;

class Medias extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null,$config=[]) {
        // we want to ignore the name passed
        parent::__construct($em,null,$config);
         $this->addElement(['name' => 'id', 'type' => 'hidden'])
         ->addElement(['name' => 'type', 'type' => 'hidden','attributes'=>['value' => 1]])
                ->addElement(['name' => 'name','options' => ['label' => 'Name'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'filename','options' => ['label' => 'Tên file'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'context','options' => ['label' => 'Context'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6','readonly'=>true]])
                ->addElement(['name' => 'folder','options' => ['label' => 'Folder'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6','readonly'=>true]])
                ->addElement(['name' => 'enabled','type'=>'checkbox','options' => ['label' => 'Bật'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'image','type'=>'file','options' => ['label' => 'File'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6','data-partial' => "customfield/media"]])

        ;
        
    }
}
