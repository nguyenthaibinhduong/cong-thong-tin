<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class MagazineEdit extends AbstractForm {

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
        $_customstyle = ($item) ? $item->customstyle : null;
        $customstyle = [];
        if ($_customstyle) :
            $customstyle = json_decode($_customstyle, true);
        endif;
        $fontSizes = ['1rem'=>'Default'];
        for($i=0;($i*2+8)<=100;$i++):
            $fontSizes[($i*2+8).'px']=($i*2+8).'px';
        endfor;
        $status = $item?->getStatus() ?? null;
        $isDisabledAll = ($item && $item->getId() && ($status == 1));
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'name',
                    'options' => ['label' => 'Title'],
                    'attributes' => ['data-class' => 'col-xs-12 col-sm-12', 'disabled' => $isDisabledAll]
                ])
                ->addElement([
                    'name' => 'excerpt',
                    'type' => 'Textarea',
                    'options' => ['label' => 'Excerption'],
                    'attributes' => ['data-desc' => 'Excerption will be displayed on list page', 'disabled' => $isDisabledAll]
                ])->addElement([
                    'name' => 'sections',
                    'type' => 'textarea',
                    'options' => ['label' => 'Content'],
                    'attributes' => ['class' => 'form-control', 'data-class' => 'col-xs-12 col-sm-12', 'disabled' => $isDisabledAll, 'data-partial' => 'customfield/sections']
                ])
                ->addElement([
                    'name' => 'image',
                    'type' => 'File',
                    'options' => ['label' => 'Image'],
                    'attributes' => ['data-col' => 'right', 'disabled' => $isDisabledAll]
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
                ])->addElement([
                    'name' => 'customstyle[background-color]',
                    'options' => ['label' => 'Background color'],
                    'attributes' => ['class' => 'minicolors form-control', 'data-format' => "rgb", "data-opacity" => "1", "data-swatches" => "#ef9a9a|#90caf9|#a5d6a7|#fff59d|#ffcc80|#bcaaa4|#eeeeee|#f44336|#2196f3|#4caf50|#ffeb3b|#ff9800|#795548|#9e9e9e|#fff|rgb(35, 35, 35)|#f00|#0f0|#00f|#ff0|rgba(0,0,255,0.5)", 'data-col' => 'right', 'value' => $customstyle['background-color'] ?? '#fff', 'disabled' => $isDisabledAll]
                ])
                ->addElement([
                    'name' => 'customstyle[color]',
                    'options' => ['label' => 'Text color'],
                    'attributes' => ['class' => 'minicolors form-control', 'data-format' => "rgb", "data-opacity" => "1", "data-swatches" => "#ef9a9a|#90caf9|#a5d6a7|#fff59d|#ffcc80|#bcaaa4|#eeeeee|#f44336|#2196f3|#4caf50|#ffeb3b|#ff9800|#795548|#9e9e9e|#fff|rgb(35, 35, 35)|#f00|#0f0|#00f|#ff0|rgba(0,0,255,0.5)", 'data-col' => 'right', 'value' => $customstyle['color'] ?? 'rgb(35, 35, 35)', 'disabled' => $isDisabledAll]
        ])
                ->addElement([
                    'name' => 'customstyle[font-size]',
                    'type'=>'select',
                    'options' => ['label' => 'Kích thước chữ','value_options'=>$fontSizes],
                    'attributes' => ['class'=>'form-control selectpicker','data-col' => 'right','value'=>$customstyle['font-size']??'1rem', 'disabled' => $isDisabledAll]
        ]);

        if ($item && ($status == 0) && !$allowApprove):
            $this->addElement(array(
                'name' => 'sendtoreview',
                'type' => 'Submit',
                'attributes' => array(
                    'value' => 'Send to review',
                    'class' => 'btn-warning btn text-capitalize',
                    'data-class' => '',
                    'data-col' => 'right'
                ),
            ));
        endif;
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
        if ($allowApprove):
            $this->addElement(array(
                'name' => 'changetoapprove',
                'type' => 'Submit',
                'attributes' => array(
                    'value' => 'Tiến hành xuất bản',
                    'class' => 'btn-success btn text-capitalize',
                    'data-col' => 'right',
                    'data-class' => '',
                ),
            ));
        endif;

        if ($status == 1):
            $this->addElement(array(
                'name' => 'cancelreview',
                'type' => 'Submit',
                'attributes' => array(
                    'value' => 'Cancel Review',
                    'class' => 'btn-danger btn text-capitalize',
                    'data-col' => 'right',
                    'data-class' => '',
                ),
            ));
        endif;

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
