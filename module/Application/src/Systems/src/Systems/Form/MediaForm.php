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
//        ))->add(array(
//            'name' => 'shopimage',
//            'type' => 'File',
//            'options' => array(
//                'label' => 'Ảnh banner shop (1130 x 260)',
//            )
//            , 'attributes' => array(
////                'class' => 'form-control',
//            )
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
