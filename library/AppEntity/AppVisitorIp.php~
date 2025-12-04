<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * Class AppVisitorIp
 * @ORM\Table(name="app_visitor_ip", options={"comment":"Bảng thống kê số lượng người xem theo IP"})
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_visitor_ip")
 */
class AppVisitorIp extends AbstractEntityModel {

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
     * @ORM\Column(name="ip",  type="string", length=40, nullable=true)
     */
    protected $ip;

    /**
     * @var integer
     *
     * @ORM\Column(name="total",  type="integer", nullable=true)
     */
    protected $total;

    /**
     * @var string
     *
     * @ORM\Column(name="city",  type="string", length=100, nullable=true)
     */
    protected $city;

    /**
     * @var string
     * // thông tin KH có thể bổ sung sau đó
     *
     * @ORM\Column(name="name",  type="string", length=512, nullable=true)
     */
    protected $name;

    /**
     * @var string
     *
     * // thông tin KH có thể bổ sung sau đó
     * @ORM\Column(name="email",  type="string", length=512, nullable=true)
     */
    protected $email;

    /**
     * @var string
     * // thông tin KH có thể bổ sung sau đó
     * @ORM\Column(name="phone",  type="string", length=512, nullable=true)
     */
    protected $phone;

    /**
     * @var string
     *
     * @ORM\Column(name="country",  type="string", length=100, nullable=true)
     */
    protected $country;

    /**
     * @var string
     *
     * @ORM\Column(name="full_address",  type="string", length=1024, nullable=true)
     */
    protected $fullAddress;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="last_view_date", type="datetime", nullable=true, unique=false)
     */
    protected $lastViewDate;

    /**
     * Get id.
     *
     * @return int
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set ip.
     *
     * @param string|null $ip
     *
     * @return AppVisitorIp
     */
    public function setIp($ip = null) {
        $this->ip = $ip;

        return $this;
    }

    /**
     * Get ip.
     *
     * @return string|null
     */
    public function getIp() {
        return $this->ip;
    }

    /**
     * Set total.
     *
     * @param int|null $total
     *
     * @return AppVisitorIp
     */
    public function setTotal($total = null) {
        $this->total = $total;

        return $this;
    }

    /**
     * Get total.
     *
     * @return int|null
     */
    public function getTotal() {
        return $this->total;
    }

    /**
     * Set city.
     *
     * @param string|null $city
     *
     * @return AppVisitorIp
     */
    public function setCity($city = null) {
        $this->city = $city;

        return $this;
    }

    /**
     * Get city.
     *
     * @return string|null
     */
    public function getCity() {
        return $this->city;
    }

    /**
     * Set country.
     *
     * @param string|null $country
     *
     * @return AppVisitorIp
     */
    public function setCountry($country = null) {
        $this->country = $country;

        return $this;
    }

    /**
     * Get country.
     *
     * @return string|null
     */
    public function getCountry() {
        return $this->country;
    }

    /**
     * Set fullAddress.
     *
     * @param string|null $fullAddress
     *
     * @return AppVisitorIp
     */
    public function setFullAddress($fullAddress = null) {
        $this->fullAddress = $fullAddress;

        return $this;
    }

    /**
     * Get fullAddress.
     *
     * @return string|null
     */
    public function getFullAddress() {
        return $this->fullAddress;
    }

    /**
     * Set lastViewDate.
     *
     * @param \DateTime|null $lastViewDate
     *
     * @return AppVisitorIp
     */
    public function setLastViewDate($lastViewDate = null) {
        $this->lastViewDate = $lastViewDate;

        return $this;
    }

    /**
     * Get lastViewDate.
     *
     * @return \DateTime|null
     */
    public function getLastViewDate() {
        return $this->lastViewDate;
    }

    /**
     * Set name.
     *
     * @param string|null $name
     *
     * @return AppVisitorIp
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
     * Set email.
     *
     * @param string|null $email
     *
     * @return AppVisitorIp
     */
    public function setEmail($email = null)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get email.
     *
     * @return string|null
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppVisitorIp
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
}
