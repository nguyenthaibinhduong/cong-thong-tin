<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppContactReply
 *
 * @ORM\Table(name="app_contact_reply")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_contact_reply")
 * 
 */
class AppContactReply extends AbstractEntityModel{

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
     * @ORM\Column(name="name", type="string", length=255, nullable=true)
     */
    protected $name;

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
     * @var \AppEntity\AppContact
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppContact", inversedBy="reply")
     * @ORM\Cache(usage="READ_WRITE", region="app_contact")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="contact", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $contact;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="created_by", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $createdBy;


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
     * @return AppContactReply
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
     * Set message.
     *
     * @param string|null $message
     *
     * @return AppContactReply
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
     * @return AppContactReply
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
     * Set contact.
     *
     * @param \AppEntity\AppContact|null $contact
     *
     * @return AppContactReply
     */
    public function setContact(\AppEntity\AppContact $contact = null)
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * Get contact.
     *
     * @return \AppEntity\AppContact|null
     */
    public function getContact()
    {
        return $this->contact;
    }

    /**
     * Set createdBy.
     *
     * @param \AppEntity\AppAdminUsers|null $createdBy
     *
     * @return AppContactReply
     */
    public function setCreatedBy(\AppEntity\AppAdminUsers $createdBy = null)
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
}
