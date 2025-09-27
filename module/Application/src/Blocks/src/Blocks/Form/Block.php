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
        $statuses = $settings['post-statuses'] ?? [];
        $templates = $settings['block-templates'] ?? [];
//        if (isset($settings['languages']) && $settings['languages']['statusFrontend']) :
//            foreach ($config['translator']['languages'] as $k => $lang) :
//                $languages[$k] = $lang['title'];
//            endforeach;
//        endif;
        $isRoot = true; //(!$item || !($item->getTranslateOf()));
        parent::__construct($em, $item, $config);
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12']])
                ->addElement([
                    'name' => 'blockTemplate',
                    'type' => 'Select',
                    'options' => ['label' => 'Template', 'value_options' => $templates],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-12', 'data-trigger' => 'change', 'onchange' => 'App.changeBlockTemplate(this)']
                ])
                ->addElement(['name' => 'subname', 'options' => ['label' => 'Subtitle'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-default blocktype-top-categories blocktype-cta blocktype-products blocktype-newest blocktype-testimonial blocktype-contact blocktype-faqs blocktype-philanthropize']])
                ->addElement(['name' => 'config[image]', 'type' => 'File', 'options' => ['label' => 'Image'], 'attributes' => ['data-col' => 'right', 'value' => $blockconfig['image'] ?? '','data-class'=>'col-12 showbyblocktype blocktype-default blocktype-fun-fact  blocktype-cta  blocktype-faqs ']])
                ->addElement(['name' => 'config[buttonTitle]', 'options' => ['label' => 'Tiêu đề nút bấm'], 'attributes' => ['value' => $blockconfig['buttonTitle'] ?? '','data-class'=>'col-12 col-sm-4 showbyblocktype blocktype-default  blocktype-cta']])
                ->addElement(['name' => 'config[url]', 'options' => ['label' => 'Link'], 'attributes' => ['value' => $blockconfig['url'] ?? '','data-class'=>'col-12 col-sm-8 showbyblocktype blocktype-default  blocktype-cta']])
                ->addElement(['name' => 'config[fact][0][number]', 'options' => ['label' => 'Chỉ số 1'], 'attributes' => ['value' => $blockconfig['fact'][0]['number'] ?? '','placeholder'=>'100','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][0][label]', 'options' => ['label' => 'Nhãn chỉ số 1'], 'attributes' => ['value' => $blockconfig['fact'][0]['label'] ?? '','placeholder'=>'Khách hàng hoặc doanh số...','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][1][number]', 'options' => ['label' => 'Chỉ số 2'], 'attributes' => ['value' => $blockconfig['fact'][1]['number'] ?? '','placeholder'=>'100','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][1][label]', 'options' => ['label' => 'Nhãn chỉ số 2'], 'attributes' => ['value' => $blockconfig['fact'][1]['label'] ?? '','placeholder'=>'Khách hàng hoặc doanh số...','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][2][number]', 'options' => ['label' => 'Chỉ số 3'], 'attributes' => ['value' => $blockconfig['fact'][2]['number'] ?? '','placeholder'=>'100','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][2][label]', 'options' => ['label' => 'Nhãn chỉ số 3'], 'attributes' => ['value' => $blockconfig['fact'][2]['label'] ?? '','placeholder'=>'Khách hàng hoặc doanh số...','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][3][number]', 'options' => ['label' => 'Chỉ số 4'], 'attributes' => ['value' => $blockconfig['fact'][3]['number'] ?? '','placeholder'=>'100','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[fact][3][label]', 'options' => ['label' => 'Nhãn chỉ số 4'], 'attributes' => ['value' => $blockconfig['fact'][3]['label'] ?? '','placeholder'=>'Khách hàng hoặc doanh số...','data-class'=>'col-12 col-sm-6 showbyblocktype blocktype-fun-fact']])
                ->addElement(['name' => 'config[show-datas]','type'=>'select' ,'options' => ['label' => 'Tuỳ chọn hiển thị','value_options'=>['list'=>'Danh sách nhà từ thiện','form'=>'Form từ thiện']], 'attributes' => ['value' => $blockconfig['show-datas'] ?? [],'multiple'=>1,'data-class'=>'col-12 col-sm-12 showbyblocktype blocktype-philanthropize','data-col'=>'right']])
        ;
        $this->addElement([
            'name' => 'status',
            'type' => 'Select',
            'options' => ['label' => 'Status', 'value_options' => $statuses],
            'attributes' => ['data-col' => 'right']
        ])->addElement([
            'name' => 'config[categories]',
            'type' => 'Select',
            'options' => ['label' => 'Categories', 'value_options' => 'getproductCategoriesOptions', 'params' => ['cateId' => 0]],
            'attributes' => [
                'multiple' => 1,
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-top-categories',
                'data-desc' => 'Chọn những danh mục bạn muốn hiển thị',
                'value' => (array) ($blockconfig['categories'] ?? [])
            ]
        ])->addElement([
            'name' => 'config[sort_field]',
            'type' => 'Select',
            'options' => ['label' => 'Sort field','value_options'=>['name'=>'Product Name','id'=>'Id sản phẩm','ordering'=>'Ordering']],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-6 showbyblocktype blocktype-products',
                'value' => ($blockconfig['sort_field'] ?? 'name'),
            ]
        ])->addElement([
            'name' => 'config[sort_direction]',
            'type' => 'Select',
            'options' => ['label' => 'Sort field','value_options'=>['asc'=>'A⟼Z, hoặc nhỏ đến lớn','desc'=>'Z⟼A hoặc nhỏ đến lớn']],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-6 showbyblocktype blocktype-products',
               'value' => ($blockconfig['sort_direction'] ?? 'desc'),
            ]
        ])->addElement([
            'name' => 'config[products]',
            'type' => 'Select',
            'options' => ['label' => 'Sản phẩm', 'value_options' => 'getProductsOptions'],
            'attributes' => [
                'multiple' => 1,
                'data-class' => 'col-xs-12 col-sm-12 showbyblocktype blocktype-tab-products blocktype-tab-old-autumn-renewal blocktype-tab-pre-order-2 blocktype-tab-pre-order-new  blocktype-tab-pre-order',
                'data-desc' => 'Chọn những sản phẩm bạn muốn hiển thị',
                'value' => (array) ($blockconfig['products'] ?? [])
            ]
//            ])->addElement([
//                'name' => 'image',
//                'type' => 'File',
//                'options' => ['label' => 'Ảnh 1'], 'attributes' => ['data-col' => 'right']
//            ])->addElement([
//                'name' => 'image2',
//                'type' => 'File',
//                'options' => ['label' => 'Ảnh 2'], 'attributes' => ['data-col' => 'right']
        ]);
        $this->addElement([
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
