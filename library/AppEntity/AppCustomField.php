<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * Class AppCustomField
 * @ORM\Table(name="app_custom_field", options={"comment":"Bang luu thong tin field"})
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_custom_field")
 */
class AppCustomField extends AbstractEntityModel{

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
     * @ORM\Column(name="name", type="string", length=255, nullable=true, unique=false)
     */
    protected $name;

    /**
     * @var string
     *
     * @ORM\Column(name="alias", type="string", length=255,  nullable=true, unique=false)
     */
    protected $alias;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=255, nullable=true, unique=false)
     */
    protected $type;

    /**
     * @var text
     *
     * @ORM\Column(name="instruction", type="text", nullable=true, unique=false)
     */
    protected $instruction;

    /**
     * @var text
     *
     * @ORM\Column(name="options", type="text", nullable=true, unique=false)
     */
    protected $options;

    /**
     * @var text
     *
     * @ORM\Column(name="attributes", type="text", nullable=true, unique=false)
     */
    protected $attributes;

    /**
     * @var \AppEntity\AppOrders
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomFieldGroup", inversedBy="customFields")
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field_group")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="field_group", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $fieldGroup;

    /**
     * @var \AppEntity\AppCustomField
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomField", inversedBy="children")
     *  @ORM\Cache(usage="READ_WRITE", region="app_custom_field")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="parent", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $parent;

    /**
     * @var \AppEntity\AppCustomField
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppCustomField", mappedBy="parent",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_custom_field")
     * @ORM\OrderBy({"id" = "ASC"})
     */
    protected $children;
    public function getEntityFields() {
        return ['children'=>['datas']];
    }

    public function getExcludedFields() {
        return ['fieldGroup','parent'];
    }


    /**
     * Constructor
     */
    public function __construct()
    {
        $this->children = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppCustomField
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
     * @return AppCustomField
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
     * Set type.
     *
     * @param string|null $type
     *
     * @return AppCustomField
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
     * Set instruction.
     *
     * @param string|null $instruction
     *
     * @return AppCustomField
     */
    public function setInstruction($instruction = null)
    {
        $this->instruction = $instruction;

        return $this;
    }

    /**
     * Get instruction.
     *
     * @return string|null
     */
    public function getInstruction()
    {
        return $this->instruction;
    }

    /**
     * Set options.
     *
     * @param string|null $options
     *
     * @return AppCustomField
     */
    public function setOptions($options = null)
    {
        $this->options = $options;

        return $this;
    }

    /**
     * Get options.
     *
     * @return string|null
     */
    public function getOptions()
    {
        return $this->options;
    }

    /**
     * Set attributes.
     *
     * @param string|null $attributes
     *
     * @return AppCustomField
     */
    public function setAttributes($attributes = null)
    {
        $this->attributes = $attributes;

        return $this;
    }

    /**
     * Get attributes.
     *
     * @return string|null
     */
    public function getAttributes()
    {
        return $this->attributes;
    }

    /**
     * Set fieldGroup.
     *
     * @param \AppEntity\AppCustomFieldGroup|null $fieldGroup
     *
     * @return AppCustomField
     */
    public function setFieldGroup(\AppEntity\AppCustomFieldGroup $fieldGroup = null)
    {
        $this->fieldGroup = $fieldGroup;

        return $this;
    }

    /**
     * Get fieldGroup.
     *
     * @return \AppEntity\AppCustomFieldGroup|null
     */
    public function getFieldGroup()
    {
        return $this->fieldGroup;
    }

    /**
     * Set parent.
     *
     * @param \AppEntity\AppCustomField|null $parent
     *
     * @return AppCustomField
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

    /**
     * Add child.
     *
     * @param \AppEntity\AppCustomField $child
     *
     * @return AppCustomField
     */
    public function addChild(\AppEntity\AppCustomField $child)
    {
        $this->children[] = $child;

        return $this;
    }

    /**
     * Remove child.
     *
     * @param \AppEntity\AppCustomField $child
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeChild(\AppEntity\AppCustomField $child)
    {
        return $this->children->removeElement($child);
    }

    /**
     * Get children.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getChildren()
    {
        return $this->children;
    }
}
