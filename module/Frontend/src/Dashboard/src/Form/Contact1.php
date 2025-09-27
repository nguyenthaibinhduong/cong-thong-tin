<?php

namespace Frontend\Dashboard\Form;

use Laminas\Form\Form;
use Laminas\Captcha;

class Contact1 extends Form {

    public function __construct($config=[]) {
        // we want to ignore the name passed
        parent::__construct('contact');
        $this->setAttribute('action','/contact');
        $this->setUseInputFilterDefaults(false);
        $this->add(array(
            'name' => 'name',
            'type' => 'Text',
            'options' => array(
                'label' => 'Full name',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'required' => 'required',
                'data-class' => 'col-xs-12',
                'placeholder' => 'Full name',
            )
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
                'label' => 'Email',
            ),
            'attributes' => array(
                'class' => 'form-control required',
                'data-class' => 'col-xs-12',
                'placeholder' => 'Email',
            )
        ));
        $this->add(array(
            'name' => 'source',
            'type' => 'Select',
            'options' => array(
                'label' => 'Request type',
                'value_options'=>(array)$config['settings']['source-contact']
            ),
            'attributes' => array(
                'class' => 'form-control',
                'data-class' => 'col-xs-12',
            )
        ));
        // $this->add(array(
        //     'name' => 'message',
        //     'type' => 'Textarea',
        //     'options' => array(
        //         'label' => 'Content',
        //     ),
        //     'attributes' => array(
        //         'class' => 'form-control required',
        //         'required' => 'required',
        //         'rows' => 3,
        //         'data-class' => 'col-xs-12',
        //         'placeholder' => 'Content',
        //     )
        // ));

        $captcha = new Captcha\Image();
        $captcha->setFont(PATH_ROOT . '/themes/frontend/default/assets/fonts/Philosopher-Regular.ttf');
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
                    'timeout' => 600,
                ],
            ]
        ));
        $this->add(array(
            'name' => 'send',
            'type' => 'Submit',
            'attributes' => array(
                'value' => 'Contact',
                'class' => 'btn btn-main',
                'data-class' => 'col-sm-12',
            ),
        ));
    }

}
