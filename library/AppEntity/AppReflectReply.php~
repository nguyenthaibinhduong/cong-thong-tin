<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppReflectReply
 *
 * @ORM\Table(name="app_reflect_reply")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_reflect_reply")
 * 
 */
class AppReflectReply extends AbstractEntityModel{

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
     * @ORM\Column(name="message", type="text",  nullable=true)
     */
    protected $message;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $created; 
     /**
     * @var string
     *
     * @ORM\Column(name="images", type="text", nullable=true)
     */
    protected $images;

    /**
     * @var \AppEntity\AppReflect
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppReflect", inversedBy="reply")
     * @ORM\Cache(usage="READ_WRITE", region="app_reflect")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="reflect", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $reflect;

    /**
     * @var \AppEntity\AppOrganization
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppOrganization")
     * @ORM\Cache(usage="READ_WRITE", region="app_organization")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="organization", referencedColumnName="id",nullable=true,onDelete="set null")
     * })
     */
    protected $organization;
     /**
     * @var \AppEntity\AppAdminUsers
     * 
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="replied_by", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $repliedBy;
   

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
     * Set message.
     *
     * @param string|null $message
     *
     * @return AppReflectReply
     */
    public function setMessage($message = null)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Get message.
     *
     * @return string|null
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppReflectReply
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
     * Set images.
     *
     * @param string|null $images
     *
     * @return AppReflectReply
     */
    public function setImages($images = null)
    {
        $this->images = $images;

        return $this;
    }

    /**
     * Get images.
     *
     * @return string|null
     */
    public function getImages()
    {
        return $this->images;
    }

    /**
     * Set reflect.
     *
     * @param \AppEntity\AppReflect|null $reflect
     *
     * @return AppReflectReply
     */
    public function setReflect(?\AppEntity\AppReflect $reflect = null)
    {
        $this->reflect = $reflect;

        return $this;
    }

    /**
     * Get reflect.
     *
     * @return \AppEntity\AppReflect|null
     */
    public function getReflect()
    {
        return $this->reflect;
    }

    /**
     * Set organization.
     *
     * @param \AppEntity\AppOrganization|null $organization
     *
     * @return AppReflectReply
     */
    public function setOrganization(?\AppEntity\AppOrganization $organization = null)
    {
        $this->organization = $organization;

        return $this;
    }

    /**
     * Get organization.
     *
     * @return \AppEntity\AppOrganization|null
     */
    public function getOrganization()
    {
        return $this->organization;
    }

    /**
     * Set repliedBy.
     *
     * @param \AppEntity\AppAdminUsers|null $repliedBy
     *
     * @return AppReflectReply
     */
    public function setRepliedBy(?\AppEntity\AppAdminUsers $repliedBy = null)
    {
        $this->repliedBy = $repliedBy;

        return $this;
    }

    /**
     * Get repliedBy.
     *
     * @return \AppEntity\AppAdminUsers|null
     */
    public function getRepliedBy()
    {
        return $this->repliedBy;
    }
}
