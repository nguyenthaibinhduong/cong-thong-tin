<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppBanners
 *
 * @ORM\Table(name="app_banners")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_banners")
 */
class AppBanners  extends AbstractEntityModel{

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
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    protected $content;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=500, nullable=true)
     */
    protected $name;
    /**
     * @var string
     *
     * @ORM\Column(name="settings", type="text", nullable=true)
     */
    protected $settings;

    /**
     *  @ORM\Column(name="fullimage", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $fullimage;

    /**
     * @ORM\Column(name="mobileimage", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $mobileimage;

    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true,options={"default":"1"})
     */
    protected $status;

    /**
     * @var string
     *
     * @ORM\Column(name="url", type="string",length=512, nullable=true,options={})
     */
    protected $url;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true)
     */
    protected $ordering;

    /**
     * @var clicked
     *
     * @ORM\Column(name="clicked", type="integer", nullable=true,options={"default":"0"})
     */
    protected $clicked;

    /**
     * @var \AppEntity\AppCategories
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCategories")
     *  @ORM\Cache(usage="READ_WRITE", region="app_categories")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="position", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $position;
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
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppBanners
     */
    public function setContent($content = null)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Get content.
     *
     * @return string|null
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set name.
     *
     * @param string|null $name
     *
     * @return AppBanners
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
     * Set fullimage.
     *
     * @param string $fullimage
     *
     * @return AppBanners
     */
    public function setFullimage($fullimage)
    {
        $this->fullimage = $fullimage;

        return $this;
    }

    /**
     * Get fullimage.
     *
     * @return string
     */
    public function getFullimage()
    {
        return $this->fullimage;
    }

    /**
     * Set mobileimage.
     *
     * @param string $mobileimage
     *
     * @return AppBanners
     */
    public function setMobileimage($mobileimage)
    {
        $this->mobileimage = $mobileimage;

        return $this;
    }

    /**
     * Get mobileimage.
     *
     * @return string
     */
    public function getMobileimage()
    {
        return $this->mobileimage;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppBanners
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
     * Set url.
     *
     * @param string|null $url
     *
     * @return AppBanners
     */
    public function setUrl($url = null)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get url.
     *
     * @return string|null
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set ordering.
     *
     * @param int|null $ordering
     *
     * @return AppBanners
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
     * Set clicked.
     *
     * @param int|null $clicked
     *
     * @return AppBanners
     */
    public function setClicked($clicked = null)
    {
        $this->clicked = $clicked;

        return $this;
    }

    /**
     * Get clicked.
     *
     * @return int|null
     */
    public function getClicked()
    {
        return $this->clicked;
    }

    /**
     * Set position.
     *
     * @param \AppEntity\AppCategories|null $position
     *
     * @return AppBanners
     */
    public function setPosition(?\AppEntity\AppCategories $position = null)
    {
        $this->position = $position;

        return $this;
    }

    /**
     * Get position.
     *
     * @return \AppEntity\AppCategories|null
     */
    public function getPosition()
    {
        return $this->position;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppBanners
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
     * @return AppBanners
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

    /**
     * Set settings.
     *
     * @param string|null $settings
     *
     * @return AppBanners
     */
    public function setSettings($settings = null)
    {
        $this->settings = $settings;

        return $this;
    }

    /**
     * Get settings.
     *
     * @return string|null
     */
    public function getSettings()
    {
        return $this->settings;
    }
}
