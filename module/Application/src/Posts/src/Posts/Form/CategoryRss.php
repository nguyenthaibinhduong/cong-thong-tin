<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class CategoryRss extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $category = null, $config = []) {
        parent::__construct($em, $category, $config);
//        $languages = [];
        $_blockconfig = ($category) ? $category->getAttr() : null;
        $blockconfig = [];
        if ($_blockconfig):
            $blockconfig = json_decode($_blockconfig, true);
        endif;
        $settings = $config['settings'];
        $statuses = $settings['postcategory-statuses']??[];
//        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
//            foreach ($config['translator']['languages'] as $k => $lang):
//                $languages[$k] = $lang['title'];
//            endforeach;
//        endif;
        $isRoot = true;//(!$category || !($category->getTranslateOf()));
        $cateId = $category?->id;
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'contenttype', 'type' => 'hidden','attributes' => ['value' => 'feed']])
                ->addElement(['name' => 'name','options' => ['label' => 'Title'],'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                ;
        if ($isRoot):
            $this->addElement(['name' => 'alias', 'options' => ['label' => 'Alias'],'attributes' => ['data-class' => 'col-xs-12 col-sm-12','placeholder' => 'Alias','data-desc' => 'Link to the category, write unsigned Vietnamese, accept (-) and (.) characters, leave it blank and it will automatically generate']])
                ->addElement(['name' => 'status','type' => 'Select','options' => ['label' => 'Status','value_options' => $statuses],'attributes' =>['data-col' => 'right']])
                ->addElement(['name' => 'parent','type' => 'Select','options' => ['label' => 'Parent','value_options' => 'getPostCategoriesOptions','params'=>['cateId'=>$cateId]],'attributes' =>['data-col' => 'right']])
                ->addElement(['name' => 'ordering','type' => 'number','options' => [ 'label' => 'Ordering'],'attributes' => ['data-col' => 'right']]);
        endif;
        $this->addElement([
            'name' => 'attr[urlrss][]',
            'type' => 'text',
            'options' => [
                'label' => 'Danh sách Rss Url',
            ],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-cols',
                'data-desc' => 'Mỗi hàng sẽ có số cột tương ứng',
                'placeholder'=>'Nhập url',
                'data-partial'=>'customfield/urlrss',
                'value' =>($blockconfig['urlrss'] ?? [])
            ]
        ]);
//        $this->addElement(['name' => 'image', 'type' => 'File', 'options' => ['label' => 'Picture'], 'attributes' => ['data-col' => 'right']]);
//        if (!$category):
//            $this->addElement(['name' => 'lang', 'type' => 'hidden','attributes' => ['value' => 'vi']]);
//        else:
//            if (count($languages) > 1):
//                $this->addElement(['name' => 'lang','type' => 'Select','options' => ['label' => 'Language','value_options' => $languages],'attributes' =>['disabled' => true,'data-col' => 'right']]);
//            endif;
//        endif;
    }
}
