<?php

namespace Frontend\Dashboard\Form;

use Laminas\Form\Form;
use Laminas\Captcha;

class ContactLanding extends Form {

    public function __construct($config=[]) {
        // we want to ignore the name passed
        parent::__construct('contact');
        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Họ và tên',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'required' => 'required',
                'data-class' => 'col-xs-12',
                'placeholder' => 'Họ và tên',
            )
        ));
        $this->add(array(
            'name' => 'website',
            'type' => 'Hidden',
            'attributes' =>[
                'value'=>(isset($_SERVER) && isset($_SERVER['HTTP_REFERER']))?$_SERVER['HTTP_REFERER']:''
            ]
            
        ));
        $this->add(array(
            'name' => 'phone',
            'type' => 'Text',
            'options' => array(
                'label' => 'Phone',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'required' => 'required',
                'data-class' => 'col-xs-12',
                'placeholder' => 'Phone',
            )
        ));
        $this->add(array(
            'name' => 'email',
            'type' => 'Text',
            'options' => array(
                'label' => 'Địa chỉ E-mail',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'required' => 'required',
                'data-class' => 'col-xs-12',
                'placeholder' => 'Địa chỉ E-mail',
            )
        ));
//        $this->add(array(
//            'name' => 'source',
//            'type' => 'Select',
//            'options' => array(
//                'label' => 'Request type',
//                'value_options'=>(array)$config['settings']['source-contact']
//            ),
//            'attributes' => array(
//                'class' => 'form-control',
//                'required' => true,
//                'data-class' => 'col-xs-12',
//            )
//        ));
        $this->add(array(
            'name' => 'message',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Nội dung cần tư vấn',
            ),
            'attributes' => array(
                'class' => 'form-control',
                'required' => 'required',
                'rows' => 3,
                'data-class' => 'col-xs-12',
                'placeholder' => 'Nội dung cần tư vấn, mục đích sử dụng...',
            )
        ));

        $captcha = new Captcha\Image();
        $captcha->setFont(PATH_ROOT . '/themes/frontend/porto/assets/fonts/Philosopher-Regular.ttf');
        $captcha->setImgDir(PATH_ROOT . '/filemanager/userfiles/captcha');

        $captcha->setImgUrl('/filemanager/userfiles/captcha');
        $captcha->setFontSize(25);
        $captcha->setWordlen(6);
        $captcha->setHeight(80);
        $captcha->setWidth(180);
        $captcha->setDotNoiseLevel(1);
        $captcha->setLineNoiseLevel(1);
       $this->add(array(
           'type' => 'Captcha',
           'name' => 'captcha',
           'options' => array(
               'label' => 'Captcha',
               'captcha' => $captcha,
           ),
           'attributes' => array(
               'class' => 'form-control captcha',
               'required' => true,
               'data-ng-model' => 'captcha',
               'data-class' => 'col-xs-12',
               'placeholder' => 'Enter the captcha code'
           )
       ));
        $this->add(array(
            'name' => 'contact_csrf',
            'type' => \Laminas\Form\Element\Csrf::class,
            'options' => [
                'csrf_options' => [
                    'timeout' => 1800,
                ],
            ]
        ));
        $this->add(array(
            'name' => 'send',
            'type' => 'Submit',
            'attributes' => array(
                'value' => 'ĐĂNG KÝ NGAY',
                'class' => 'btn btn-primary',
            ),
        ));
    }

}
