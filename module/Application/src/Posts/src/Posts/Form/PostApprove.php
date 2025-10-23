<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class PostApprove extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct($em, $item, $config);

        $languages = [];
        $settings = $config['settings'];
        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
            foreach ($config['translator']['languages'] as $k => $lang):
                $languages[$k] = $lang['title'];
            endforeach;
        endif;
//        $isRoot = true; //(!$item || !($item->getTranslateOf()));
        $status = $item?->getStatus() ?? null;
        $isDisabledAll = ($item && $item->getId() && ($status >= 1));
        $viewtype = (($_REQUEST['view'] ?? '') == 'card') ? 'data-card' : 'data-tab';
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'featured',
                    'type' => 'Select',
                    'options' => ['label' => 'Featured', 'value_options' => $settings['post-features']],
                    'attributes' => ['data-desc' => 'Articles will be prioritized for display',
                        'data-class' => 'col-xs-12 col-sm-4',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish'
                    ]
                ])->addElement([
                    'name' => 'type',
                    'type' => 'Select',
                    'options' => ['label' => 'Post group', 'value_options' => $settings['post-types']],
                    'attributes' => ['data-desc' => 'Articles will be prioritized for display',
                        'data-class' => 'col-xs-12 col-sm-4',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish'
                    ]
                ])->addElement([
                    'name' => 'ordering',
                    'type' => 'number',
                    'options' => ['label' => 'Ordering'],
                    'attributes' => ['data-desc' => 'Articles will be prioritized for display or displayed in special positions.',
                        'data-class' => 'col-xs-12 col-sm-4',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish'
                    ]
                ])
                ->addElement([
                    'name' => 'publishedFrom',
                    'options' => ['label' => 'Published From'],
                    'attributes' => [
                        'class' => 'form-control datepickertime daterange datefrom',
                        'data-changemonth' => '1',
                        'data-changeyear' => '1',
                        'placeholder' => 'dd-mm-yyyy h:i',
                        'data-class' => 'col-xs-12 col-sm-6',
                        'data-desc' => 'Schedule your article or publish now',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish'
                    ],
                ])
                ->addElement([
                    'name' => 'publishedTo',
                    'options' => ['label' => 'Published To'],
                    'attributes' => [
                        'class' => 'form-control datepickertime daterange dateto',
                        'data-changemonth' => '1',
                        'data-changeyear' => '1',
                        'placeholder' => 'dd-mm-yyyy h:i',
                        'data-class' => 'col-xs-12 col-sm-6',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish'
                    ],
                ])
                ->addElement([
                    'name' => 'note',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Note'],
                    'attributes' => [
                        'data-desc' => 'Notes, reasons for approval, rejection...',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish'
                    ]
        ]);
        $this->addElement([
                    'name' => 'views',
                    'type' => 'number',
                    'options' => ['label' => 'Views'],
                    'attributes' => [
                        'data-col' => 'right',
                    ]
                ])->addElement([
                    'name' => 'metatitle',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Metatitle'],
                    'attributes' => [
                        'class' => 'form-control countchar',
                        'rows' => 2,
                        'disabled' => $isDisabledAll,
                        $viewtype => 'seo',
                        "{$viewtype}-label" => 'SEO'
                    ]
                ])->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'name',
                    'options' => ['label' => 'Title'],
                    'attributes' => [
                        'data-class' => 'col-xs-12 col-sm-12',
                        'disabled' => $isDisabledAll,
                        $viewtype => 'post',
                        "{$viewtype}-label" => 'Nội dung'
                    ],
        ]);
        $this->addElement([
                    'name' => 'alias',
                    'options' => ['label' => 'alias'],
                    'attributes' => [
                        'data-class' => 'col-xs-12 col-sm-12',
                        'disabled' => $isDisabledAll,
                        $viewtype => 'post',
                        "{$viewtype}-label" => 'Nội dung'
                    ]
                ])->addElement([
                    'name' => 'category',
                    'type' => 'Select',
                    'options' => ['label' => 'Category', 'value_options' => 'getPostCategoriesOptions'],
                    'attributes' => ['data-desc' => 'Choose category', 'data-col' => 'right', 'disabled' => $isDisabledAll]
                ])
                ->addElement([
                    'name' => 'image',
                    'type' => 'File',
                    'options' => ['label' => 'Feature Image'],
                    'attributes' => ['data-col' => 'right', 'disabled' => $isDisabledAll]
                ])
                ->addElement([
                        'name' => 'audioContent',
                        'type' => 'File',
                        'options' => ['label' => 'Audio Content'],
                        'attributes' => [ 'disabled' => $isDisabledAll,'accept'=>'audio/*',  $viewtype => 'post',
                        "{$viewtype}-label" => 'Nội dung']
                    ])
                ->addElement([
                    'name' => 'created',
                    'options' => ['label' => 'Created'],
                    'attributes' => [
                        'class' => 'form-control datepickertime',
                        'data-changemonth' => '1',
                        'data-changeyear' => '1',
                        'placeholder' => 'dd-mm-yyyy h:i',
                        'disabled' => '1',
//                        'data-desc' => 'Chọn ngày đăng, để trống sẽ lấy thời gian hiện tại',
                        'data-col' => 'right'
                    ]
        ]);
        $this->addElement([
                    'name' => 'excerpt',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Excerption'],
                    'attributes' => [
                        'data-desc' => 'Excerption will be displayed on list page',
                        'disabled' => $isDisabledAll,
                        $viewtype => 'post',
                        "{$viewtype}-label" => 'Nội dung'
                    ]
                ])
                ->addElement([
                    'name' => 'content',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Content'],
                    'attributes' => ['class' => 'form-control editor', 'rows' => 10, 'readonly' => $isDisabledAll,
                        $viewtype => 'post',
                        "{$viewtype}-label" => 'Nội dung'
                    ]
                ])
                ->addElement([
                    'name' => 'tags',
                    'type' => 'Text',
                    'options' => [
                        'label' => 'Tags'
                    ],
                    'attributes' => [
                        'class' => 'form-control tag-input',
                        'data-class' => 'col-xs-12 col-sm-12',
                        'disabled' => $isDisabledAll,
                        'placeholder' => '',
                        'data-role' => 'tagsinput',
                        $viewtype => 'post',
                        "{$viewtype}-label" => 'Nội dung'
                    ]
                ])
                ->addElement([
                    'name' => 'metakey',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Metakey'],
                    'attributes' => [
                        'data-class' => 'col-xs-12 col-sm-6',
                        'data-desc' => 'Each keyword is separated by a comma, there should not be too many keywords',
                        'disabled' => $isDisabledAll,
                        $viewtype => 'seo',
                        "{$viewtype}-label" => 'SEO'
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
                        'disabled' => $isDisabledAll,
                        $viewtype => 'seo',
                        "{$viewtype}-label" => 'SEO'
                    ]
                ])
                ->addElement([
                    'name' => 'seopreview',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Snippet Preview'],
                    'attributes' => [
                        'data-seo-type' => 'blogs',
                        'data-partial' => "customfield/seopreview",
                        $viewtype => 'seo',
                        "{$viewtype}-label" => 'SEO'
                    ]
        ]);

        if ($item):
            $this->addElement(array(
                'name' => 'preview',
                'type' => 'Submit',
                'attributes' => array(
                    'value' => 'Preview',
                    'class' => 'btn-info btn text-capitalize',
                    'data-col' => 'right',
                    'data-class' => '',
                ),
            ));
        endif;
//        if ($status == 1):
//            $this->addElement(array(
//                'name' => 'cancelreview',
//                'type' => 'Submit',
//                'attributes' => array(
//                    'value' => 'Cancel Review',
//                    'class' => 'btn-danger btn text-capitalize',
//                    'data-col' => 'right',
//                    'data-class' => '',
//                ),
//            ));
//        endif;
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
