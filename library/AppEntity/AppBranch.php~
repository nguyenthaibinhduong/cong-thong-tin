<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppBranch
 *
 * @ORM\Table(name="app_branch")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_branch")
 */
class AppBranch extends AbstractEntityModel{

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
     * @ORM\Column(name="name", type="text", nullable=true)
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="address", type="text", nullable=true)
     */
    protected $address;
    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string",length=2048, nullable=true)
     */
    protected $phone;
    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string",length=2048, nullable=true)
     */
    protected $email;
    /**
     * @var smallint
     *
     * @ORM\Column(name="region", type="smallint", nullable=true)
     */
    protected $region;
    /**
     * @var string
     *
     * @ORM\Column(name="gmap", type="text", nullable=true)
     */
    protected $gmap;
    /**
     * @var string
     *
     * @ORM\Column(name="gmap_link", type="text", nullable=true)
     */
    protected $gmapLink;
    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true)
     */
    protected $status;
    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true)
     */
    protected $ordering;
    /**
     * @var string
     *
     * @ORM\Column(name="main_system", type="string",length=255, nullable=true, options={"default":""})
     */
    protected $mainSystem = '';
    /**
     * @var string
     * các hệ thống tham gia
     * Lưu dạng string như sau: _nongsan_bds_tram_: '_'.implode('_',systemIds).'_'
     *
     * @ORM\Column(name="join_systems", type="string",length=1024, nullable=true, options={"default":""})
     */
    protected $joinSystems = '';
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
     * @param string $name
     *
     * @return AppBranch
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set address.
     *
     * @param string|null $address
     *
     * @return AppBranch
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
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppBranch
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
     * Set email.
     *
     * @param string|null $email
     *
     * @return AppBranch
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
     * Set region.
     *
     * @param int|null $region
     *
     * @return AppBranch
     */
    public function setRegion($region = null)
    {
        $this->region = $region;

        return $this;
    }

    /**
     * Get region.
     *
     * @return int|null
     */
    public function getRegion()
    {
        return $this->region;
    }

    /**
     * Set gmap.
     *
     * @param string|null $gmap
     *
     * @return AppBranch
     */
    public function setGmap($gmap = null)
    {
        $this->gmap = $gmap;

        return $this;
    }

    /**
     * Get gmap.
     *
     * @return string|null
     */
    public function getGmap()
    {
        return $this->gmap;
    }

    /**
     * Set gmapLink.
     *
     * @param string|null $gmapLink
     *
     * @return AppBranch
     */
    public function setGmapLink($gmapLink = null)
    {
        $this->gmapLink = $gmapLink;

        return $this;
    }

    /**
     * Get gmapLink.
     *
     * @return string|null
     */
    public function getGmapLink()
    {
        return $this->gmapLink;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppBranch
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
     * @return AppBranch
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
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppBranch
     */
    public function setMainSystem($mainSystem = null)
    {
        $this->mainSystem = $mainSystem;

        return $this;
    }

    /**
     * Get mainSystem.
     *
     * @return string|null
     */
    public function getMainSystem()
    {
        return $this->mainSystem;
    }

    /**
     * Set joinSystems.
     *
     * @param string|null $joinSystems
     *
     * @return AppBranch
     */
    public function setJoinSystems($joinSystems = null)
    {
        $this->joinSystems = $joinSystems;

        return $this;
    }

    /**
     * Get joinSystems.
     *
     * @return string|null
     */
    public function getJoinSystems()
    {
        return $this->joinSystems;
    }
}
