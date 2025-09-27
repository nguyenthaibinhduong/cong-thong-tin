<?php

namespace Application\Banners\Form;

use AppKernel\Form\AbstractForm;

class Category extends AbstractForm {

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
        $templates = $settings['banner-templates'] ?? [];
        $statuses = $settings['bool-statuses'] ?? [];
        $cols = $settings['banner-col-options'] ?? [];
        $_blockconfig = ($item) ? $item->getAttr() : null;
        $blockconfig = [];
        if ($_blockconfig):
            $blockconfig = json_decode($_blockconfig, true);
        endif;
        $isRoot = true;//(!$item || !($item->getTranslateOf()));
        // we want to ignore the name passed
        parent::__construct($em, $item, $config);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'contenttype', 'type' => 'hidden', 'attributes' => ['value' => 'banner']])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
        ;
        if ($isRoot):
            $this->addElement([
                'name' => 'alias',
                'type' => 'select',
                'options' => ['label' => 'Template', 'value_options' => $templates],
                'attributes' => ['data-trigger' => 'change', 'data-class' => 'col-xs-12 col-sm-12', 'onchange' => 'App.changeBlockTemplate(this)']
            ])->addElement([
                'name' => 'status',
                'type' => 'Select',
                'options' => [
                    'label' => 'Enable',
                    'value_options' => $statuses
                ],
                'attributes' => ['data-col' => 'right']
            ])->addElement(['name' => 'ordering', 'type' => 'number', 'options' => ['label' => 'Ordering'], 'attributes' => ['data-col' => 'right']]);
        endif;
        $this->addElement([
            'name' => 'attr[cols]',
            'type' => 'Select',
            'options' => [
                'label' => 'Số banner 1 dòng',
                'value_options' => $cols
            ],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-cols',
                'data-desc' => 'Mỗi hàng sẽ có số cột tương ứng',
                'value' => (int) ($blockconfig['cols'] ?? 3)
            ]
        ])->addElement([
            'name' => 'attr[showTitle]',
            'type' => 'Select',
            'options' => [
                'label' => 'Hiển thị tiêu đề',
                'value_options' => $statuses
            ],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-cols',
                'data-desc' => 'Hiển thị tiêu đề của vị trí',
                'value' => (int) ($blockconfig['showTitle'] ?? 0)
            ]
        ])->addElement([
            'name' => 'attr[showBannerTitle]',
            'type' => 'Select',
            'options' => [
                'label' => 'Hiển thị tiêu đề banner',
                'value_options' => $statuses
            ],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-cols',
                'data-desc' => 'Hiển thị tiêu đề của banner',
                'value' => (int) ($blockconfig['showTitle'] ?? 0)
            ]
        ])->addElement([
            'name' => 'attr[bannerClass]',
            'options' => ['label' => 'Css class cho banner'],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-cols',
                'placeholder' => 'img-fluid img-responsive',
                'data-desc' => 'Css class cho banner',
                'value' => trim($blockconfig['bannerClass'] ?? '')
            ]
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
