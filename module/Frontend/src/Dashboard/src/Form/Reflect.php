<?php

namespace Frontend\Dashboard\Form;

use AppKernel\Form\AbstractForm;

class Reflect extends AbstractForm {

    public function __construct($em = null, $item = null, $config = []) {
        // we want to ignore the name passed
        parent::__construct($em, $item, $config);
        $this->addElement([
            'name' => 'name',
            'type' => 'Text',
            'options' => ['label' => 'Full name'],
            'attributes' => [
                'class' => 'w-full bg-transparent border border-gray-200 h-12 text-gray-600 pl-4 focus:shadow-none focus:border-red-600',
                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-5 col:float-none col:w-[calc(100%-25px)]',
            ]
        ]);
        $this->addElement([
            'name' => 'fnameh',
            'type' => 'Hidden',
            'attributes' => [
                'value' => ''
            ]
        ]);
        $this->addElement([
            'name' => 'address',
            'type' => 'Text',
            'options' => ['label' => 'Address'],
            'attributes' => [
                'class' => 'w-full bg-transparent border h-[50px] pl-4 focus:outline-0 focus:shadow-none',
//                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Address',
            ]
        ]);
        $this->addElement([
            'name' => 'phone',
            'type' => 'Text',
            'options' => ['label' => 'Phone'],
            'attributes' => [
                'class' => 'w-full bg-transparent border h-[50px] pl-4 focus:outline-0 focus:shadow-none ',
                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Phone',
            ]
        ]);
        $this->addElement([
            'name' => 'email',
            'type' => 'email',
            'options' => ['label' => 'Email'],
            'attributes' => [
                'class' => 'w-full bg-transparent border h-[50px] pl-4 focus:outline-0 focus:shadow-none',
//                'required' => 'required',
                'data-class' => 'col-12 col-sm-6 float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'placeholder' => 'Email',
            ]
        ]);

        $this->addElement([
            'name' => 'subject',
            'type' => 'Text',
            'options' => ['label' => 'Title'],
            'attributes' => [
                'class' => 'w-full bg-transparent border h-[50px]  pl-[25px] focus:outline-0 focus:shadow-none',
                'required' => 'required',
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
            ]
        ]);

        $this->addElement([
            'name' => 'message',
            'type' => 'Textarea',
            'options' => ['label' => 'Reflect Content'],
            'attributes' => [
                'class' => 'w-full bg-transparent border h-[180px]   pt-[15px] pl-[25px] focus:outline-0 focus:shadow-none  focus:border-[#F78914] focus:bg-transparent',
                'required' => 'required',
                'rows' => 5,
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
                'data-desc'=>'*Nội dung này sẽ được công khai. Vui lòng không ghi chi tiết thông tin cá nhân!'
            ]
        ]);
        $this->addElement([
            'name' => 'documents',
            'type' => 'file',
            'options' => ['label' => 'Attach document','label_attributes'=>['visualinputclass'=>'w-full  h-[50px] relative bg-white border flex items-center pl-4 custom-file-label']],
            'attributes' => [
                'class' => 'absolute w-full h-full custom-file-input opacity-0',
                'multiple' => true,
                'rows' => 5,
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)]',
            ]
        ]);

        $this->addElement([
            'type' => 'Captcha',
            'name' => 'captcha',
            'attributes' => [
                'class' => 'w-full bg-transparent border h-[50px] px-4 focus:outline-0 focus:shadow-none',
                'required' => true,
                'data-ng-model' => 'captcha',
                'data-class' => 'float-left mb-[25px] col:float-none col:w-[calc(100%-25px)] captcha-form-group',
                'placeholder' => 'Captcha'
            ]
        ]);
        $this->addElement([
            'name' => 'reflect_csrf',
            'type' => 'csrf'
        ]);
        $this->addElement([
            'name' => 'send',
            'type' => 'Submit',
            'attributes' => [
                'value' => 'Send',
                'class' => 'bg-[#F78914] text-[#fff] inline-block py-[12px] px-[22px] border hover:text-[#F78914] border-transparent ] capitalize hover:bg-transparent hover:border-[#F78914]',
                'data-class' => 'col-12 col-sm-6 d-flex align-items-end',
            ]
        ]);
    }
}
