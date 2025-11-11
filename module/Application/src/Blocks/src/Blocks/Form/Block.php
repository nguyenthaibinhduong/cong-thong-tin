<?php

namespace Application\Blocks\Form;

use AppKernel\Form\AbstractForm;

class Block extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        $this->em = $em;
//        $this->cateid = 0;
        $_blockconfig = ($item) ? $item->getConfig() : null;
        $blockconfig = [];
        if ($_blockconfig) :
            $blockconfig = json_decode($_blockconfig, true);
        endif;
//        $languages = [];
        $settings = $config['settings'];
        $statuses = $settings['bool-statuses'] ?? [];
        $templates = $settings['block-templates'] ?? [];
        parent::__construct($em, $item, $config);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12','data-desc'=>'Tiêu đề sẽ không hiển thị ngoài frontend']])
                ->addElement([
                    'name' => 'blockTemplate',
                    'type' => 'Select',
                    'options' => ['label' => 'Template', 'value_options' => $templates],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-12', 'data-trigger' => 'change', 'onchange' => 'App.changeBlockTemplate(this)']
                ])
        ;
        $this->addElement([
            'name' => 'status',
            'type' => 'Select',
            'options' => ['label' => 'Status', 'value_options' => $statuses],
            'attributes' => ['data-col' => 'right']
        
        
        ]);
        $this->addElement([
            'name' => 'content',
            'type' => 'Textarea',
            'options' => ['label' => 'Content'],
            'attributes' => ['class' => 'form-control editor','data-class'=>'showbyblocktype']
        ]);
        $this->addElement([
            'name' => 'config[categories]',
            'type' => 'select',
            'options' => ['label' => 'Chọn danh mục','value_options'=>'getPostCategoriesOptions'],
            'attributes' => [ 'class' => 'form-control selectpicker','data-class'=>'showbyblocktype blocktype-top-categories blocktype-post-newest','multiple'=>true,'value'=>$blockconfig['categories']??[]]
        ]);
        $this->addElement([
            'name' => 'config[youtube-categories]',
            'type' => 'select',
            'options' => ['label' => 'Chọn danh mục','value_options'=>'getYoutubeCategoriesOptions'],
            'attributes' => [ 'class' => 'form-control selectpicker','data-class'=>'showbyblocktype blocktype-youtube-feed','multiple'=>true,'value'=>$blockconfig['youtube-categories']??[]]
        ]);
        $this->addElement([
            'name' => 'config[rss-categories]',
            'type' => 'select',
            'options' => ['label' => 'Chọn danh mục','value_options'=>'getRssCategoriesOptions'],
            'attributes' => [ 'class' => 'form-control selectpicker','data-class'=>'showbyblocktype blocktype-cat-feeds-style-1 blocktype-cat-feeds-style-2','value'=>$blockconfig['rss-categories']??0]
        ]);
        $this->addElement([
            'name' => 'config[banner-position]',
            'type' => 'select',
            'options' => ['label' => 'Chọn vị trí banner','value_options'=>'getBannerPositions'],
            'attributes' => [ 'class' => 'form-control selectpicker','data-class'=>'showbyblocktype blocktype-documents','value'=>$blockconfig['banner-position']??0]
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
