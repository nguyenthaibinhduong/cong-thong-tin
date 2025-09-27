<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppCustomFieldGroup
 *
 * @ORM\Table(name="app_custom_field_group")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_custom_field_group")
 */
class AppCustomFieldGroup extends AbstractEntityModel{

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
     * @ORM\Column(name="name", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $name;
      /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true, unique=false, options={"default":"1"})
     */
    protected $status = 1;
      /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true, unique=false, options={"default":"1"})
     */
    protected $ordering = 1;

    /**
     * Many Fields .
     * @ORM\OneToMany(targetEntity="AppEntity\AppCustomField", mappedBy="fieldGroup",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field")
     */
    protected $customFields; 
     /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppPages", inversedBy="customFieldGroups",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app__group_page")
     * @ORM\JoinTable(name="app__group_page",
     *   joinColumns={
     *     @ORM\JoinColumn(name="group_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     *   },
     *   inverseJoinColumns={
     *     @ORM\JoinColumn(name="page_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     *   }
     * )
     */
    protected $pages;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->customFields = new \Doctrine\Common\Collections\ArrayCollection();
        $this->pages = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppCustomFieldGroup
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
     * Set status.
     *
     * @param int $status
     *
     * @return AppCustomFieldGroup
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
     * @return AppCustomFieldGroup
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
     * Add customField.
     *
     * @param \AppEntity\AppCustomField $customField
     *
     * @return AppCustomFieldGroup
     */
    public function addCustomField(\AppEntity\AppCustomField $customField)
    {
        $this->customFields[] = $customField;

        return $this;
    }

    /**
     * Remove customField.
     *
     * @param \AppEntity\AppCustomField $customField
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeCustomField(\AppEntity\AppCustomField $customField)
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
     * Add page.
     *
     * @param \AppEntity\AppPages $page
     *
     * @return AppCustomFieldGroup
     */
    public function addPage(\AppEntity\AppPages $page)
    {
        $this->pages[] = $page;

        return $this;
    }

    /**
     * Remove page.
     *
     * @param \AppEntity\AppPages $page
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removePage(\AppEntity\AppPages $page)
    {
        return $this->pages->removeElement($page);
    }

    /**
     * Get pages.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getPages()
    {
        return $this->pages;
    }
}
