<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppTerms (Nhiệm kỳ)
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
     * Trạng thái (1: Hiện/Show, 0: Ẩn/Hide)
     * @var integer
     *
     * @ORM\Column(name="status", type="smallint", nullable=false)
     */
    protected $status = 1;


    /**
     * @var string
     *
     * @ORM\Column(name="alias", type="string", length=255, nullable=true)
     */
    protected $alias;

    /**
     * Thứ tự sắp xếp
     * @var integer
     *
     * @ORM\Column(name="ordering", type="smallint", nullable=true, options={"default":1})
     */
    protected $ordering = 1;


    // --- Getters ---

    /**
     * Get id
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get name
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Get status
     * @return integer
     */
    public function getStatus()
    {
        return $this->status;
    }

    // --- Setters ---

    /**
     * Set name
     * @param string $name
     * @return AppTerms
     */
    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Set status
     * @param integer $status
     * @return AppTerms
     */
    public function setStatus($status)
    {
        $this->status = $status;
        return $this;
    }

    public function getOrdering()
    {
        return $this->ordering;
    }
    public function setOrdering($ordering = null)
    {
        $this->ordering = $ordering;
        return $this;
    }

    public function getAlias(): ?string
    {
        return $this->alias;
    }

    public function setAlias(?string $alias): self
    {
        $this->alias = $alias;
        return $this;
    }
}
