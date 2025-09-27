<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppAddress
 *
 * @ORM\Table(name="app_address")
 * @ORM\Entity
 * @ORM\Cache(usage="NONSTRICT_READ_WRITE", region="app_address")
 */
class AppAddress extends AbstractEntityModel {

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var text
     *
     * @ORM\Column(name="name", type="text", nullable=true)
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="postcode", type="string",length=255, nullable=true)
     */
    protected $postcode;

    /**
     * @var string
     *
     * @ORM\Column(name="country_code",type="string",length=30, nullable=true)
     */
    protected $countryCode;

    /**
     * @var text
     *
     * @ORM\Column(name="phone", type="text", nullable=true)
     */
    protected $phone;

    /**
     * @var text
     *
     * @ORM\Column(name="address", type="text", nullable=true)
     */
    protected $address;

    /**
     * @var \AppEntity\AppCustomers
     * Người bán
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="owner", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $owner;

    /**
     * @var \AppEntity\AppLocationCity
     * Người bán
     * @ORM\ManyToOne(targetEntity="AppEntity\AppLocationCity")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="city", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $city;

    /**
     * @var smallint
     *
     * @ORM\Column(name="is_default", type="smallint",  nullable=true)
     */
    protected $isDefault;

    /**
     * @var string
     *
     * @ORM\Column(name="lat", type="string",length=50, nullable=true)
     */
    protected $lat;

    /**
     * @var string
     *
     * @ORM\Column(name="lng", type="string",length=50, nullable=true)
     */
    protected $lng;

    /**
     * @var smallint
     * 1: Business registration address => địa chỉ đăng ký kinh doanh
     * 2: Địa chỉ shop
     * 3: Địa chỉ giao hàng
     * @ORM\Column(name="type", type="smallint",  nullable=true)
     */
    protected $type;

    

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
     * @return AppAddress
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
     * Set postcode.
     *
     * @param string|null $postcode
     *
     * @return AppAddress
     */
    public function setPostcode($postcode = null)
    {
        $this->postcode = $postcode;

        return $this;
    }

    /**
     * Get postcode.
     *
     * @return string|null
     */
    public function getPostcode()
    {
        return $this->postcode;
    }

    /**
     * Set countryCode.
     *
     * @param string|null $countryCode
     *
     * @return AppAddress
     */
    public function setCountryCode($countryCode = null)
    {
        $this->countryCode = $countryCode;

        return $this;
    }

    /**
     * Get countryCode.
     *
     * @return string|null
     */
    public function getCountryCode()
    {
        return $this->countryCode;
    }

    /**
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppAddress
     */
    public function setPhone($phone = null)
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Get phone.
     *
     * @return string|null
     */
    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * Set address.
     *
     * @param string|null $address
     *
     * @return AppAddress
     */
    public function setAddress($address = null)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * Get address.
     *
     * @return string|null
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Set isDefault.
     *
     * @param int|null $isDefault
     *
     * @return AppAddress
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
     * Set lat.
     *
     * @param string|null $lat
     *
     * @return AppAddress
     */
    public function setLat($lat = null)
    {
        $this->lat = $lat;

        return $this;
    }

    /**
     * Get lat.
     *
     * @return string|null
     */
    public function getLat()
    {
        return $this->lat;
    }

    /**
     * Set lng.
     *
     * @param string|null $lng
     *
     * @return AppAddress
     */
    public function setLng($lng = null)
    {
        $this->lng = $lng;

        return $this;
    }

    /**
     * Get lng.
     *
     * @return string|null
     */
    public function getLng()
    {
        return $this->lng;
    }

    /**
     * Set type.
     *
     * @param int|null $type
     *
     * @return AppAddress
     */
    public function setType($type = null)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type.
     *
     * @return int|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set owner.
     *
     * @param \AppEntity\AppCustomers|null $owner
     *
     * @return AppAddress
     */
    public function setOwner(?\AppEntity\AppCustomers $owner = null)
    {
        $this->owner = $owner;

        return $this;
    }

    /**
     * Get owner.
     *
     * @return \AppEntity\AppCustomers|null
     */
    public function getOwner()
    {
        return $this->owner;
    }

    /**
     * Set city.
     *
     * @param \AppEntity\AppLocationCity|null $city
     *
     * @return AppAddress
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
