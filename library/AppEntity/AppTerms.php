<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppTerms
 *
 * @ORM\Table(name="app_terms")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_terms")
 */
class AppTerms extends AbstractEntityModel
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * Tên nhiệm kỳ (ví dụ: "Nhiệm kỳ 2021-2026")
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    protected $name;

    /**
     * Ngày bắt đầu nhiệm kỳ
     * @var \DateTime
     *
     * @ORM\Column(name="start_date", type="date", nullable=true)
     */
    protected $startDate;

    /**
     * Ngày kết thúc nhiệm kỳ
     * @var \DateTime
     *
     * @ORM\Column(name="end_date", type="date", nullable=true)
     */
    protected $endDate;

    // ... Các getters và setters cơ bản cho các thuộc tính trên
    
    // Ví dụ Getter cho Name
    public function getName()
    {
        return $this->name;
    }
}