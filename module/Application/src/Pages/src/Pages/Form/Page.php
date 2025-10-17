<?php

namespace Application\Pages\Form;

use AppKernel\Form\AbstractForm;

class Page extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        $languages = [];
        $settings = $config['settings'];
//        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
//            foreach ($config['translator']['languages'] as $k => $lang):
//                $languages[$k] = $lang['title'];
//            endforeach;
//        endif;
//        $isRoot = true;//(!$item || !($item->getTranslateOf()));
        parent::__construct($em, $item, $config);
//        $pageTypes = $config['settings']['page-type'];
        $pageShowtypes = $config['settings']['page-showtypes'];
        $statuses = $config['settings']['postcategory-statuses'];
        $boolStatuses = $config['settings']['bool-statuses'];
        $templates = $config['settings']['page-templates'];
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement(['name' => 'name', 'options' => ['label' => 'Title'], 'attributes' => ['data-class' => 'col-xs-12 col-sm-12', 'data-tab-label' => 'Nội dung', 'data-tab' => 'content-info']])

        ;

//        if ($isRoot):
            $this->addElement(['name' => 'alias', 'options' => ['label' => 'Permalink'], 'attributes' => [
                            'data-class' => 'col-xs-12 col-sm-12',
                            'placeholder' => 'Permalink',
                            'data-desc' => 'Link to the page, write unsigned Vietnamese, accept (-) and (.) characters, leave it blank and it will automatically generate',
                            'data-tab-label' => 'Nội dung',
                            'data-tab' => 'content-info'
                ]])
                    ->addElement([
                        'name' => 'status',
                        'type' => 'Select',
                        'options' => [
                            'label' => 'Status',
                            'value_options' => $statuses
                        ],
                        'attributes' => ['data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'pageTemplate',
                        'type' => 'Select',
                        'options' => [
                            'label' => 'Template',
                            'value_options' => $templates
                        ],
                        'attributes' => ['data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'isHome',
                        'type' => 'Select',
                        'options' => [
                            'label' => 'Set is homepage',
                            'value_options' => $boolStatuses
                        ],
                        'attributes' => ['data-col' => 'right','value'=>0,'data-desc'=>'Home page is the default page when entering the website']
                    ])
//                    ->addElement([
//                        'name' => 'pageType',
//                        'type' => 'Select',
//                        'options' => [
//                            'label' => 'Loại trang',
//                            'value_options' => $pageTypes
//                        ],
//                        'attributes' => ['data-col' => 'right']
//                    ])
                    ->addElement([
                        'name' => 'image',
                        'type' => 'File',
                        'options' => ['label' => 'Feature Image'],
                        'attributes' => [
                            'data-desc' => 'Kích thước đề nghị: 1920 x 333px',
                            'data-col' => 'right'
                        ]
            ]);
//        endif;
        $this->addElement([
            'name' => 'excerpt',
            'type' => 'Textarea',
            'options' => ['label' => 'Excerpt'],
            'attributes' => [
                'data-tab-label' => 'Nội dung',
                'data-tab' => 'content-info'
            ]
        ])->addElement([
            'name' => 'showType',
            'type' => 'Select',
            'options' => [
                'label' => 'Loại hiển thị',
                'value_options' => $pageShowtypes
            ],
            'attributes' => [
                'onchange' => 'App.toggleShowHideElement(this)',
                'data-trigger' => 'change',
                'data-selector1' => '.show-type-content',
                'data-selector2' => '.show-type-shortcode-content',
                'data-col' => 'right'
            ]
        ])->addElement([
            'name' => 'content',
            'type' => 'Textarea',
            'options' => ['label' => 'Content'],
            'attributes' => [
                'class' => 'form-control editor',
                'data-class' => 'col-xs-12 col-sm-12 show-type-content',
                'data-tab-label' => 'Nội dung',
                'data-tab' => 'content-info'
            ]
        ])->addElement([
            'name' => 'shortcodeContent',
            'type' => 'Textarea',
            'options' => ['label' => 'Nội dung shortcode'],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12 show-type-shortcode-content',
                'data-partial' => 'customfield/shortcodecontent',
                'placeholder' => 'Nội dung shortcode',
                'data-tab-label' => 'Nội dung',
                'data-tab' => 'content-info'
            ]
        ]);
//        if ($isRoot):
            $this
                    ->addElement([
                        'name' => 'views',
                        'type' => 'number',
                        'options' => ['label' => 'Views'],
                        'attributes' => [
                            'placeholder' => '0',
                            'data-desc' => 'Number only',
                            'data-col' => 'right'
                        ]
                    ])->addElement(array(
                        'name' => 'ordering',
                        'type' => 'number',
                        'options' => ['label' => 'Ordering'],
                        'attributes' => [
                            'placeholder' => '0',
                            'data-desc' => 'Number only',
                            'data-col' => 'right'
                        ]
                    ))
                    ->addElement([
                        'name' => 'created',
                        'type' => 'Text',
                        'options' => ['label' => 'Created'],
                        'attributes' => [
                            'class' => 'form-control datepickertime',
                            'data-changemonth' => '1',
                            'data-changeyear' => '1',
                            'placeholder' => 'dd-mm-yyyy h:i',
                            'data-desc' => 'Select a posting date, leave it blank to get the current time',
                        ]
                    ])
                    ->addElement([
                        'name' => 'csscustom',
                        'type' => 'Textarea',
                        'options' => ['label' => 'Css'],
                        'attributes' => [
                            'data-desc' => 'Code css',
                            'data-tab-label' => 'Other',
                            'data-tab' => 'othertab'
                        ]
                    ])
                    ->addElement([
                        'name' => 'customFieldDatas',
                        'type' => 'Text',
                        'options' => ['label' => 'Custom Fields'],
                        'attributes' => [
                            'data-partial' => 'customfield/customFieldDatas',
                            'data-class' => 'col-xs-12 col-sm-12',
                            'placeholder' => '',
                            'data-tab-label' => 'Other',
                            'data-tab' => 'othertab'
                        ]
                    ])
                    ->addElement([
                        'name' => 'metatitle',
                        'type' => 'Text',
                        'options' => ['label' => 'Metatitle'],
                        'attributes' => [
                            'data-class' => 'col-xs-12 col-sm-12',
                            'data-desc' => 'Title for SEO',
                            'data-tab-label' => 'SEO',
                            'data-tab' => 'seo'
                        ]
                    ])
                    ->addElement([
                        'name' => 'metakey',
                        'type' => 'Textarea',
                        'options' => ['label' => 'Metakey'],
                        'attributes' => [
                            'data-class' => 'col-xs-12 col-sm-6',
                            'data-desc' => 'Each keyword is separated by a comma, there should not be too many keywords',
                            'data-tab-label' => 'SEO',
                            'data-tab' => 'seo'
                        ]
                    ])
                    ->addElement([
                        'name' => 'metadesc',
                        'type' => 'Textarea',
                        'options' => ['label' => 'Meta Description'],
                        'attributes' => [
                            'class' => 'form-control countchar',
                            'data-class' => 'col-xs-12 col-sm-6',
                            'data-desc' => 'Meta Description will not be displayed, only for seo',
                            'data-tab-label' => 'SEO',
                            'data-tab' => 'seo'
                        ]
            ]);
//        endif;
//        if (!$item):
//            $this->addElement(['name' => 'lang', 'type' => 'hidden', 'attributes' => ['value' => 'vi']]);
//        else:
//            if (count($languages) > 1):
//                $this->addElement(['name' => 'lang', 'type' => 'Select', 'options' => ['label' => 'Language', 'value_options' => $languages], 'attributes' => ['disabled' => true, 'data-col' => 'right']]);
//            endif;
//        endif;
    }
}
