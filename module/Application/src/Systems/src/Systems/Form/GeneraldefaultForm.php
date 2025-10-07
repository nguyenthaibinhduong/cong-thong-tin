<?php

namespace Application\Systems\Form;

use Laminas\Form\Form;

class GeneraldefaultForm extends Form {

    public function __construct() {
        // we want to ignore the name passed
        parent::__construct('Form');
        $this->add(array(
                    'name' => 'sitename',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Site Name',
                    ),
                    'attributes' => array(
                        'class' => 'form-control required',
                        'placeholder' => 'Minara',
                        'data-class' => 'col-sm-12'
                    )
                ))
                ->add(array(
                    'name' => 'server_url',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Home Url',
                    ),
                    'attributes' => array(
                        'class' => 'form-control required',
                        'placeholder' => 'http://yoursite.com',
                        'data-class' => 'col-sm-12'
                    )
                ))
                ->add(array(
                    'name' => 'sitedesc',
                    'type' => 'Textarea',
                    'options' => array(
                        'label' => 'Site Description',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Site Description',
                        'data-class' => 'col-sm-12'
                    )
                ))
                ->add(array(
                    'name' => 'sitemode',
                    'type' => 'Select',
                    'options' => array(
                        'label' => 'Chế độ website',
                        'value_options'=>[
                            1=>'Bình thường',
                            2=>'Màu xám (quốc tang)',
                            -1=>'Bảo trì'
                        ]
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'data-desc' => 'Khi chuyển sang chế độ bảo trì, Frontend sẽ được chuyển sang thông báo đang bảo trì',
                        'data-class' => 'col-sm-12'
                    )
                ))
                ->add(array(
                    'name' => 'divider1',
                    'type' => 'hidden',
                    'options' => array(
                        'label' => 'Email Configuration',
                    ),
                    'attributes' => array(
                        'class' => 'divider',
                    )
                ))
                ->add(array(
                    'name' => 'send_email_enable',
                    'type' => 'select',
                    'options' => array(
                        'label' => 'Send Email Enabled',
                        'value_options' => [0 => 'Disable', 1 => 'Enable', 2 => 'Testing']
                    ),
                    'attributes' => array(
                        'class' => 'form-control selectpicker',
                         'data-desc' => 'When select testing, all email sent to Bcc email set at the below <a href="/admin/systems/send-test-email">Test email</a>',
                        'value' => 1
                    )
                ))
                ->add(array(
                    'name' => 'smtp_host',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'SMTP host',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'smtp.gmail.com',
                    )
                ))
                ->add(array(
                    'name' => 'smtp_username',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'SMTP Username',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => '',
                    )
                ))
                ->add(array(
                    'name' => 'smtp_password',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'SMTP password',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'autocomplete' => 'off',
                        'placeholder' => '',
                    )
                ))
                ->add(array(
                    'name' => 'smtp_port',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'SMTP Port',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => '',
                    )
                ))
                ->add(array(
                    'name' => 'smtp_type',
                    'type' => 'Select',
                    'options' => array(
                        'label' => 'SMTP Type',
                        'value_options' => array(
                            'ssl' => 'SSL',
                            'tls' => 'TLS'
                        ),
                        'empty_option' => '--- Please choose ---'
                    ),
                    'attributes' => array(
                        'class' => 'form-control selectpicker',
                    )
                ))
                ->add(array(
                    'name' => 'default_from',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'From',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'hi@yourdomain.com',
                    )
                ))
                ->add(array(
                    'name' => 'default_bcc',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Bcc',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'customer-care@yourdomain.com',
                    )
                ))
                ->add(array(
                    'name' => 'divider2',
                    'type' => 'hidden',
                    'options' => array(
                        'label' => 'Contact Infomation',
                    ),
                    'attributes' => array(
                        'class' => 'divider',
                    )
                ))
                ->add(array(
                    'name' => 'contactname',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Contact Name',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Contact Name',
                    )
                ))
                ->add(array(
                    'name' => 'contactemail',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Contact Email',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'contact@yourdomain.com',
                    )
                ))
                ->add(array(
                    'name' => 'contactphone',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Contact Phone',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => '0988888888',
                    )
                ))
                ->add(array(
                    'name' => 'shortaddress',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Địa chỉ rút gọn',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Contact Address',
                    )
                ))
                ->add(array(
                    'name' => 'contactaddress',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Contact Address',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Contact Address',
                    )
                ))
                ->add(array(
                    'name' => 'contactOfficeAddress',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Office Address',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Office Address',
                    )
                ))
                ->add(array(
                    'name' => 'hotline',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Hotline',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Hotline',
                    )
                ))
                ->add(array(
                    'name' => 'gmapkey',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Google Api Key',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'rows' => 5,
                        'data-class' => 'col-xs-12',
                        'placeholder' => 'Google Map',
                    )
                ))
                ->add(array(
                    'name' => 'divider3',
                    'type' => 'hidden',
                    'options' => array(
                        'label' => 'Social',
                    ),
                    'attributes' => array(
                        'class' => 'divider',
                    )
                ))
                ->add(array(
                    'name' => 'facebook',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Fanpage Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Fanpage Link',
                    )
                ))
                ->add(array(
                    'name' => 'linkedin',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Linkedin Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Linkedin Link',
                    )
                ))
                ->add(array(
                    'name' => 'twitter',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Twitter Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Twitter Link',
                    )
                ))
                ->add(array(
                    'name' => 'instagram',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Instagram Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Instagram Link',
                    )
                ))
                ->add(array(
                    'name' => 'pinterest',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Pinterest Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Pinterest Link',
                    )
                ))
                ->add(array(
                    'name' => 'youtube',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Youtube channel Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Youtube channel Link',
                    )
                ))
                ->add(array(
                    'name' => 'tiktok',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Tiktok Link',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => 'Tiktok Link',
                    )
                ))
                ->add(array(
                    'name' => 'divider4',
                    'type' => 'hidden',
                    'options' => array(
                        'label' => 'SEO Configuration',
                    ),
                    'attributes' => array(
                        'class' => 'divider',
                    )
                ))
//                ->add(array(
//                    'name' => 'metadesc',
//                    'type' => 'Textarea',
//                    'options' => array(
//                        'label' => 'Meta Description',
//                    ),
//                    'attributes' => array(
//                        'class' => 'form-control countchar',
//                        'rows' => 5,
//                        'data-class' => 'col-xs-12 col-sm-6',
//                        'placeholder' => 'Meta Description',
//                    )
//                ))
                ->add(array(
                    'name' => 'metakey',
                    'type' => 'Textarea',
                    'options' => array(
                        'label' => 'MetaKey',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'rows' => 5,
                        'data-class' => 'col-xs-12 col-sm-12',
                        'placeholder' => 'Meta Key',
                    )
                ))
                ->add(array(
                    'name' => 'copyright',
                    'type' => 'Textarea',
                    'options' => array(
                        'label' => 'Copyright',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'rows' => 5,
                        'data-class' => 'col-xs-12',
                        'placeholder' => 'Copyright',
                    )

//        ))->add(array(
//            'name' => 'facebookapp',
//            'type' => 'Text',
//            'options' => array(
//                'label' => 'Facebook Application ID',
//            ),
//            'attributes' => array(
//                'class' => 'form-control',
//                'data-desc' => 'Use to share/ comment the post',
//            )
//        ))->add(array(
//            'name' => 'api_key',
//            'type' => 'Text',
//            'options' => array(
//                'label' => 'Api Key (use for api)',
//            ),
//            'attributes' => array(
//                'class' => 'form-control',
//                'data-desc' => 'The app need send this and Api secret to verify generate one at <a href="https://passwordsgenerator.net/" target="_blank">here</a>',
//                'placeholder' => 'ex: gMpsvU5rB35DGvFS',
//                'value' => 'gMpsvU5rB35DGvFS'
//            )
//        ))->add(array(
//            'name' => 'api_secret',
//            'type' => 'Text',
//            'options' => array(
//                'label' => 'Api secret (use for api)',
//            ),
//            'attributes' => array(
//                'class' => 'form-control',
//                'data-desc' => 'The app need send this and Api key to verify generate one at <a href="https://passwordsgenerator.net/" target="_blank">here</a>',
//                'placeholder' => 'ex: wbhZDkHjLxp9DzJPwgSwd2ch6rKM9sAS',
//                'value' => 'wbhZDkHjLxp9DzJPwgSwd2ch6rKM9sAS'
//            )
                ))
                ->add(array(
                    'name' => 'divider5',
                    'type' => 'hidden',
                    'options' => array(
                        'label' => 'Cache Configuration',
                    ),
                    'attributes' => array(
                        'class' => 'divider',
                    )
                ))
                ->add(array(
                    'name' => 'cacheenable',
                    'type' => 'select',
                    'options' => array(
                        'label' => 'Cache Enable',
                        'value_options' => [0 => 'Disable', 1 => 'Enable']
                    ),
                    'attributes' => array(
                        'class' => 'form-control selectpicker',
                    )
                ))
                ->add(array(
                    'name' => 'cachetime',
                    'type' => 'Text',
                    'options' => array(
                        'label' => 'Cache Time (second)',
                    ),
                    'attributes' => array(
                        'class' => 'form-control',
                        'placeholder' => '3600',
                    )
//        ))->add(array(
//            'name' => 'leadapi',
//            'type' => 'Text',
//            'options' => array(
//                'label' => 'Lead api odoo',
//            ),
//            'attributes' => array(
//                'class' => 'form-control',
//                'placeholder' => 'https://odoo.minara.vn/minara/crm/create_lead',
//            )
        ));
    }

}
