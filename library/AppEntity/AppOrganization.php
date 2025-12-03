<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppOrganization
 *
 * @ORM\Table(name="app_organization")
 * @ORM\Entity
 * @ORM\Cache(usage="NONSTRICT_READ_WRITE", region="app_organization")
 */
class AppOrganization extends AbstractEntityModel {

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var text
     *
     * @ORM\Column(name="name", type="text", nullable=true)
     */
    protected $name;
    /**
     * @var smallint
     * 0: Cơ quan trả lời phản ánh
     * 1: Cơ quan ban hành
     * @ORM\Column(name="type", type="smallint", nullable=true)
     */
    protected $type;
    
    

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
     * @return AppOrganization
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
     * Set type.
     *
     * @param int|null $type
     *
     * @return AppOrganization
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
}
