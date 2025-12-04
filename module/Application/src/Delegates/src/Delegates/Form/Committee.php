<?php

namespace Application\Committees\Form;

use AppKernel\Form\AbstractForm;

class Committee extends AbstractForm
{
    /**
     * Constructor
     * @param Doctrine\ORM\EntityManager $em
     * @param object $item
     * @param array $config
     */
    public function __construct($em = null, $item = null, $config = [])
    {
        parent::__construct($em, null, $config);

        // Lấy danh sách trạng thái từ config (giả định có 'statuses' trong settings)
        $statuses = $config['settings']['statuses'] ?? ['1' => 'Show/Hiện', '0' => 'Hide/Ẩn'];

        $this->addElement(['name' => 'id', 'type' => 'hidden']);

        $this->addElement([
            'name' => 'name',
            'type' => 'Text',
            'options' => ['label' => 'Phòng Ban / Tổ chức'],
            'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
        ])
            ->addElement([
                'name' => 'alias',
                'options' => ['label' => 'Alias'],
                'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
            ])
            ->addElement([
                'name' => 'status',
                'type' => 'Select',
                'options' => [
                    'label' => 'Trạng thái',
                    'value_options' => $statuses
                ],
                'attributes' => ['data-col' => 'right', 'data-class' => 'col-xs-12 col-sm-12']
            ])
            ->addElement([
                'name' => 'ordering',
                'type' => 'number',
                'options' => ['label' => 'Ordering'],
                'attributes' => [
                    'data-class' => 'col-xs-12 col-sm-12',
                    'min' => '1',
                    'value' => 1,
                    'data-col' => 'right'
                ]
            ]);
    }
}
