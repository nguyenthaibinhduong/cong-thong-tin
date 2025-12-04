<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppSystemLog
 *
 * @ORM\Table(name="app_system_log")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_system_log")
 * 
 */
class AppSystemLog extends AbstractEntityModel {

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
     * @ORM\Column(name="name",  type="string", length=1024, nullable=true)
     */
    protected $name;
    /**
     * @var string
     *
     * @ORM\Column(name="entity",  type="string", length=100, nullable=true)
     */
    protected $entity;
    /**
     * @var string
     *
     * @ORM\Column(name="entity_identity", type="string", length=100, nullable=true)
     */
    protected $entityIdentity;

    /**
     * @var string
     *
     * @ORM\Column(name="content", columnDefinition="LONGTEXT", type="text", nullable=true)
     */
    protected $content;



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
     * @return AppSystemLog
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
     * Set entity.
     *
     * @param string|null $entity
     *
     * @return AppSystemLog
     */
    public function setEntity($entity = null)
    {
        $this->entity = $entity;

        return $this;
    }

    /**
     * Get entity.
     *
     * @return string|null
     */
    public function getEntity()
    {
        return $this->entity;
    }

    /**
     * Set entityIdentity.
     *
     * @param string|null $entityIdentity
     *
     * @return AppSystemLog
     */
    public function setEntityIdentity($entityIdentity = null)
    {
        $this->entityIdentity = $entityIdentity;

        return $this;
    }

    /**
     * Get entityIdentity.
     *
     * @return string|null
     */
    public function getEntityIdentity()
    {
        return $this->entityIdentity;
    }

    /**
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppSystemLog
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
}
