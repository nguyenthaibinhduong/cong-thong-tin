<?php

declare(strict_types=1);

namespace Application\Delegates\Form;

use AppKernel\Form\AbstractForm;

class Term extends AbstractForm
{

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = [], $allowApprove = false)
    {
        {
            parent::__construct($em, null, $config);
            $statuses = $config['settings']['postcategory-statuses'];

            $this->addElement(['name' => 'id', 'type' => 'hidden']);

            $this->addElement([
                'name' => 'name',
                'options' => ['label' => 'Term Name'],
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
                    'label' => 'Status',
                    'value_options' => $statuses
                ],
                'attributes' => ['data-col' => 'right']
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
}