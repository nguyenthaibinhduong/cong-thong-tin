<?php

namespace Application\Systems\Form;

use Laminas\Form\Form;

class MediaForm extends Form {

    public function __construct($config = []) {
        parent::__construct('mediaform');
        $this->addElements();
    }

    public function addElements() {
        $this->add(array(
            'name' => 'id',
            'type' => 'Hidden',
        ))->add(array(
            'name' => 'mediapath',
            'type' => 'Text',
            'options' => array(
                'label' => 'Path upload',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'placeholder' => 'filemanager/userfiles',
                'value' => 'filemanager/userfiles'
            )
        ))->add(array(
            'name' => 'allow',
            'type' => 'Text',
            'options' => array(
                'label' => 'Extensions Allowed',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'placeholder' => 'png,jpg,gif,jpeg,doc,docx,xls,xlsx,ppt,pptx,pdf',
                'value' => 'png,jpg,gif,jpeg,doc,docx,xls,xlsx,ppt,pptx,pdf'
            )
        ))->add(array(
            'name' => 'logo',
            'type' => 'File',
            'options' => array(
                'label' => 'Logo',
            )
            , 'attributes' => array(
                'id' => 'logo-image'
//                'class' => 'form-control',
            )
        ))->add(array(
            'name' => 'logo_invert',
            'type' => 'File',
            'options' => array(
                'label' => 'Logo invert (used in footer)',
            )
            , 'attributes' => array(
//                'class' => 'form-control',
            )
        ))->add(array(
            'name' => 'sharingsocialimage',
            'type' => 'File',
            'options' => array(
                'label' => 'Default image when sharing',
            )
            , 'attributes' => array(
//                'class' => 'form-control',
            )
        ))->add(array(
            'name' => 'towebp',
            'type' => 'select',
            'options' => array(
                'label' => 'Tối ưu tốc độ tải ảnh',
                'value_options'=>[0=>'boolNo',1=>'Chuyển ảnh và tối ưu tốc độ',2=>'Chỉ tạo ảnh thumbnail']
            )
            , 'attributes' => array(
                'class' => 'form-control selectpicker',
                'data-desc'=>'Ảnh được chuyển sang dạng webp để tối ưu tốc độ',
                'value'=>0
            )
        ))->add(array(
            'name' => 'favicon',
            'type' => 'File',
            'options' => array(
                'label' => 'Favicon',
            )
            , 'attributes' => array(
                'id' => 'favicon-image',
                'data-desc' => 'Upload file favicon của bạn lên <a href="https://www.favicon-generator.org/" target="_blank">Đây</a> sau đó upload file zip vào đây',
            )
        ));
    }

}
