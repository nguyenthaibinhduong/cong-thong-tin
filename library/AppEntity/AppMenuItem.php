<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppMenuItem
 *
 * @ORM\Table(name="app_menu_item")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_menu_item")
 */
class AppMenuItem extends AbstractEntityModel{

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

     /**
     * @var \AppEntity\AppMenus
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppMenus", inversedBy="menuitem")
     * @ORM\Cache(usage="READ_WRITE", region="app_menus")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="menu", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $menu;
     /**
     * @var \AppEntity\AppMenuItem
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppMenuItem")
     * @ORM\Cache(usage="READ_WRITE", region="app_menu_item")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="parent", referencedColumnName="id",nullable=true,onDelete="set null")
     * })
     */
    protected $parent;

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
     * Set menu.
     *
     * @param \AppEntity\AppMenus $menu
     *
     * @return AppMenuItem
     */
    public function setMenu(\AppEntity\AppMenus $menu)
    {
        $this->menu = $menu;

        return $this;
    }

    /**
     * Get menu.
     *
     * @return \AppEntity\AppMenus
     */
    public function getMenu()
    {
        return $this->menu;
    }

    /**
     * Set parent.
     *
     * @param \AppEntity\AppMenuItem|null $parent
     *
     * @return AppMenuItem
     */
    public function setParent(\AppEntity\AppMenuItem $parent = null)
    {
        $this->parent = $parent;

        return $this;
    }

    /**
     * Get parent.
     *
     * @return \AppEntity\AppMenuItem|null
     */
    public function getParent()
    {
        return $this->parent;
    }
}
