<?php

namespace Application\CustomFields\Form;

use AppKernel\Form\AbstractForm;

class CustomFieldGroup extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        $languages = [];
        $settings = $config['settings'];
        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
            foreach ($config['translator']['languages'] as $k => $lang):
                $languages[$k] = $lang['title'];
            endforeach;
        endif;
        // we want to ignore the name passed
        parent::__construct($em, $item, $config);
        $statuses = $settings['post-statuses']??[];
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'contenttype', 'type' => 'hidden','attributes' => ['value' => 'post']])
                ->addElement(['name' => 'name','options' => ['label' => 'Title'],'attributes' => ['data-class' => 'col-xs-12 col-sm-6']])
                ->addElement([
                'name' => 'pages',
                'type' => 'Select',
                'options' => ['label' => 'Page','value_options' => 'getPageOptions'],
                'attributes' => ['data-class' => 'col-xs-12 col-sm-6','multiple'=>true]
                ])
            ->addElement([
                'name' => 'status',
                'type' => 'Select',
                'options' => ['label' => 'Status', 'value_options' => $statuses],
                'attributes' => ['data-col' => 'right']
            ]) ->addElement([
                'name' => 'customfields',
                'options' =>['label' => 'Custom fields'],
                'attributes' => ['data-class' => 'col-xs-12 col-sm-12','data-partial' => 'customfield/customfields']
           ]) ->addElement([
                'name' => 'ordering',
                'type' => 'numnber',
                'options' => ['label' => 'Ordering'],
                'attributes' =>['data-col' => 'right']
            ]);
        if (!$item):
            $this->addElement(['name' => 'lang', 'type' => 'hidden','attributes' => ['value' => 'vi']]);
        else:
            if (count($languages) > 1):
                $this->addElement(['name' => 'lang','type' => 'Select','options' => ['label' => 'Language','value_options' => $languages],'attributes' =>['disabled' => true,'data-col' => 'right']]);
            endif;
        endif;
    }
    

}
