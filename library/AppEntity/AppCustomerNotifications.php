<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppCustomerNotifications
 *
 * @ORM\Table(name="app_customer_notifications")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_customer_notifications")
 */
class AppCustomerNotifications extends AbstractEntityModel{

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
     * @ORM\Column(name="content", type="string", type="text", nullable=true)
     */
    protected $content;
    /**
     * @var string
     *
     * @ORM\Column(name="heading", type="string", type="text", nullable=true)
     */
    protected $heading;
    /**
     * @var string
     *
     * @ORM\Column(name="reflink", type="string", length=500, nullable=true)
     */
    protected $reflink;
    /**
     * @var string
     *
     * @ORM\Column(name="reflinkmobile", type="string", length=500, nullable=true)
     */
    protected $refmobile;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true, unique=false, options={"comment":"thoi gian tao thong bao"})
     */
    protected $created;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", nullable=true,options={"comment":"Doi tuong nhan thong bao"})
     */
    protected $type;

    /**
     * @var \AppEntity\AppCustomers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomers")
     * @ORM\Cache(usage="READ_WRITE", region="app_customers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="sentfrom", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $sentfrom;
    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppCustomers",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app__notification_customer")
     * @ORM\JoinTable(name="app__notification_customer",
     *   joinColumns={
     *     @ORM\JoinColumn(name="notification_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     *   },
     *   inverseJoinColumns={
     *     @ORM\JoinColumn(name="customer_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     *   }
     * )
     */
    protected $customers;
    
    /**
     * @ORM\Column(name="image", type="text",  precision=0, scale=0, nullable=true, unique=false)
     */
    protected $image;
   /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppCustomers",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app__notiread_customer")
     * @ORM\JoinTable(name="app__notiread_customer",
     *   joinColumns={
     *     @ORM\JoinColumn(name="noti_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     *   },
     *   inverseJoinColumns={
     *     @ORM\JoinColumn(name="customer_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     *   }
     * )
     */
     protected $readCustomer;
     
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->customers = new \Doctrine\Common\Collections\ArrayCollection();
        $this->readCustomer = new \Doctrine\Common\Collections\ArrayCollection();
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
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppCustomerNotifications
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
     * @return AppCustomerNotifications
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
     * @return AppCustomerNotifications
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
     * Set refmobile.
     *
     * @param string|null $refmobile
     *
     * @return AppCustomerNotifications
     */
    public function setRefmobile($refmobile = null)
    {
        $this->refmobile = $refmobile;

        return $this;
    }

    /**
     * Get refmobile.
     *
     * @return string|null
     */
    public function getRefmobile()
    {
        return $this->refmobile;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppCustomerNotifications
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
     * Set type.
     *
     * @param string|null $type
     *
     * @return AppCustomerNotifications
     */
    public function setType($type = null)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type.
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set image.
     *
     * @param string $image
     *
     * @return AppCustomerNotifications
     */
    public function setImage($image)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get image.
     *
     * @return string
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * Set sentfrom.
     *
     * @param \AppEntity\AppCustomers|null $sentfrom
     *
     * @return AppCustomerNotifications
     */
    public function setSentfrom(?\AppEntity\AppCustomers $sentfrom = null)
    {
        $this->sentfrom = $sentfrom;

        return $this;
    }

    /**
     * Get sentfrom.
     *
     * @return \AppEntity\AppCustomers|null
     */
    public function getSentfrom()
    {
        return $this->sentfrom;
    }

    /**
     * Add customer.
     *
     * @param \AppEntity\AppCustomers $customer
     *
     * @return AppCustomerNotifications
     */
    public function addCustomer(\AppEntity\AppCustomers $customer)
    {
        $this->customers[] = $customer;

        return $this;
    }

    /**
     * Remove customer.
     *
     * @param \AppEntity\AppCustomers $customer
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeCustomer(\AppEntity\AppCustomers $customer)
    {
        return $this->customers->removeElement($customer);
    }

    /**
     * Get customers.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getCustomers()
    {
        return $this->customers;
    }

    /**
     * Add readCustomer.
     *
     * @param \AppEntity\AppCustomers $readCustomer
     *
     * @return AppCustomerNotifications
     */
    public function addReadCustomer(\AppEntity\AppCustomers $readCustomer)
    {
        $this->readCustomer[] = $readCustomer;

        return $this;
    }

    /**
     * Remove readCustomer.
     *
     * @param \AppEntity\AppCustomers $readCustomer
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeReadCustomer(\AppEntity\AppCustomers $readCustomer)
    {
        return $this->readCustomer->removeElement($readCustomer);
    }

    /**
     * Get readCustomer.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getReadCustomer()
    {
        return $this->readCustomer;
    }
}
