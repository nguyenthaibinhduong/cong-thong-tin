<?php

namespace Application\Delegates\Form;

use AppKernel\Form\AbstractForm;
use AppEntity\AppTerms;
use AppEntity\AppCommittees;

class Delegate extends AbstractForm
{

    /**
     *
     * @var Doctrine\ORM\EntityManager; 
     */
    public function __construct($em = null, $item = null, $config = [], $allowApprove = false)
    { 
        parent::__construct($em, null, $config);
        $statuses = $config['settings']['postcategory-statuses'];


        $isRoot = true;
        $status = $item?->getStatus() ?? null;

        $this->addElement(['name' => 'id', 'type' => 'hidden'])
            ->addElement(['name' => 'term', 'type' => 'hidden']);

        // ========== BÊN TRÁI (LEFT COLUMN) ==========
        $this->addElement([
            'name' => 'name',
            'options' => ['label' => 'Delegate Full Name'],
            'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
        ])
            ->addElement([
                'name' => 'position',
                'options' => ['label' => 'Current Position'],
                'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
            ])
            
            // TERMS (Nhiệm kỳ) - Đã chuyển sang cột trái (col-sm-6)
            ->addElement([
                'name' => 'terms',
                'type' => 'Select',
                'options' => ['label' => 'Terms', 'value_options' => 'getTermOptions'],
                'attributes' => [
                    'data-class' => 'col-xs-12 col-sm-6', // Dùng col-sm-6 để đặt cạnh Committees
                    'multiple' => true,
                    'data-live-search' => 1,
                    'data-size' => 8,
                ]
            ])
            
            // COMMITTEES (Ban/Ủy ban) - MỚI, đặt cạnh Terms (col-sm-6)
            ->addElement([
                'name' => 'committees',
                'type' => 'Select',
                'options' => ['label' => 'Committees', 'value_options' => 'getCommitteeOptions'],
                'attributes' => [
                    'data-class' => 'col-xs-12 col-sm-6', // Dùng col-sm-6 để đặt cạnh Terms
                    'multiple' => true,
                    'data-live-search' => 1,
                    'data-size' => 8,
                ]
            ])


            ->addElement([
                'name' => 'dateOfBirth',
                'type' => 'Text',
                'options' => ['label' => 'Date of Birth'],
                'attributes' => [
                    'placeholder' => 'dd-mm-YYYY',
                    'class' => 'form-control datepicker',
                    'data-format' => 'dd-mm-yyyy',
                    'data-class' => 'col-xs-12 col-sm-6'
                ]
            ])
            ->addElement([
                'name' => 'birthPlace',
                'options' => ['label' => 'Birth Place / Origin'],
                'attributes' => ['data-class' => 'col-xs-12 col-sm-6']
            ])
            ->addElement([
                'name' => 'educationLevel',
                'type' => 'textarea',
                'options' => ['label' => 'Education Level'],
                'attributes' => ['data-class' => 'col-xs-12'] // Toàn bộ chiều rộng bên trái
            ]);
            
        // ========== BÊN PHẢI (RIGHT COLUMN) ==========
        $this->addElement([
            'name' => 'ordering',
            'type' => 'number',
            'options' => ['label' => 'Order / Sorting Index'],
            'attributes' => [
                'data-class' => 'col-xs-12 col-sm-12',
                'min' => '1',
                'value' => 1,
                'data-col' => 'right'
            ]
        ])
            ->addElement([
                'name' => 'level',
                'type' => 'number',
                'options' => ['label' => 'Hierarchy Level'],
                'attributes' => [
                    'data-class' => 'col-xs-12 col-sm-12',
                    'min' => '1',
                    'value' => 1,
                    'data-col' => 'right'
                ]
            ])
            ->addElement([
                'name' => 'image',
                'type' => 'File',
                'options' => ['label' => 'Feature Image'],
                'attributes' => ['data-col' => 'right']
            ])
            ->addElement([
                'name' => 'status',
                'type' => 'Select',
                'options' => [
                    'label' => 'Status',
                    'value_options' => $statuses
                ],
                'attributes' => ['data-col' => 'right']
            ]);
    }


}