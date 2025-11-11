<?php

namespace Application\Blocks\Form;

use AppKernel\Form\AbstractForm;

class Widget extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed

//        $languages = [];
        $settings = $config['settings'];
//        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
//            foreach ($config['translator']['languages'] as $k => $lang):
//                $languages[$k] = $lang['title'];
//            endforeach;
//        endif;
        parent::__construct($em, $item, $config);

        $widgetTypes = $settings['widget-type'] ?? [];
        $statuses = $settings['post-statuses'] ?? [];

        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                ->addElement([
                    'name' => 'status',
                    'type' => 'Select',
                    'options' => ['label' => 'Status', 'value_options' => $statuses],
                    'attributes' => ['data-col' => 'right']
                ])
                ->addElement([
                    'name' => 'type',
                    'type' => 'Select',
                    'options' => ['label' => 'Loại widget', 'value_options' => $widgetTypes],
                    'attributes' => ['data-col' => 'right']
                ])
                ->addElement([
                    'name' => 'ordering',
                    'type' => 'number',
                    'options' => ['label' => 'Ordering'],
                    'attributes' => ['data-col' => 'right', 'value' => 0]
                ])
                ->addElement([
                    'name' => 'content',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Content'],
                    'attributes' => ['class' => 'form-control editor']
        ]);

//        if (!$item):
//            $this->addElement(['name' => 'lang', 'type' => 'hidden', 'attributes' => ['value' => 'vi']]);
//        else:
//            if (count($languages) > 1):
//                $this->addElement(['name' => 'lang', 'type' => 'Select', 'options' => ['label' => 'Language', 'value_options' => $languages], 'attributes' => ['disabled' => true, 'data-col' => 'right']]);
//            endif;
//        endif;
    }
}
