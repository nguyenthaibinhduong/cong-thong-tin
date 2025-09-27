<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class Test extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $item = null, $config = []) {
        parent::__construct('test',$em,$item,$config);
        $this->addElement(['name'=>'id','type'=>'hidden']);
        $this->addElement(['name'=>'name','type'=>'text','options'=>['label'=>'Fullname'],'attributes'=>['data-class'=>'col-12 col-sm-4']]);
//        $this->addElement(['name'=>'email','type'=>'email','options'=>['label'=>'Email'],'attributes'=>['data-class'=>'col-12 col-sm-4']]);
//        $this->addElement(['name'=>'tel','type'=>'tel','options'=>['label'=>'Phone'],'attributes'=>['data-class'=>'col-12 col-sm-4']]);
//        $this->addElement(['name'=>'checkboxtest','type'=>'checkbox','options'=>['label'=>'Đồng ý?']]);
//        $this->addElement(['name'=>'checkboxtest2','type'=>'checkboxes','options'=>['label'=>'MultiCheckbox','value_options'=>[1=>'OK',2=>'Không OK',3=>'Trung gian']]]);
//        $this->addElement(['name'=>'select2','type'=>'select','options'=>['label'=>'Selectbox','value_options'=>[1=>'OK',2=>'Không OK',3=>'Trung gian']]]);
//        $this->addElement(['name'=>'radiotest','type'=>'radio','options'=>['label'=>'Radio','value_options'=>[1=>'OK',2=>'Không OK',3=>'Trung gian']]]);
//        $this->addElement(['name'=>'captcha2','type'=>'captcha','options'=>['label'=>'Captcha']]);
//        $this->addElement(['name'=>'date','type'=>'date']);
//        $this->addElement(['name'=>'Collection','type'=>'Collection']);
        $this->addElement(['name'=>'time','type'=>'week','attributes'=>['data-col'=>'right']]);
        $this->addElement(['name'=>'number','type'=>'color','attributes'=>['data-col'=>'right']]);
//        $this->addElement(['name'=>'csrf','type'=>'csrf']);
    }

    public function getAuthorOptions() {
        if (!$this->em):
            return ['' => 'Choose a author'];
        endif;
        $qb = $this->em->getRepository('AppEntity\AppCustomers')
                ->createQueryBuilder('a')
                ->setMaxResults(1000)
                ->addOrderBy('a.id', 'desc')
                ->select('a.id,a.name');
        $datas = $qb->getQuery()->getResult();
        $result = ['' => 'Chọn tác giả'];
        if ($datas):
            foreach ($datas as $data):
                $result[$data['id']] = $data['name'];
            endforeach;
        endif;

        return $result;
    }
}
