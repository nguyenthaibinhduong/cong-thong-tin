<?php

namespace Application\Menus\Form;

use AppKernel\Form\AbstractForm;

class Menus extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        $languages = [];
        $settings = $config['settings'];
        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
            foreach ($config['translator']['languages'] as $k => $lang):
                $languages[$k] = $lang['title'];
            endforeach;
        endif;
        // we want to ignore the name passed
        parent::__construct($em,$item,$config);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
         ->addElement(['name' => 'type', 'type' => 'hidden','attributes'=>['value' => 1]])
                ->addElement(['name' => 'name','options' => ['label' => 'Id (Unique)'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'alias','options' => ['label' => 'Css class'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement(['name' => 'menucontent','options' => ['label' => 'Menu Item'],'attributes' => [ 'data-realfield' => 'menuitems','data-partial' => 'partial/customfield/menuitems','data-class' => 'col-xs-12 col-sm-12']])
       
        
        ;
        if (!$item):
            $this->addElement(['name' => 'lang', 'type' => 'hidden','attributes' => ['value' => 'vi']]);
        else:
            if (count($languages) > 1):
                $this->addElement(['name' => 'lang','type' => 'Select','options' => ['label' => 'Language','value_options' => $languages],'attributes' =>['disabled' => true,'data-col' => 'right']]);
            endif;
        endif;
    }

}
