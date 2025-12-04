<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppCommittees (Ban/Ủy ban của Đại biểu)
 *
 * @ORM\Table(name="app_committees")
 * @ORM\Entity
 * @ORM\HasLifecycleCallbacks
 * @ORM\Cache(usage="READ_WRITE", region="app_committees")
 */
class AppCommittees extends AbstractEntityModel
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
     * Tên Ban (ví dụ: "Ban Pháp chế", "Ban Kinh tế")
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    protected $name;

    /**
     * Trạng thái (1: Hiện/Show, 0: Ẩn/Hide)
     * @var integer
     *
     * @ORM\Column(name="status", type="smallint", nullable=false, options={"default":1})
     */
    protected $status = 1;

    /**
     * @var string
     *
     * @ORM\Column(name="alias", type="string", length=255, nullable=true)
     */
    protected $alias;

    /**
     * Ngày tạo record
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime", nullable=false)
     */
    protected $createdAt;


        // --- BỔ SUNG: Thứ tự sắp xếp ---
    /**
     * Thứ tự sắp xếp
     * @var integer
     *
     * @ORM\Column(name="ordering", type="smallint", nullable=true, options={"default":1})
     */
    protected $ordering = 1;

    /**
     * @ORM\PrePersist
     */
    public function prePersist()
    {
        if (empty($this->createdAt)) {
            $this->createdAt = new \DateTime();
        }
    }

    // --- Getters ---

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    // --- Setters ---

    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

    public function setStatus($status)
    {
        $this->status = $status;
        return $this;
    }

    public function setCreatedAt(\DateTime $createdAt)
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    // --- Thứ tự sắp xếp ---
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
