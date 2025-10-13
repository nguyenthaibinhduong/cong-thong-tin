<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class InfographicApprove extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $item = null, $config = [], $allowApprove = false) {
        parent::__construct($em, $item, $config);

        $languages = [];
        $settings = $config['settings'];
        if (isset($settings['languages']) && $settings['languages']['statusFrontend']):
            foreach ($config['translator']['languages'] as $k => $lang):
                $languages[$k] = $lang['title'];
            endforeach;
        endif;
        $status = $item?->getStatus() ?? null;
        $isDisabledAll = ($item && $item->getId() && ($status >= 1));
        $viewtype = (($_REQUEST['view'] ?? '') == 'card') ? 'data-card' : 'data-tab';
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'featured',
                    'type' => 'Select',
                    'options' => ['label' => 'Featured', 'value_options' => $settings['video-features']],
                    'attributes' => ['data-desc' => 'Articles will be prioritized for display',
                        'data-class' => 'col-xs-12 col-sm-6',
                        $viewtype => 'publish',
                        "{$viewtype}-label" => 'Publish',
                        'value'=>'0'
                    ]
               ])->addElement([
                    'name' => 'ordering',
                    'type' => 'number',
                    'options' => ['label' => 'Ordering'],
                    'attributes' => ['data-desc' => 'Articles will be prioritized for display or displayed in special positions.',
                        'data-class' => 'col-xs-12 col-sm-6',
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
                ])->addElement([
            'name' => 'note',
            'type' => 'Textarea',
            'options' => ['label' => 'Note'],
            'attributes' => [
                'data-desc' => 'Notes, reasons for approval, rejection...',
                $viewtype => 'publish',
                "{$viewtype}-label" => 'Publish'
            ]
        ])
              ->addElement([
                    'name' => 'name',
                    'options' => ['label' => 'Title'],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-12', 'disabled' => $isDisabledAll,
                        $viewtype => 'video',
                        "{$viewtype}-label" => 'Nội dung']
                ])->addElement([
                    'name' => 'excerpt',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Excerption'],
                    'attributes' => ['data-desc' => 'Excerption will be displayed on list page', 'disabled' => $isDisabledAll,
                        $viewtype => 'video',
                        "{$viewtype}-label" => 'Nội dung']
                        
                ])->addElement([
                    'name' => 'images',
                    'type' => 'File',
                    'options' => [
                        'label' => 'Gallery',
                    ],
                    'attributes' => [
                        'multiple' => true,
                        'data-class' => 'col-sm-12 sort-gallery', 'disabled' => $isDisabledAll,
                        $viewtype => 'video',
                        "{$viewtype}-label" => 'Nội dung'
                    ]
                ])->addElement([
                        'name' => 'image',
                        'type' => 'File',
                        'options' => ['label' => 'Feature Image'],
                        'attributes' => ['data-col' => 'right', 'disabled' => $isDisabledAll,'data-desc'=>'Ảnh xem trước ở trang list, sẽ không hiển thị ở trang chi tiết, nên sử dụng kích thước có tỉ lệ 4x3 ví dụ 600x450']
                    ])->addElement([
                    'name' => 'content',
                    'type' => 'textarea',
                    'options' => ['label' => 'Content'],
                    'attributes' => ['class' => 'form-control editor','data-class' => 'col-xs-12 col-sm-12', 'disabled' => $isDisabledAll, 'rows' => 10,
                        $viewtype => 'video',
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
//        if ($allowApprove):
//            $this->addElement(array(
//                'name' => 'changetoapprove',
//                'type' => 'Submit',
//                'attributes' => array(
//                    'value' => 'Tiến hành xuất bản',
//                    'class' => 'btn-success btn text-capitalize',
//                    'data-col' => 'right',
//                    'data-class' => '',
//                ),
//            ));
//        endif;
//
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
