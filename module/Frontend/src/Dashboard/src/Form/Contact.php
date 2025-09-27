<?php

namespace Frontend\Dashboard\Form;

use Laminas\Form\Form;
use Laminas\Captcha;

class Contact extends Form {

    public function __construct() {
        // we want to ignore the name passed
        parent::__construct('contact');

        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Full name',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none focus:border-[#F78914] focus:bg-transparent',
                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Full name',
            )
        ));
         $this->add(array(
            'name' => 'fnameh',
            'type' => 'Hidden',
            'attributes' =>[
                'value'=>''
            ]
            
        ));
        $this->add(array(
            'name' => 'phone',
            'type' => 'Text',
            'options' => array(
                'label' => 'Phone',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none ',
                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Phone',
            )
        ));
        $this->add(array(
            'name' => 'email',
            'type' => 'email',
            'options' => array(
                'label' => 'Email',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none',
                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Email',
            )
        ));
        $this->add(array(
            'name' => 'source',
            'type' => 'Text',
            'options' => array(
                'label' => 'Address',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none',
//                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Address',
            )
        ));
//        $this->add(array(
//            'name' => 'subject',
//            'type' => 'Text',
//            'options' => array(
//                'label' => 'Subject',
//            ),
//            'attributes' => array(
//                 'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none',
//                'required' => 'required',
//                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
//                'placeholder' => 'Subject',
//            )
//        ));
        
        $this->add(array(
            'name' => 'message',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Contact Content',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[180px]  text-[#212529] transition-all pt-[15px] pl-[25px] focus:outline-0 focus:shadow-none  focus:border-[#F78914] focus:bg-transparent',
                'required' => 'required',
                'rows' => 5,
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Contact Content',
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
                'captcha' => $captcha,
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all px-8 focus:outline-0 focus:shadow-none',
                'required' => true,
                'data-ng-model' => 'captcha',
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)] captcha-form-group',
                'placeholder' => 'Captcha'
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
                'value' => 'Send',
                'class' => 'bg-[#F78914] text-[#fff] inline-block py-[12px] px-[22px] border
                                    hover:text-[#F78914]
                                    border-transparent ] capitalize transition-all hover:bg-transparent
                                    hover:border-[#F78914]',
                'data-class' => 'col-12 col-sm-6 d-flex align-items-end',
            ),
        ));
    }

}
