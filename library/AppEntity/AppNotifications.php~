<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppNotifications
 *
 * @ORM\Table(name="app_notifications")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_notifications")
 */
class AppNotifications extends AbstractEntityModel{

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
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    protected $content;
    /**
     * @var string
     *
     * @ORM\Column(name="heading", type="string", length=500, nullable=true)
     */
    protected $heading;
    /**
     * @var string
     *
     * @ORM\Column(name="reflink", type="string", length=500, nullable=true)
     */
    protected $reflink;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers", inversedBy="notification")
     * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="user", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $user;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true, unique=false, options={"comment":"thoi gian tao thong bao"})
     */
    protected $created;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="readtime", type="datetime", nullable=true, unique=false, options={"comment":"thoi gian doc thong bao"})
     */
    protected $readtime;

    /**
     * @var \AppEntity\AppAdminUsers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppAdminUsers")
     * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="sentfrom", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $sentfrom;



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
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppNotifications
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

    /**
     * Set heading.
     *
     * @param string|null $heading
     *
     * @return AppNotifications
     */
    public function setHeading($heading = null)
    {
        $this->heading = $heading;

        return $this;
    }

    /**
     * Get heading.
     *
     * @return string|null
     */
    public function getHeading()
    {
        return $this->heading;
    }

    /**
     * Set reflink.
     *
     * @param string|null $reflink
     *
     * @return AppNotifications
     */
    public function setReflink($reflink = null)
    {
        $this->reflink = $reflink;

        return $this;
    }

    /**
     * Get reflink.
     *
     * @return string|null
     */
    public function getReflink()
    {
        return $this->reflink;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppNotifications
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
     * Set readtime.
     *
     * @param \DateTime|null $readtime
     *
     * @return AppNotifications
     */
    public function setReadtime($readtime = null)
    {
        $this->readtime = $readtime;

        return $this;
    }

    /**
     * Get readtime.
     *
     * @return \DateTime|null
     */
    public function getReadtime()
    {
        return $this->readtime;
    }

    /**
     * Set user.
     *
     * @param \AppEntity\AppAdminUsers|null $user
     *
     * @return AppNotifications
     */
    public function setUser(\AppEntity\AppAdminUsers $user = null)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * Get user.
     *
     * @return \AppEntity\AppAdminUsers|null
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * Set sentfrom.
     *
     * @param \AppEntity\AppAdminUsers|null $sentfrom
     *
     * @return AppNotifications
     */
    public function setSentfrom(\AppEntity\AppAdminUsers $sentfrom = null)
    {
        $this->sentfrom = $sentfrom;

        return $this;
    }

    /**
     * Get sentfrom.
     *
     * @return \AppEntity\AppAdminUsers|null
     */
    public function getSentfrom()
    {
        return $this->sentfrom;
    }
}
