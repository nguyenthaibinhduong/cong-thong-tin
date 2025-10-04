<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppMenus
 *
 * @ORM\Table(name="app_menu")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_menu")
 */
class AppMenus extends AbstractEntityModel{

    /**
     * @var integer
     *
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
     * @var string
     *
     * @ORM\Column(name="source",  type="string", length=255, nullable=true)
     */
    protected $source;
    /**
     * @var smallint
     *
     * @ORM\Column(name="type", type="smallint", nullable=true,options={"default":0,"0 Backend, 1:frontend"})
     */
    protected $type;
    /**
     * @var \AppEntity\AppRoles
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppRoles")
     * @ORM\Cache(usage="READ_WRITE", region="app_roles")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="role", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $role;
     /**
     * @var string
     *
     * @ORM\Column(name="menucontent",  type="text",nullable=true)
     */
    protected $menucontent;
    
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
     * @return AppMenus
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
     * @return AppMenus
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
     * Set source.
     *
     * @param string|null $source
     *
     * @return AppMenus
     */
    public function setSource($source = null)
    {
        $this->source = $source;

        return $this;
    }

    /**
     * Get source.
     *
     * @return string|null
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * Set type.
     *
     * @param int|null $type
     *
     * @return AppMenus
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
     * Set menucontent.
     *
     * @param string|null $menucontent
     *
     * @return AppMenus
     */
    public function setMenucontent($menucontent = null)
    {
        $this->menucontent = $menucontent;

        return $this;
    }

    /**
     * Get menucontent.
     *
     * @return string|null
     */
    public function getMenucontent()
    {
        return $this->menucontent;
    }

    /**
     * Set role.
     *
     * @param \AppEntity\AppRoles|null $role
     *
     * @return AppMenus
     */
    public function setRole(?\AppEntity\AppRoles $role = null)
    {
        $this->role = $role;

        return $this;
    }

    /**
     * Get role.
     *
     * @return \AppEntity\AppRoles|null
     */
    public function getRole()
    {
        return $this->role;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppMenus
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
     * @return AppMenus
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
