<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppLocationWard
 *
 * @ORM\Table(name="app_location_ward")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_location_ward")
 * 
 */
class AppLocationWard extends AbstractEntityModel{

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
     * @ORM\Column(name="code", type="string", length=255, nullable=true)
     */
    protected $code;
    /**
     * @var \AppEntity\AppLocationCity
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppLocationCity",inversedBy="wards")
     * @ORM\Cache(usage="READ_WRITE", region="app_location_city")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="city", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $city;
     /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint",  nullable=true)
     */
    protected $status;
    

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
     * @return AppLocationWard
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
     * @return AppLocationWard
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
     * Set code.
     *
     * @param string|null $code
     *
     * @return AppLocationWard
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
     * @return AppLocationWard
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
     * Set city.
     *
     * @param \AppEntity\AppLocationCity|null $city
     *
     * @return AppLocationWard
     */
    public function setCity(?\AppEntity\AppLocationCity $city = null)
    {
        $this->city = $city;

        return $this;
    }

    /**
     * Get city.
     *
     * @return \AppEntity\AppLocationCity|null
     */
    public function getCity()
    {
        return $this->city;
    }
}
