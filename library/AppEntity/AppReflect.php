<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppReflect
 *
 * @ORM\Table(name="app_reflect")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_reflect")
 * 
 */
class AppReflect extends AbstractEntityModel{

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var smallint
     *
     * @ORM\Column(name="sender_object", type="smallint", nullable=true)
     */
    protected $senderObject;
    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=true)
     */
    protected $name;
    /**
     * @var smallint
     *
     * @ORM\Column(name="show_name", type="smallint", nullable=true)
     */
    protected $showName;
    /**
     * @var string
     *
     * @ORM\Column(name="address", type="text", nullable=true)
     */
    protected $address;
    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=255, nullable=true)
     */
    protected $phone;
    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=255, nullable=true)
     */
    protected $email;
    /**
     * @var string
     *
     * @ORM\Column(name="subject", type="text",  nullable=true)
     */
    protected $subject;
    /**
     * @var string
     *
     * @ORM\Column(name="message", type="text",  nullable=true)
     */
    protected $message;

    /**
     * @var smallint
     *
     * @ORM\Column(name="status",  type="smallint",  nullable=true)
     */
    protected $status;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $created;
    /**
     * @var string
     *
     * @ORM\Column(name="documents", type="text", nullable=true)
     */
    protected $documents;
    /**
     * @var \AppEntity\AppReflectReply
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppReflectReply", mappedBy="reflect",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_reflect_reply")
     * @ORM\OrderBy({"id" = "ASC"})
     */
    protected $reply;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->reply = new \Doctrine\Common\Collections\ArrayCollection();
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
     * Set senderObject.
     *
     * @param int|null $senderObject
     *
     * @return AppReflect
     */
    public function setSenderObject($senderObject = null)
    {
        $this->senderObject = $senderObject;

        return $this;
    }

    /**
     * Get senderObject.
     *
     * @return int|null
     */
    public function getSenderObject()
    {
        return $this->senderObject;
    }

    /**
     * Set name.
     *
     * @param string|null $name
     *
     * @return AppReflect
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
     * Set showName.
     *
     * @param int|null $showName
     *
     * @return AppReflect
     */
    public function setShowName($showName = null)
    {
        $this->showName = $showName;

        return $this;
    }

    /**
     * Get showName.
     *
     * @return int|null
     */
    public function getShowName()
    {
        return $this->showName;
    }

    /**
     * Set address.
     *
     * @param string|null $address
     *
     * @return AppReflect
     */
    public function setAddress($address = null)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * Get address.
     *
     * @return string|null
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppReflect
     */
    public function setPhone($phone = null)
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Get phone.
     *
     * @return string|null
     */
    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * Set email.
     *
     * @param string|null $email
     *
     * @return AppReflect
     */
    public function setEmail($email = null)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get email.
     *
     * @return string|null
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set subject.
     *
     * @param string|null $subject
     *
     * @return AppReflect
     */
    public function setSubject($subject = null)
    {
        $this->subject = $subject;

        return $this;
    }

    /**
     * Get subject.
     *
     * @return string|null
     */
    public function getSubject()
    {
        return $this->subject;
    }

    /**
     * Set message.
     *
     * @param string|null $message
     *
     * @return AppReflect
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
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppReflect
     */
    public function setStatus($status = null)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status.
     *
     * @return int|null
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppReflect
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
     * Set documents.
     *
     * @param string|null $documents
     *
     * @return AppReflect
     */
    public function setDocuments($documents = null)
    {
        $this->documents = $documents;

        return $this;
    }

    /**
     * Get documents.
     *
     * @return string|null
     */
    public function getDocuments()
    {
        return $this->documents;
    }

    /**
     * Add reply.
     *
     * @param \AppEntity\AppReflectReply $reply
     *
     * @return AppReflect
     */
    public function addReply(\AppEntity\AppReflectReply $reply)
    {
        $this->reply[] = $reply;

        return $this;
    }

    /**
     * Remove reply.
     *
     * @param \AppEntity\AppReflectReply $reply
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeReply(\AppEntity\AppReflectReply $reply)
    {
        return $this->reply->removeElement($reply);
    }

    /**
     * Get reply.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getReply()
    {
        return $this->reply;
    }
}
