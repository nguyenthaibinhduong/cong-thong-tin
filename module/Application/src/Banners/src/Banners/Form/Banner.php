<?php

namespace Application\Banners\Form;

use AppKernel\Form\AbstractForm;

class Banner extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
//        $languages = [];
        $settings = $config['settings'];
        $statuses = $settings['bool-statuses'] ?? [];
//        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
//            foreach ($config['translator']['languages'] as $k => $lang):
//                $languages[$k] = $lang['title'];
//            endforeach;
//        endif;
        $isRoot = true;//(!$item || !($item->getTranslateOf()));
        // we want to ignore the name passed
        parent::__construct($em, $item, $config);
         $_bannerSettings = ($item) ? $item->settings : null;
        $bannerSettings = ($_bannerSettings)?json_decode($_bannerSettings, true):[];
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                ->addElement(['name' => 'settings[subtitle]', 'options' => ['label' => 'Subtitle'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-6','value'=>$bannerSettings['subtitle']??'']])
                ->addElement(['name' => 'settings[buttontitle]', 'options' => ['label' => 'Button title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-6','value'=>$bannerSettings['buttontitle']??'']])
        ;
        if ($isRoot):
            $this->addElement(['name' => 'status', 'type' => 'Select', 'options' => ['label' => 'Enable', 'value_options' => $statuses], 'attributes' => ['data-col' => 'right']])
                    ->addElement(['name' => 'position', 'type' => 'Select', 'options' => ['label' => 'Position', 'value_options' => 'getBannerPositions'], 'attributes' => ['data-col' => 'right']])
                    ->addElement(['name' => 'ordering', 'type' => 'number', 'options' => ['label' => 'Ordering'], 'attributes' => ['data-col' => 'right']])
//                    ->addElement(['name' => 'rightleft', 'type' => 'Select', 'options' => ['label' => 'Right Left', 'value_options' => [1 => 'Left to Right', 0 => 'Right to Left']], 'attributes' => ['class' => 'form-control left-to-right', 'data-col' => 'right']])
                    ;
        endif;
//        $this->addElement(['name' => 'buttonTitle', 'options' => ['label' => 'Button title/Subtitle'], 'attributes' => ['class' => 'form-control', 'data-class' => 'col-xs-12 col-sm-6', 'data-desc' => 'Ex: view more. It is position of member if this is team member']]);
        if ($isRoot):
            $this->addElement(['name' => 'url', 'type' => 'text', 'options' => ['label' => 'URL'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                    ->addElement(['name' => 'fullimage', 'type' => 'File', 'options' => ['label' => 'Picture'], 'attributes' => ['data-col' => 'right']])
                    ->addElement(['name' => 'mobileimage', 'type' => 'File', 'options' => ['label' => 'Mobile Picture'], 'attributes' => ['data-col' => 'right']]);
        endif;
        $this->addElement(['name' => 'content', 'type' => 'Textarea', 'options' => ['label' => 'Content'], 'attributes' => ['class' => 'form-control editor']]);
//        if (!$item):
//            $this->addElement(['name' => 'id', 'type' => 'hidden', 'attributes' => ['value' => 'vi']]);
//        else:
//            if (count($languages) > 1):
//                $this->addElement(['name' => 'lang', 'type' => 'Select', 'options' => ['label' => 'Language', 'value_options' => $languages], 'attributes' => ['disabled' => true, 'data-col' => 'right']]);
//            endif;
//        endif;
    }
}
