<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppPartners
 *
 * @ORM\Table(name="app_partners")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_partners")
 */
class AppPartners extends AbstractEntityModel{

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
     * @ORM\Column(name="name",  type="string",length=255, nullable=true)
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="homepage",  type="string",length=2048, nullable=true)
     */
    protected $homepage;
    
    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=false)
     */
    protected $status;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=false)
     */
    protected $ordering;

    /**
     * @ORM\Column(name="image", type="text",  precision=0, scale=0, nullable=true, unique=false)
     */
    protected $image;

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
     * @param string|null $name
     *
     * @return AppPartners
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
     * Set homepage.
     *
     * @param string|null $homepage
     *
     * @return AppPartners
     */
    public function setHomepage($homepage = null)
    {
        $this->homepage = $homepage;

        return $this;
    }

    /**
     * Get homepage.
     *
     * @return string|null
     */
    public function getHomepage()
    {
        return $this->homepage;
    }

    /**
     * Set status.
     *
     * @param int $status
     *
     * @return AppPartners
     */
    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status.
     *
     * @return int
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set ordering.
     *
     * @param int $ordering
     *
     * @return AppPartners
     */
    public function setOrdering($ordering)
    {
        $this->ordering = $ordering;

        return $this;
    }

    /**
     * Get ordering.
     *
     * @return int
     */
    public function getOrdering()
    {
        return $this->ordering;
    }

    /**
     * Set image.
     *
     * @param string|null $image
     *
     * @return AppPartners
     */
    public function setImage($image = null)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get image.
     *
     * @return string|null
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppPartners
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
     * @return AppPartners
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
