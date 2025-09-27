<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class Posts extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct($em, $item, $config);
        
        $languages = [];
        $settings = $config['settings'];
        $statuses = $settings['post-statuses']??[];
        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
            foreach ($config['translator']['languages'] as $k => $lang):
                $languages[$k] = $lang['title'];
            endforeach;
        endif;
        $isRoot = true;//(!$item || !($item->getTranslateOf()));
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'name',
                    'options' => ['label' => 'Title'],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-12']
        ]);

        if ($isRoot):
            $this->addElement([
                        'name' => 'alias',
                        'options' => ['label' => 'Alias'],
                        'attributes' => ['data-class' => 'col-xs-12 col-sm-12', 'data-desc' => 'Link to the post, write unsigned Vietnamese, accept (-) and (.) characters, leave it blank and it will automatically generate']
                    ])
                    ->addElement([
                        'name' => 'category',
                        'type' => 'Select',
                        'options' => ['label' => 'Category', 'value_options' => 'getPostCategoriesOptions'],
                        'attributes' => ['data-desc' => 'Choose category', 'data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'status',
                        'type' => 'Select',
                        'options' => ['label' => 'Status', 'value_options' => $statuses],
                        'attributes' => ['data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'image',
                        'type' => 'File',
                        'options' => ['label' => 'Feature Image'],
                        'attributes' => ['data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'views',
                        'type' => 'number',
                        'options' => ['label' => 'Views'],
                        'attributes' => ['placeholder' => '0', 'data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'ordering',
                        'type' => 'number',
                        'options' => ['label' => 'Ordering'],
                        'attributes' => ['placeholder' => '0', 'data-col' => 'right']
                    ])
                    ->addElement([
                        'name' => 'created',
                        'options' => ['label' => 'Post date'],
                        'attributes' => [
                            'class' => 'form-control datepickertime',
                            'data-changemonth' => '1',
                            'data-changeyear' => '1',
                            'placeholder' => 'dd-mm-yyyy h:i',
//                        'data-desc' => 'Chọn ngày đăng, để trống sẽ lấy thời gian hiện tại',
                            'data-col' => 'right'
                        ]
            ]);
        endif;
        $this->addElement([
                    'name' => 'excerpt',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Excerption'],
                    'attributes' => ['data-desc' => 'Excerption will be displayed on list page']
                ])
                ->addElement([
                    'name' => 'content',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Content'],
                    'attributes' => ['class' => 'form-control editor', 'rows' => 10]
                ])
                ->addElement([
                    'name' => 'metatitle',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Metatitle'],
                    'attributes' => ['class' => 'form-control countchar', 'rows' => 2]
                ])
                ->addElement([
                    'name' => 'metakey',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Metakey'],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-6', 'data-desc' => 'Each keyword is separated by a comma, there should not be too many keywords']
                ])
                ->addElement([
                    'name' => 'metadesc',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Meta Description'],
                    'attributes' => ['class' => 'form-control countchar', 'data-class' => 'col-xs-12 col-sm-6', 'data-desc' => 'Meta Description will not be displayed, only for seo']
                ])
                ->addElement([
                    'name' => 'seopreview',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Snippet Preview'],
                    'attributes' => ['data-seo-type' => 'blogs', 'data-partial' => "customfield/seopreview"]
        ]);
//                    ))->add(array(
//                    'name' => 'Readability',
//                    'type' => 'Textarea',
//                    'options' => array(
//                        'label' => 'Readability',
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control',
//                        'data-class' => 'col-xs-12 col-sm-12',
//                        'data-seo-type' => 'blogs',
//                        'data-partial' => "customfield/readability",
//                        'data-col' => 'left'
//                    )
//        ]);
//        if (!$item):
//             $this->addElement(['name' => 'lang', 'type' => 'hidden','attributes' => ['value' => 'vi']]);
//        else:
//            if (count($languages) > 1):
//                $this->addElement([
//                        'name' => 'lang',
//                        'type' => 'Select',
//                        'options' => ['label' => 'Language', 'value_options' => $languages],
//                        'attributes' => ['data-col' => 'right','disabled' => true]
//                    ]);
//            endif;
//        endif;
    }
}
