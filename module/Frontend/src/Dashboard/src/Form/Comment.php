<?php

namespace Frontend\Dashboard\Form;

use Laminas\Form\Form;
use Laminas\Captcha;

class Comment extends Form {

    public function __construct() {
        // we want to ignore the name passed
        parent::__construct('comment');

        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'name',
            'type' => 'text',
            'attributes' => array(
                'data-class' => 'd-none hidden',
            )
        ));
        $this->add(array(
            'name' => 'type',
            'type' => 'hidden',
        ));
        $this->add(array(
            'name' => 'target',
            'type' => 'hidden',
        ));

        $this->add(array(
            'name' => 'rating',
            'type' => 'Select',
            'options' => array(
                'label' => 'Rating',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'required' => 'required',
                'id' => 'rating',
                'data-class' => 'd-none',
                'data-partial' => 'custom-fields/rating'
            )
        ));

        $this->add(array(
            'name' => 'content',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Your review',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[180px]  text-[#212529] transition-all pt-[15px] pl-[25px] focus:outline-0 focus:shadow-none focus:bg-transparent',
                'required' => 'required',
                'rows' => 5,
                'data-class' => 'float-left mb-[25px] col:float-none col',
                'placeholder' => 'Please share some of your thoughts (enter at least 15 characters)',
            )
        ));
//        if (false):
//            $this->add(array(
//                'name' => 'createdName',
//                'type' => 'text',
//                'options' => array(
//                    'label' => 'Fullname',
//                ),
//                'attributes' => array(
//                    'class' => 'form-control required',
//                    'required' => 'required',
//                    'placeholder' => 'Fullname',
//                    'data-class' => 'col-12',
//                )
//            ));
//            $this->add(array(
//                'name' => 'email',
//                'type' => 'text',
//                'options' => array(
//                    'label' => 'Email',
//                ),
//                'attributes' => array(
//                    'class' => 'form-control',
//                    'placeholder' => 'Your email will be kept confidential',
//                    'data-class' => 'col-12',
//                )
//            ));
//            $this->add(array(
//                'name' => 'phone',
//                'type' => 'text',
//                'options' => array(
//                    'label' => 'Phone',
//                ),
//                'attributes' => array(
//                    'class' => 'form-control',
//                    'placeholder' => 'Your phone will be kept confidential',
//                    'data-class' => 'col-12',
//                )
//            ));
//        endif;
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
            'name' => 'comment_csrf',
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
                'value' => 'Gửi đánh giá',
                 'class' => 'bg-[#F78914] text-[#fff] inline-block py-[12px] px-[22px] border
                                    hover:text-[#F78914]
                                    border-transparent ] capitalize transition-all hover:bg-transparent
                                    hover:border-[#F78914]',
                'data-class' => 'col-12 col-sm-6 d-flex align-items-end',
            ),
        ));
    }
}
