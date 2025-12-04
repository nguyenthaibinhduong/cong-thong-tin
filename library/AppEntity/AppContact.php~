<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppContact
 *
 * @ORM\Table(name="app_contact")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_contact")
 * 
 */
class AppContact extends AbstractEntityModel{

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
     * @ORM\Column(name="email", type="string", length=255, nullable=true)
     */
    protected $email;
    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=255, nullable=true)
     */
    protected $phone;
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
     * @ORM\Column(name="source", type="string", length=1024, nullable=true)
     */
    protected $source;
    /**
     * @var \AppEntity\AppContactReply
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppContactReply", mappedBy="contact",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_contact_reply")
     * @ORM\OrderBy({"id" = "ASC"})
     */
    protected $reply;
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
     * @return AppContact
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
     * Set email.
     *
     * @param string|null $email
     *
     * @return AppContact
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
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppContact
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
     * Set message.
     *
     * @param string|null $message
     *
     * @return AppContact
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
     * @return AppContact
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
     * @return AppContact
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
     * Set source.
     *
     * @param string|null $source
     *
     * @return AppContact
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
     * Constructor
     */
    public function __construct()
    {
        $this->reply = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Add reply.
     *
     * @param \AppEntity\AppContactReply $reply
     *
     * @return AppContact
     */
    public function addReply(\AppEntity\AppContactReply $reply)
    {
        $this->reply[] = $reply;

        return $this;
    }

    /**
     * Remove reply.
     *
     * @param \AppEntity\AppContactReply $reply
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeReply(\AppEntity\AppContactReply $reply)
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

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppContact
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
     * @return AppContact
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
