<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppCategories
 *
 * @ORM\Table(name="app_categories")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_categories")
 */
class AppCategories extends AbstractEntityModel {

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
     * @ORM\Column(name="lang", type="string",length=255, nullable=true)
     */
    protected $lang;

    /**
     * @var string
     *
     * @ORM\Column(name="alias", type="text", nullable=true)
     */
    protected $alias;

    /**
     * @var text
     *
     * @ORM\Column(name="contenttype", type="text", nullable=true)
     */
    protected $contenttype;

    /**
     * @var \AppEntity\AppThreads
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppThreads")
     * @ORM\Cache(usage="READ_WRITE", region="app_threads")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="thread", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $thread;

    /**
     * @var \AppEntity\AppCategories
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCategories", inversedBy="children")
     * @ORM\Cache(usage="READ_WRITE", region="app_categories")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="parent", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $parent;

    /**
     * @var \AppEntity\AppCategories
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppCategories", mappedBy="parent",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_categories")
     * @ORM\OrderBy({"ordering" = "ASC"})
     */
    protected $children;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true)
     */
    protected $ordering;

    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true,options={"0":"pending - nguoi dung request","1":"Đã duyệt"})
     */
    protected $status;

    /**
     * @var integer
     *
     * @ORM\Column(name="level", type="integer", nullable=true,options={"default":0})
     */
    protected $level;

    /**
     * @var integer
     *
     * @ORM\Column(name="lft", type="integer", nullable=true,options={"default":0})
     */
    protected $lft;

    /**
     * @var integer
     *
     * @ORM\Column(name="rgt", type="integer", nullable=true,options={"default":0})
     */
    protected $rgt;

    /**
     * @var smallint
     *
     * @ORM\Column(name="featured", type="smallint", nullable=true,options={"default":0})
     */
    protected $featured = 0;

    /**
     * @ORM\Column(name="image", type="string",length=1024, nullable=true)
     */
    protected $image;

    /**
     * @ORM\Column(name="icon", type="string",length=1024, nullable=true)
     */
    protected $icon;

    /**
     * @var string
     *
     * @ORM\Column(name="attr", type="text", nullable=true)
     */
    protected $attr;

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

    public function getEntityFields() {
        return ['thread' => ['name', 'id']];
    }

    public function getExcludedFields() {
        return ['children', 'mainSystem', 'joinSystems', 'rgt', 'lft', 'status', 'contenttype', 'lang', 'icon'];
    }

    public function getJsonFields() {
        return ['attr'];
    }

    /**
     * Constructor
     */
    public function getDatas($baseUrl = '') {
        $data = parent::getDatas();
        if ($data['image'] && $baseUrl):
            $data['image'] = $baseUrl . $data['image'];
        endif;
        return $data;
    }

    public function __construct() {
        $this->children = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Get id.
     *
     * @return int
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set name.
     *
     * @param string|null $name
     *
     * @return AppCategories
     */
    public function setName($name = null) {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name.
     *
     * @return string|null
     */
    public function getName() {
        return $this->name;
    }

    /**
     * Set lang.
     *
     * @param string|null $lang
     *
     * @return AppCategories
     */
    public function setLang($lang = null) {
        $this->lang = $lang;

        return $this;
    }

    /**
     * Get lang.
     *
     * @return string|null
     */
    public function getLang() {
        return $this->lang;
    }

    /**
     * Set alias.
     *
     * @param string|null $alias
     *
     * @return AppCategories
     */
    public function setAlias($alias = null) {
        $this->alias = $alias;

        return $this;
    }

    /**
     * Get alias.
     *
     * @return string|null
     */
    public function getAlias() {
        return $this->alias;
    }

    /**
     * Set contenttype.
     *
     * @param string|null $contenttype
     *
     * @return AppCategories
     */
    public function setContenttype($contenttype = null) {
        $this->contenttype = $contenttype;

        return $this;
    }

    /**
     * Get contenttype.
     *
     * @return string|null
     */
    public function getContenttype() {
        return $this->contenttype;
    }

    /**
     * Set ordering.
     *
     * @param int|null $ordering
     *
     * @return AppCategories
     */
    public function setOrdering($ordering = null) {
        $this->ordering = $ordering;

        return $this;
    }

    /**
     * Get ordering.
     *
     * @return int|null
     */
    public function getOrdering() {
        return $this->ordering;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppCategories
     */
    public function setStatus($status = null) {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status.
     *
     * @return int|null
     */
    public function getStatus() {
        return $this->status;
    }

    /**
     * Set level.
     *
     * @param int|null $level
     *
     * @return AppCategories
     */
    public function setLevel($level = null) {
        $this->level = $level;

        return $this;
    }

    /**
     * Get level.
     *
     * @return int|null
     */
    public function getLevel() {
        return $this->level;
    }

    /**
     * Set lft.
     *
     * @param int|null $lft
     *
     * @return AppCategories
     */
    public function setLft($lft = null) {
        $this->lft = $lft;

        return $this;
    }

    /**
     * Get lft.
     *
     * @return int|null
     */
    public function getLft() {
        return $this->lft;
    }

    /**
     * Set rgt.
     *
     * @param int|null $rgt
     *
     * @return AppCategories
     */
    public function setRgt($rgt = null) {
        $this->rgt = $rgt;

        return $this;
    }

    /**
     * Get rgt.
     *
     * @return int|null
     */
    public function getRgt() {
        return $this->rgt;
    }

    /**
     * Set featured.
     *
     * @param int|null $featured
     *
     * @return AppCategories
     */
    public function setFeatured($featured = null) {
        $this->featured = $featured;

        return $this;
    }

    /**
     * Get featured.
     *
     * @return int|null
     */
    public function getFeatured() {
        return $this->featured;
    }

    /**
     * Set image.
     *
     * @param string|null $image
     *
     * @return AppCategories
     */
    public function setImage($image = null) {
        $this->image = $image;

        return $this;
    }

    /**
     * Get image.
     *
     * @return string|null
     */
    public function getImage() {
        return $this->image;
    }

    /**
     * Set icon.
     *
     * @param string|null $icon
     *
     * @return AppCategories
     */
    public function setIcon($icon = null) {
        $this->icon = $icon;

        return $this;
    }

    /**
     * Get icon.
     *
     * @return string|null
     */
    public function getIcon() {
        return $this->icon;
    }

    /**
     * Set attr.
     *
     * @param string|null $attr
     *
     * @return AppCategories
     */
    public function setAttr($attr = null) {
        $this->attr = $attr;

        return $this;
    }

    /**
     * Get attr.
     *
     * @return string|null
     */
    public function getAttr() {
        return $this->attr;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppCategories
     */
    public function setMainSystem($mainSystem = null) {
        $this->mainSystem = $mainSystem;

        return $this;
    }

    /**
     * Get mainSystem.
     *
     * @return string|null
     */
    public function getMainSystem() {
        return $this->mainSystem;
    }

    /**
     * Set joinSystems.
     *
     * @param string|null $joinSystems
     *
     * @return AppCategories
     */
    public function setJoinSystems($joinSystems = null) {
        $this->joinSystems = $joinSystems;

        return $this;
    }

    /**
     * Get joinSystems.
     *
     * @return string|null
     */
    public function getJoinSystems() {
        return $this->joinSystems;
    }

    /**
     * Set thread.
     *
     * @param \AppEntity\AppThreads|null $thread
     *
     * @return AppCategories
     */
    public function setThread(?\AppEntity\AppThreads $thread = null) {
        $this->thread = $thread;

        return $this;
    }

    /**
     * Get thread.
     *
     * @return \AppEntity\AppThreads|null
     */
    public function getThread() {
        return $this->thread;
    }

    /**
     * Set parent.
     *
     * @param \AppEntity\AppCategories|null $parent
     *
     * @return AppCategories
     */
    public function setParent(?\AppEntity\AppCategories $parent = null) {
        $this->parent = $parent;

        return $this;
    }

    /**
     * Get parent.
     *
     * @return \AppEntity\AppCategories|null
     */
    public function getParent() {
        return $this->parent;
    }

    /**
     * Add child.
     *
     * @param \AppEntity\AppCategories $child
     *
     * @return AppCategories
     */
    public function addChild(\AppEntity\AppCategories $child) {
        $this->children[] = $child;

        return $this;
    }

    /**
     * Remove child.
     *
     * @param \AppEntity\AppCategories $child
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeChild(\AppEntity\AppCategories $child) {
        return $this->children->removeElement($child);
    }

    /**
     * Get children.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getChildren() {
        return $this->children;
    }
}
