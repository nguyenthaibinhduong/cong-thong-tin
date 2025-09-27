<?php

namespace Application\Posts\Form;

use AppKernel\Form\AbstractForm;

class Comment extends AbstractForm {

    /**
     *
     * @var Doctrine\ORM\EntityManager;
     */
    public function __construct($em = null, $item = null, $config = []) {
       
        parent::__construct($em, $item, $config);
        $types = $config['settings']['comment-types'] ?? [];
        $statuses = $config['settings']['comment-statuses'] ?? [];
        $stars = $config['settings']['rating-stars'] ?? [];

        $isDisabled = !!$item;
        $this->addElement(['name' => 'id', 'type' => 'hidden'])
                ->addElement([
                    'name' => 'createdBy',
                    'type' => 'select',
                    'options' => ['label' => 'Customers', 'value_options' => 'getCustomerOptions'],
                    'attributes' => ['disabled' => $isDisabled, 'data-class' => 'col-12 col-sm-6']
                ])
                ->addElement([
                    'name' => 'createdName',
                    'type' => 'text',
                    'options' => ['label' => 'Tên khách ẩn danh'],
                    'attributes' => ['disabled' => $isDisabled, 'data-class' => 'col-12 col-sm-6']
                ])
                ->addElement([
                    'name' => 'phone',
                    'type' => 'tel',
                    'options' => ['label' => 'SĐT khách ẩn danh'],
                    'attributes' => ['disabled' => $isDisabled, 'data-class' => 'col-12 col-sm-6']
                ])
                ->addElement([
                    'name' => 'email',
                    'type' => 'email',
                    'options' => ['label' => 'Email khách ẩn danh'],
                    'attributes' => ['disabled' => $isDisabled, 'data-class' => 'col-12 col-sm-6']
                ])
                ->addElement([
                    'name' => 'type',
                    'type' => 'select',
                    'options' => ['label' => 'Type', 'value_options' => $types],
                    'attributes' => [
                        'disabled' => $isDisabled,
                        'data-col' => 'right',
                    ]
                ])
                ->addElement([
                    'name' => 'status',
                    'type' => 'select',
                    'options' => ['label' => 'Status', 'value_options' => $statuses],
                    'attributes' => ['disabled' => $isDisabled, 'data-col' => 'right']
                ])
                ->addElement([
                    'name' => 'rating',
                    'type' => 'select',
                    'options' => ['label' => 'Rating', 'value_options' => $stars],
                    'attributes' => [ 'data-col' => 'right','data-desc' => 'Loại "Trả lời" sẽ không có điểm đánh giá']
                ])
                ->addElement(
                        [
                            'name' => 'content',
                            'type' => 'Textarea',
                            'options' => ['label' => 'Content'],
                        ]
                );
    }
}
