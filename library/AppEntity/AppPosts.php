<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppPosts
 *
 * @ORM\Table(name="app_posts")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_posts")
 */
class AppPosts extends AbstractEntityModel{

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
     * @var \AppEntity\AppCategories
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCategories")
     * @ORM\Cache(usage="READ_WRITE", region="app_categories")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="category", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $category;
    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="created_by", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $createdBy;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="approved_by", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $approvedBy;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="modified_by", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $modifiedBy;

    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppTags", inversedBy="posts",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app__post_tag")
     * @ORM\JoinTable(name="app__post_tag",
     *   joinColumns={
     *     @ORM\JoinColumn(name="post_id", referencedColumnName="id",nullable=false,onDelete="Cascade")
     *   },
     *   inverseJoinColumns={
     *     @ORM\JoinColumn(name="tag_id", referencedColumnName="id",nullable=false,onDelete="Cascade")
     *   }
     * )
     */
    protected $tags;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $created;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="approved", type="datetime", nullable=true,  options={"comment":"thời gian duyệt hoặc từ chối"})
     */
    protected $approved;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="published_from", type="datetime", nullable=true,  options={"comment":"thời gian bắt đầu publish"})
     */
    protected $publishedFrom;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="published_to", type="datetime", nullable=true,  options={"comment":"thời gian kết thúc publish"})
     */
    protected $publishedTo;

    /**
     * @var smallint
     *
     * @ORM\Column(name="featured", type="smallint", nullable=true)
     */
    protected $featured;
    /**
     * @var smallint
     *
     * @ORM\Column(name="type", type="smallint", nullable=true)
     */
    protected $type;

    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true)
     */
    protected $ordering;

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
     * @var text
     *
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    protected $content;
    /**
     * @var text
     *
     * @ORM\Column(name="audio_content", type="text", nullable=true)
     */
    protected $audioContent;

    /**
     * @var integer
     *
     * @ORM\Column(name="views", type="integer", nullable=true)
     */
    protected $views;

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
     * @var string
     *
     * @ORM\Column(name="logs", type="text",nullable=true)
     */
    protected $logs;
    /**
     * @var string
     *
     * @ORM\Column(name="note", type="text",nullable=true)
     */
    protected $note;
    
    /**
     * @var smallint
     *
     * @ORM\Column(name="is_e_magazine", type="smallint", nullable=true, options={"default":"0"})
     */
    protected $isEMagazine;

    /**
     * @var string
     *
     * @ORM\Column(name="readability", type="text",nullable=true)
     */
    protected $readability;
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
     * Constructor
     */
    public function __construct()
    {
        $this->tags = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppPosts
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
     * @return AppPosts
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
     * @param string|null $image
     *
     * @return AppPosts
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
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppPosts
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
     * Set approved.
     *
     * @param \DateTime|null $approved
     *
     * @return AppPosts
     */
    public function setApproved($approved = null)
    {
        $this->approved = $approved;

        return $this;
    }

    /**
     * Get approved.
     *
     * @return \DateTime|null
     */
    public function getApproved()
    {
        return $this->approved;
    }

    /**
     * Set publishedFrom.
     *
     * @param \DateTime|null $publishedFrom
     *
     * @return AppPosts
     */
    public function setPublishedFrom($publishedFrom = null)
    {
        $this->publishedFrom = $publishedFrom;

        return $this;
    }

    /**
     * Get publishedFrom.
     *
     * @return \DateTime|null
     */
    public function getPublishedFrom()
    {
        return $this->publishedFrom;
    }

    /**
     * Set publishedTo.
     *
     * @param \DateTime|null $publishedTo
     *
     * @return AppPosts
     */
    public function setPublishedTo($publishedTo = null)
    {
        $this->publishedTo = $publishedTo;

        return $this;
    }

    /**
     * Get publishedTo.
     *
     * @return \DateTime|null
     */
    public function getPublishedTo()
    {
        return $this->publishedTo;
    }

    /**
     * Set featured.
     *
     * @param int|null $featured
     *
     * @return AppPosts
     */
    public function setFeatured($featured = null)
    {
        $this->featured = $featured;

        return $this;
    }

    /**
     * Get featured.
     *
     * @return int|null
     */
    public function getFeatured()
    {
        return $this->featured;
    }

    /**
     * Set ordering.
     *
     * @param int|null $ordering
     *
     * @return AppPosts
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
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppPosts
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
     * @return AppPosts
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
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppPosts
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
     * Set views.
     *
     * @param int|null $views
     *
     * @return AppPosts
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
     * Set likes.
     *
     * @param int|null $likes
     *
     * @return AppPosts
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
     * @return AppPosts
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
     * Set metakey.
     *
     * @param string|null $metakey
     *
     * @return AppPosts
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
     * @return AppPosts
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
     * Set logs.
     *
     * @param string|null $logs
     *
     * @return AppPosts
     */
    public function setLogs($logs = null)
    {
        $this->logs = $logs;

        return $this;
    }

    /**
     * Get logs.
     *
     * @return string|null
     */
    public function getLogs()
    {
        return $this->logs;
    }

    /**
     * Set readability.
     *
     * @param string|null $readability
     *
     * @return AppPosts
     */
    public function setReadability($readability = null)
    {
        $this->readability = $readability;

        return $this;
    }

    /**
     * Get readability.
     *
     * @return string|null
     */
    public function getReadability()
    {
        return $this->readability;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppPosts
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
     * @return AppPosts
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
     * Set category.
     *
     * @param \AppEntity\AppCategories|null $category
     *
     * @return AppPosts
     */
    public function setCategory(?\AppEntity\AppCategories $category = null)
    {
        $this->category = $category;

        return $this;
    }

    /**
     * Get category.
     *
     * @return \AppEntity\AppCategories|null
     */
    public function getCategory()
    {
        return $this->category;
    }

    /**
     * Set createdBy.
     *
     * @param \AppEntity\AppAdminUsers|null $createdBy
     *
     * @return AppPosts
     */
    public function setCreatedBy(?\AppEntity\AppAdminUsers $createdBy = null)
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    /**
     * Get createdBy.
     *
     * @return \AppEntity\AppAdminUsers|null
     */
    public function getCreatedBy()
    {
        return $this->createdBy;
    }

    /**
     * Set approvedBy.
     *
     * @param \AppEntity\AppAdminUsers|null $approvedBy
     *
     * @return AppPosts
     */
    public function setApprovedBy(?\AppEntity\AppAdminUsers $approvedBy = null)
    {
        $this->approvedBy = $approvedBy;

        return $this;
    }

    /**
     * Get approvedBy.
     *
     * @return \AppEntity\AppAdminUsers|null
     */
    public function getApprovedBy()
    {
        return $this->approvedBy;
    }

    /**
     * Add tag.
     *
     * @param \AppEntity\AppTags $tag
     *
     * @return AppPosts
     */
    public function addTag(\AppEntity\AppTags $tag)
    {
        $this->tags[] = $tag;

        return $this;
    }

    /**
     * Remove tag.
     *
     * @param \AppEntity\AppTags $tag
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeTag(\AppEntity\AppTags $tag)
    {
        return $this->tags->removeElement($tag);
    }

    /**
     * Get tags.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getTags()
    {
        return $this->tags;
    }

    /**
     * Set modifiedBy.
     *
     * @param \AppEntity\AppAdminUsers|null $modifiedBy
     *
     * @return AppPosts
     */
    public function setModifiedBy(?\AppEntity\AppAdminUsers $modifiedBy = null)
    {
        $this->modifiedBy = $modifiedBy;

        return $this;
    }

    /**
     * Get modifiedBy.
     *
     * @return \AppEntity\AppAdminUsers|null
     */
    public function getModifiedBy()
    {
        return $this->modifiedBy;
    }

    /**
     * Set note.
     *
     * @param string|null $note
     *
     * @return AppPosts
     */
    public function setNote($note = null)
    {
        $this->note = $note;

        return $this;
    }

    /**
     * Get note.
     *
     * @return string|null
     */
    public function getNote()
    {
        return $this->note;
    }

    /**
     * Set type.
     *
     * @param int|null $type
     *
     * @return AppPosts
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
     * Set isEMagazine.
     *
     * @param int|null $isEMagazine
     *
     * @return AppPosts
     */
    public function setIsEMagazine($isEMagazine = null)
    {
        $this->isEMagazine = $isEMagazine;

        return $this;
    }

    /**
     * Get isEMagazine.
     *
     * @return int|null
     */
    public function getIsEMagazine()
    {
        return $this->isEMagazine;
    }

    /**
     * Set audioContent.
     *
     * @param string|null $audioContent
     *
     * @return AppPosts
     */
    public function setAudioContent($audioContent = null)
    {
        $this->audioContent = $audioContent;

        return $this;
    }

    /**
     * Get audioContent.
     *
     * @return string|null
     */
    public function getAudioContent()
    {
        return $this->audioContent;
    }
}
