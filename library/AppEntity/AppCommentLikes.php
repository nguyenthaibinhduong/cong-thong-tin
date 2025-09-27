<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * Class AppCommentLikes
 * @ORM\Table(name="app__comment_like")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app__comment_like")
 */
class AppCommentLikes extends AbstractEntityModel {

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var \AppEntity\AppComments
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppComments",inversedBy="likes")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="comment", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $comment;

    /**
     * @var \AppEntity\AppCustomers
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="customer", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $customer;
    /**
     * @var \AppEntity\AppVisitorIp
     * 
     * @ORM\ManyToOne(targetEntity="AppEntity\AppVisitorIp")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="visitor", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $visitor;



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
     * Set comment.
     *
     * @param \AppEntity\AppComments|null $comment
     *
     * @return AppCommentLikes
     */
    public function setComment(\AppEntity\AppComments $comment = null)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment.
     *
     * @return \AppEntity\AppComments|null
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set customer.
     *
     * @param \AppEntity\AppCustomers|null $customer
     *
     * @return AppCommentLikes
     */
    public function setCustomer(\AppEntity\AppCustomers $customer = null)
    {
        $this->customer = $customer;

        return $this;
    }

    /**
     * Get customer.
     *
     * @return \AppEntity\AppCustomers|null
     */
    public function getCustomer()
    {
        return $this->customer;
    }

    /**
     * Set visitor.
     *
     * @param \AppEntity\AppVisitorIp|null $visitor
     *
     * @return AppCommentLikes
     */
    public function setVisitor(\AppEntity\AppVisitorIp $visitor = null)
    {
        $this->visitor = $visitor;

        return $this;
    }

    /**
     * Get visitor.
     *
     * @return \AppEntity\AppVisitorIp|null
     */
    public function getVisitor()
    {
        return $this->visitor;
    }
}
