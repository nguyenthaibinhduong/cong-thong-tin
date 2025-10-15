<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppPostEMagazine
 *
 * @ORM\Table(name="app_post_e_magazine")
 * @ORM\Entity
 */
class AppPostEMagazine extends AbstractEntityModel
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", nullable=false, unique=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var string|null
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=true, unique=false)
     */
    protected $name;

    /**
     * @var string|null
     *
     * @ORM\Column(name="alias", type="string", length=255, nullable=true, unique=false)
     */
    protected $alias;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="created", type="datetime", nullable=true, options={"comment"="thời gian gui"}, unique=false)
     */
    protected $created;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="approved", type="datetime", nullable=true, options={"comment"="thời gian duyệt hoặc từ chối"}, unique=false)
     */
    protected $approved;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="published_from", type="datetime", nullable=true, options={"comment"="thời gian bắt đầu publish"}, unique=false)
     */
    protected $publishedFrom;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="published_to", type="datetime", nullable=true, options={"comment"="thời gian kết thúc publish"}, unique=false)
     */
    protected $publishedTo;

    /**
     * @var int|null
     *
     * @ORM\Column(name="featured", type="smallint", nullable=true, unique=false)
     */
    protected $featured;

    /**
     * @var int|null
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true, unique=false)
     */
    protected $ordering;

    /**
     * @var int|null
     *
     * @ORM\Column(name="status", type="smallint", nullable=true, unique=false)
     */
    protected $status;

    /**
     * @var string|null
     *
     * @ORM\Column(name="note", type="text", nullable=true, unique=false)
     */
    protected $note;

    /**
     * @var string|null
     *
     * @ORM\Column(name="image", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $image;

    /**
     * @var string|null
     *
     * @ORM\Column(name="excerpt", type="text", nullable=true, unique=false)
     */
    protected $excerpt;
    /**
     * @var string|null
     *
     * @ORM\Column(name="customstyle", type="text", nullable=true, unique=false)
     */
    protected $customstyle;

    /**
     * @var \AppEntity\AppCategories
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCategories")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="category", referencedColumnName="id", nullable=true, onDelete="SET NULL")
     * })
     */
    protected $category;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="created_by", referencedColumnName="id", nullable=true, onDelete="SET NULL")
     * })
     */
    protected $createdBy;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="approved_by", referencedColumnName="id", nullable=true, onDelete="SET NULL")
     * })
     */
    protected $approvedBy;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="modified_by", referencedColumnName="id", nullable=true, onDelete="SET NULL")
     * })
     */
    protected $modifiedBy;

    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppPostMagazineSection", mappedBy="post",indexBy="id")
     * @ORM\OrderBy({
     *     "ordering"="ASC"
     * })
     */
    protected $sections;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->sections = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * Set note.
     *
     * @param string|null $note
     *
     * @return AppPostEMagazine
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
     * Set image.
     *
     * @param string|null $image
     *
     * @return AppPostEMagazine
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
     * Set excerpt.
     *
     * @param string|null $excerpt
     *
     * @return AppPostEMagazine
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
     * Set category.
     *
     * @param \AppEntity\AppCategories|null $category
     *
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * @return AppPostEMagazine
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
     * Set modifiedBy.
     *
     * @param \AppEntity\AppAdminUsers|null $modifiedBy
     *
     * @return AppPostEMagazine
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
     * Add section.
     *
     * @param \AppEntity\AppPostMagazineSection $section
     *
     * @return AppPostEMagazine
     */
    public function addSection(\AppEntity\AppPostMagazineSection $section)
    {
        $this->sections[] = $section;

        return $this;
    }

    /**
     * Remove section.
     *
     * @param \AppEntity\AppPostMagazineSection $section
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeSection(\AppEntity\AppPostMagazineSection $section)
    {
        return $this->sections->removeElement($section);
    }

    /**
     * Get sections.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getSections()
    {
        return $this->sections;
    }

    /**
     * Set customstyle.
     *
     * @param string|null $customstyle
     *
     * @return AppPostEMagazine
     */
    public function setCustomstyle($customstyle = null)
    {
        $this->customstyle = $customstyle;

        return $this;
    }

    /**
     * Get customstyle.
     *
     * @return string|null
     */
    public function getCustomstyle()
    {
        return $this->customstyle;
    }
}
