<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppRoles
 *
 * @ORM\Table(name="app_roles")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_roles")
 */
class AppRoles extends AbstractEntityModel{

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
     * @ORM\Column(name="name", type="string", length=150,nullable=true)
     */
    protected $name;

    /**
     * @var text
     *
     * @ORM\Column(name="rules", type="text", nullable=true)
     */
    protected $rules;
    /**
     * @var text
     *
     * @ORM\Column(name="active_rules", type="text", nullable=true)
     */
    protected $activeRules;
    /**
     * @var boolean
     *
     * @ORM\Column(name="is_default", type="boolean", nullable=true,options={"default":"0"})
     */
    protected $isDefault;
    /**
     * @var text
     *
     * @ORM\Column(name="description", type="text", nullable=true)
     */
    protected $description;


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
     * @return AppRoles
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
     * Set rules.
     *
     * @param string $rules
     *
     * @return AppRoles
     */
    public function setRules($rules)
    {
        $this->rules = $rules;

        return $this;
    }

    /**
     * Get rules.
     *
     * @return string
     */
    public function getRules()
    {
        return $this->rules;
    }

    /**
     * Set description.
     *
     * @param string|null $description
     *
     * @return AppRoles
     */
    public function setDescription($description = null)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description.
     *
     * @return string|null
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set isDefault.
     *
     * @param bool|null $isDefault
     *
     * @return AppRoles
     */
    public function setIsDefault($isDefault = null)
    {
        $this->isDefault = $isDefault;

        return $this;
    }

    /**
     * Get isDefault.
     *
     * @return bool|null
     */
    public function getIsDefault()
    {
        return $this->isDefault;
    }

    /**
     * Set activeRules.
     *
     * @param string|null $activeRules
     *
     * @return AppRoles
     */
    public function setActiveRules($activeRules = null)
    {
        $this->activeRules = $activeRules;

        return $this;
    }

    /**
     * Get activeRules.
     *
     * @return string|null
     */
    public function getActiveRules()
    {
        return $this->activeRules;
    }
}
