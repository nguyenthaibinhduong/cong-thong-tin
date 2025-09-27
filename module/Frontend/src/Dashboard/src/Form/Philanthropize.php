<?php

namespace Frontend\Dashboard\Form;

use AppKernel\Form\AbstractForm;
//use Laminas\Captcha;

class Philanthropize extends AbstractForm {
use \AppKernel\Traits\UsersAwareTrait;
    public function __construct(\Doctrine\ORM\EntityManager $em = null,\AppEntity\AppCustomers $user = null) {
        // we want to ignore the name passed
        parent::__construct($em,$user);

        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Full name',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none focus:border-[#F78914] focus:bg-transparent',
//                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Full name',
                'value' => $user?->name
            )
        ));
        $this->add(array(
            'name' => 'fnameh',
            'type' => 'Hidden',
            'attributes' => [
                'value' => ''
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
//                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Phone',
                'value' => $user?->phone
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
//                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Email',
                'value' => $user?->email
            )
        ));
        if ($user):
            $wallet = $this->getOrCreateDefaultWallet($user);
        $balance = (float)$wallet->balance;
            $this->add(array(
                'name' => 'point',
                'type' => 'Number',
                'options' => array(
                    'label' => 'Use your wallet',
                ),
                'attributes' => array(
                    'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none',
                    'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                    'placeholder' => '0',
                    'data-desc'=>'Bạn đang có '. number_format($balance).' trong ví. Bạn có thể sử dụng để tham gia thiện nguyện',
                    'max'=>$wallet->balance
                )
            ));
        endif;
        $this->add(array(
            'name' => 'amount',
            'type' => 'Number',
            'options' => array(
                'label' => 'Amount',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none',
                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => '0',
                'value'=>0
            )
        ));
        $this->addElement(array(
            'name' => 'paymentMethod',
            'type' => 'Select',
            'options' => array(
                'label' => 'Payment Method',
                'value_options'=>'getPaymentMethodOptions'
            ),
            'attributes' => array(
                 'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all pl-[25px] focus:outline-0 focus:shadow-none',
                 'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
            )
        ));

        $this->add(array(
            'name' => 'message',
            'type' => 'Textarea',
            'options' => array(
                'label' => 'Content',
            ),
            'attributes' => array(
                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[180px]  text-[#212529] transition-all pt-[15px] pl-[25px] focus:outline-0 focus:shadow-none  focus:border-[#F78914] focus:bg-transparent',
//                'required' => 'required',
                'rows' => 5,
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Content',
            )
        ));

//        $captcha = new Captcha\Image();
//        $captcha->setFont(PATH_ROOT . '/themes/frontend/porto/assets/fonts/Philosopher-Regular.ttf');
//        $captcha->setImgDir(PATH_ROOT . '/filemanager/userfiles/captcha');
//
//        $captcha->setImgUrl('/filemanager/userfiles/captcha');
//        $captcha->setFontSize(25);
//        $captcha->setWordlen(6);
//        $captcha->setHeight(80);
//        $captcha->setWidth(180);
//        $captcha->setDotNoiseLevel(1);
//        $captcha->setLineNoiseLevel(1);
//        $this->add(array(
//            'type' => 'Captcha',
//            'name' => 'captcha',
//            'options' => array(
//                'captcha' => $captcha,
//            ),
//            'attributes' => array(
//                'class' => 'form-control w-full bg-transparent border-[1px] border-[#ebebeb] h-[50px] text-[#212529] transition-all px-8 focus:outline-0 focus:shadow-none',
//                'required' => true,
//                'data-ng-model' => 'captcha',
//                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)] captcha-form-group',
//                'placeholder' => 'Captcha'
//            )
//        ));
//        $this->add(array(
//            'name' => 'contact_csrf',
//            'type' => \Laminas\Form\Element\Csrf::class,
//            'options' => [
//                'csrf_options' => [
//                    'timeout' => 1800,
//                ],
//            ]
//        ));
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
