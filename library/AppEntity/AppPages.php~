<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppPages
 *
 * @ORM\Table(name="app_pages")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_pages")
 */
class AppPages extends AbstractEntityModel{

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
     * @ORM\Column(name="name",  type="string", length=255, nullable=true)
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="alias",  type="string", length=255, nullable=true)
     */
    protected $alias;

    /**
     * @ORM\Column(name="image", type="text",  precision=0, scale=0, nullable=true, unique=false)
     */
    protected $image;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $created;

    /**
     * @var smallint
     *
     * @ORM\Column(name="isHome", type="smallint", nullable=true)
     */
    protected $isHome;

    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true)
     */
    protected $status;

    /**
     * @var text
     *
     * @ORM\Column(name="excerpt", type="text", nullable=true)
     */
    protected $excerpt;

    /**
     * @var smallint
     *
     * @ORM\Column(name="show_type", type="smallint", nullable=true)
     */
    protected $showType;

    /**
     * @var text
     *
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    protected $content;

    /**
     * @var text
     *
     * @ORM\Column(name="shortcode_content", type="text", nullable=true)
     */
    protected $shortcodeContent;

    /**
     * @var text
     *
     * @ORM\Column(name="shortcode_content_json", type="text", nullable=true)
     */
    protected $shortcodeContentJson;

    /**
     * @var integer
     *
     * @ORM\Column(name="views", type="integer", nullable=true)
     */
    protected $views;

    /**
     * @var string
     *
     * @ORM\Column(name="page_template", type="string", length=255, nullable=true)
     */
    protected $pageTemplate;

    /**
     * @var integer
     *
     * @ORM\Column(name="likes", type="integer", nullable=true)
     */
    protected $likes;

    /**
     * @var string
     *
     * @ORM\Column(name="metatitle", type="text", nullable=true)
     */
    protected $metatitle;
    /**
     * @var string
     *
     * @ORM\Column(name="csscustom", type="text", nullable=true)
     */
    protected $csscustom;

    /**
     * @var string
     *
     * @ORM\Column(name="metakey", type="text", nullable=true)
     */
    protected $metakey;

    /**
     * @var string
     *
     * @ORM\Column(name="metadesc", type="text",nullable=true)
     */
    protected $metadesc;

    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppCustomFieldGroup", mappedBy="pages")
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field_group")
     */
    protected $customFieldGroups;

    /**
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppCustomFieldPage", mappedBy="page",indexBy="id", cascade={"persist", "remove", "merge"}, orphanRemoval=true)
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field_page")
     * @ORM\OrderBy({"id" = "ASC"})
     * @ORM\JoinColumn(name="custom_fields", referencedColumnName="id", onDelete="CASCADE") 
     */
    protected $customFields;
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
     * @var smallint
     *
     * @ORM\Column(name="page_type", type="smallint", nullable=true)
     */
    protected $pageType;

    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->customFieldGroups = new \Doctrine\Common\Collections\ArrayCollection();
        $this->customFields = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppPages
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
     * Set alias.
     *
     * @param string|null $alias
     *
     * @return AppPages
     */
    public function setAlias($alias = null)
    {
        $this->alias = $alias;

        return $this;
    }

    /**
     * Get alias.
     *
     * @return string|null
     */
    public function getAlias()
    {
        return $this->alias;
    }

    /**
     * Set image.
     *
     * @param string $image
     *
     * @return AppPages
     */
    public function setImage($image)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get image.
     *
     * @return string
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppPages
     */
    public function setCreated($created = null)
    {
        $this->created = $created;

        return $this;
    }

    /**
     * Get created.
     *
     * @return \DateTime|null
     */
    public function getCreated()
    {
        return $this->created;
    }

    /**
     * Set isHome.
     *
     * @param int|null $isHome
     *
     * @return AppPages
     */
    public function setIsHome($isHome = null)
    {
        $this->isHome = $isHome;

        return $this;
    }

    /**
     * Get isHome.
     *
     * @return int|null
     */
    public function getIsHome()
    {
        return $this->isHome;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppPages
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
     * Set excerpt.
     *
     * @param string|null $excerpt
     *
     * @return AppPages
     */
    public function setExcerpt($excerpt = null)
    {
        $this->excerpt = $excerpt;

        return $this;
    }

    /**
     * Get excerpt.
     *
     * @return string|null
     */
    public function getExcerpt()
    {
        return $this->excerpt;
    }

    /**
     * Set showType.
     *
     * @param int|null $showType
     *
     * @return AppPages
     */
    public function setShowType($showType = null)
    {
        $this->showType = $showType;

        return $this;
    }

    /**
     * Get showType.
     *
     * @return int|null
     */
    public function getShowType()
    {
        return $this->showType;
    }

    /**
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppPages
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
     * Set shortcodeContent.
     *
     * @param string|null $shortcodeContent
     *
     * @return AppPages
     */
    public function setShortcodeContent($shortcodeContent = null)
    {
        $this->shortcodeContent = $shortcodeContent;

        return $this;
    }

    /**
     * Get shortcodeContent.
     *
     * @return string|null
     */
    public function getShortcodeContent()
    {
        return $this->shortcodeContent;
    }

    /**
     * Set shortcodeContentJson.
     *
     * @param string|null $shortcodeContentJson
     *
     * @return AppPages
     */
    public function setShortcodeContentJson($shortcodeContentJson = null)
    {
        $this->shortcodeContentJson = $shortcodeContentJson;

        return $this;
    }

    /**
     * Get shortcodeContentJson.
     *
     * @return string|null
     */
    public function getShortcodeContentJson()
    {
        return $this->shortcodeContentJson;
    }

    /**
     * Set views.
     *
     * @param int|null $views
     *
     * @return AppPages
     */
    public function setViews($views = null)
    {
        $this->views = $views;

        return $this;
    }

    /**
     * Get views.
     *
     * @return int|null
     */
    public function getViews()
    {
        return $this->views;
    }

    /**
     * Set pageTemplate.
     *
     * @param string|null $pageTemplate
     *
     * @return AppPages
     */
    public function setPageTemplate($pageTemplate = null)
    {
        $this->pageTemplate = $pageTemplate;

        return $this;
    }

    /**
     * Get pageTemplate.
     *
     * @return string|null
     */
    public function getPageTemplate()
    {
        return $this->pageTemplate;
    }

    /**
     * Set likes.
     *
     * @param int|null $likes
     *
     * @return AppPages
     */
    public function setLikes($likes = null)
    {
        $this->likes = $likes;

        return $this;
    }

    /**
     * Get likes.
     *
     * @return int|null
     */
    public function getLikes()
    {
        return $this->likes;
    }

    /**
     * Set metatitle.
     *
     * @param string|null $metatitle
     *
     * @return AppPages
     */
    public function setMetatitle($metatitle = null)
    {
        $this->metatitle = $metatitle;

        return $this;
    }

    /**
     * Get metatitle.
     *
     * @return string|null
     */
    public function getMetatitle()
    {
        return $this->metatitle;
    }

    /**
     * Set csscustom.
     *
     * @param string|null $csscustom
     *
     * @return AppPages
     */
    public function setCsscustom($csscustom = null)
    {
        $this->csscustom = $csscustom;

        return $this;
    }

    /**
     * Get csscustom.
     *
     * @return string|null
     */
    public function getCsscustom()
    {
        return $this->csscustom;
    }

    /**
     * Set metakey.
     *
     * @param string|null $metakey
     *
     * @return AppPages
     */
    public function setMetakey($metakey = null)
    {
        $this->metakey = $metakey;

        return $this;
    }

    /**
     * Get metakey.
     *
     * @return string|null
     */
    public function getMetakey()
    {
        return $this->metakey;
    }

    /**
     * Set metadesc.
     *
     * @param string|null $metadesc
     *
     * @return AppPages
     */
    public function setMetadesc($metadesc = null)
    {
        $this->metadesc = $metadesc;

        return $this;
    }

    /**
     * Get metadesc.
     *
     * @return string|null
     */
    public function getMetadesc()
    {
        return $this->metadesc;
    }

    /**
     * Set pageType.
     *
     * @param int|null $pageType
     *
     * @return AppPages
     */
    public function setPageType($pageType = null)
    {
        $this->pageType = $pageType;

        return $this;
    }

    /**
     * Get pageType.
     *
     * @return int|null
     */
    public function getPageType()
    {
        return $this->pageType;
    }

    /**
     * Add customFieldGroup.
     *
     * @param \AppEntity\AppCustomFieldGroup $customFieldGroup
     *
     * @return AppPages
     */
    public function addCustomFieldGroup(\AppEntity\AppCustomFieldGroup $customFieldGroup)
    {
        $this->customFieldGroups[] = $customFieldGroup;

        return $this;
    }

    /**
     * Remove customFieldGroup.
     *
     * @param \AppEntity\AppCustomFieldGroup $customFieldGroup
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeCustomFieldGroup(\AppEntity\AppCustomFieldGroup $customFieldGroup)
    {
        return $this->customFieldGroups->removeElement($customFieldGroup);
    }

    /**
     * Get customFieldGroups.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getCustomFieldGroups()
    {
        return $this->customFieldGroups;
    }

    /**
     * Add customField.
     *
     * @param \AppEntity\AppCustomFieldPage $customField
     *
     * @return AppPages
     */
    public function addCustomField(\AppEntity\AppCustomFieldPage $customField)
    {
        $this->customFields[] = $customField;

        return $this;
    }

    /**
     * Remove customField.
     *
     * @param \AppEntity\AppCustomFieldPage $customField
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeCustomField(\AppEntity\AppCustomFieldPage $customField)
    {
        return $this->customFields->removeElement($customField);
    }

    /**
     * Get customFields.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getCustomFields()
    {
        return $this->customFields;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppPages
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
     * @return AppPages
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
