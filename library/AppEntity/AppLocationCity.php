<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppLocationCity
 *
 * @ORM\Table(name="app_location_city")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_location_city")
 * 
 */
class AppLocationCity extends AbstractEntityModel{

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=true)
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="short_name", type="string", length=255, nullable=true)
     */
    protected $shortName;
    /**
     * @var string
     *
     * @ORM\Column(name="old_name", type="string", length=255, nullable=true)
     */
    protected $oldName;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=255, nullable=true)
     */
    protected $code;

    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint",  nullable=true)
     */
    protected $status;
    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer",  nullable=true,options={"default":"0"})
     */
    protected $ordering;

    /**
     * @var smallint
     *
     * @ORM\Column(name="is_default", type="smallint",  nullable=true)
     */
    protected $isDefault;

    /**
     * @var \AppEntity\AppLocationWard
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppLocationWard", mappedBy="city",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_location_ward")
     * @ORM\OrderBy({"id" = "ASC"})
     */
    protected $wards;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->wards = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set name.
     *
     * @param string|null $name
     *
     * @return AppLocationCity
     */
    public function setName($name = null)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name.
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set shortName.
     *
     * @param string|null $shortName
     *
     * @return AppLocationCity
     */
    public function setShortName($shortName = null)
    {
        $this->shortName = $shortName;

        return $this;
    }

    /**
     * Get shortName.
     *
     * @return string|null
     */
    public function getShortName()
    {
        return $this->shortName;
    }

    /**
     * Set oldName.
     *
     * @param string|null $oldName
     *
     * @return AppLocationCity
     */
    public function setOldName($oldName = null)
    {
        $this->oldName = $oldName;

        return $this;
    }

    /**
     * Get oldName.
     *
     * @return string|null
     */
    public function getOldName()
    {
        return $this->oldName;
    }

    /**
     * Set code.
     *
     * @param string|null $code
     *
     * @return AppLocationCity
     */
    public function setCode($code = null)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code.
     *
     * @return string|null
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppLocationCity
     */
    public function setStatus($status = null)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status.
     *
     * @return int|null
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set ordering.
     *
     * @param int|null $ordering
     *
     * @return AppLocationCity
     */
    public function setOrdering($ordering = null)
    {
        $this->ordering = $ordering;

        return $this;
    }

    /**
     * Get ordering.
     *
     * @return int|null
     */
    public function getOrdering()
    {
        return $this->ordering;
    }

    /**
     * Set isDefault.
     *
     * @param int|null $isDefault
     *
     * @return AppLocationCity
     */
    public function setIsDefault($isDefault = null)
    {
        $this->isDefault = $isDefault;

        return $this;
    }

    /**
     * Get isDefault.
     *
     * @return int|null
     */
    public function getIsDefault()
    {
        return $this->isDefault;
    }

    /**
     * Add ward.
     *
     * @param \AppEntity\AppLocationWard $ward
     *
     * @return AppLocationCity
     */
    public function addWard(\AppEntity\AppLocationWard $ward)
    {
        $this->wards[] = $ward;

        return $this;
    }

    /**
     * Remove ward.
     *
     * @param \AppEntity\AppLocationWard $ward
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeWard(\AppEntity\AppLocationWard $ward)
    {
        return $this->wards->removeElement($ward);
    }

    /**
     * Get wards.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getWards()
    {
        return $this->wards;
    }
}
