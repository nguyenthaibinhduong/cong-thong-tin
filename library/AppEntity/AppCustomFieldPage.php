<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppCustomFieldPage
 *
 * @ORM\Table(name="app__custom_field_page")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app__custom_field_page")
 */
class AppCustomFieldPage extends AbstractEntityModel{

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;


    /**
     * @var \AppEntity\AppCustomField
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomField")
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="field_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $customField;

    /**
     * @var \AppEntity\AppPages
     * @ORM\ManyToOne(targetEntity="AppEntity\AppPages")
     * @ORM\Cache(usage="READ_WRITE", region="app_pages")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="page_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $page;
    /**
     * @var type
     *
     * @ORM\Column(name="type", type="string",length=255,  nullable=true)
     */
    protected $type;
     /**
     * @var \AppEntity\AppCustomField
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomField", inversedBy="children")
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="parent", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $parent;
    /**
     * @var text
     *
     * @ORM\Column(name="value", type="text",  nullable=true)
     */
    protected $value;
    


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
     * Set type.
     *
     * @param string|null $type
     *
     * @return AppCustomFieldPage
     */
    public function setType($type = null)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type.
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set value.
     *
     * @param string|null $value
     *
     * @return AppCustomFieldPage
     */
    public function setValue($value = null)
    {
        $this->value = $value;

        return $this;
    }

    /**
     * Get value.
     *
     * @return string|null
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * Set customField.
     *
     * @param \AppEntity\AppCustomField|null $customField
     *
     * @return AppCustomFieldPage
     */
    public function setCustomField(\AppEntity\AppCustomField $customField = null)
    {
        $this->customField = $customField;

        return $this;
    }

    /**
     * Get customField.
     *
     * @return \AppEntity\AppCustomField|null
     */
    public function getCustomField()
    {
        return $this->customField;
    }

    /**
     * Set page.
     *
     * @param \AppEntity\AppPages|null $page
     *
     * @return AppCustomFieldPage
     */
    public function setPage(\AppEntity\AppPages $page = null)
    {
        $this->page = $page;

        return $this;
    }

    /**
     * Get page.
     *
     * @return \AppEntity\AppPages|null
     */
    public function getPage()
    {
        return $this->page;
    }

    /**
     * Set parent.
     *
     * @param \AppEntity\AppCustomField|null $parent
     *
     * @return AppCustomFieldPage
     */
    public function setParent(\AppEntity\AppCustomField $parent = null)
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * Get parent.
     *
     * @return \AppEntity\AppCustomField|null
     */
    public function getParent()
    {
        return $this->parent;
    }
}
