<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppPosts
 *
 * @ORM\Table(name="app_comments")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_comments")
 */
class AppComments extends AbstractEntityModel {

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
     * @ORM\Column(name="content",  type="text", nullable=true)
     */
    protected $content;
   
    /**
     * @var type
     * type=product or post
     * @ORM\Column(name="type",  type="string", length=255, nullable=true)
     */
    protected $type;
    /**
     * @var type
     * Tên (nếu là người chưa đăng nhập)
     * @ORM\Column(name="created_name",  type="string", length=255, nullable=true)
     */
    protected $createdName;
    /**
     * @var type
     * Email (nếu là người chưa đăng nhập)
     * @ORM\Column(name="email",  type="string", length=255, nullable=true)
     */
    protected $email;
    /**
     * @var type
     * Điện thoại (nếu là người chưa đăng nhập)
     * @ORM\Column(name="phone",  type="string", length=255, nullable=true)
     */
    protected $phone;
    
    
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
     * @var \AppEntity\AppCustomers
     * 
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="created_by", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $createdBy;
     /**
     * @var \AppEntity\AppPosts
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppPosts")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="post", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $post;
     /**
     * @var \AppEntity\AppComments
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppComments", inversedBy="children")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="reply_of", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $replyOf;
    /**
     * @var \AppEntity\AppComments
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppComments", mappedBy="replyOf",indexBy="id")
     * @ORM\Cache(usage="READ_WRITE", region="app_comments")
     * @ORM\OrderBy({"id" = "ASC"})
     */
    protected $children;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $created;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="rating", type="decimal", precision=2, scale=1,nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $rating;
   
    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true)
     */
    protected $status;
  /**
     * @var \AppEntity\AppCommentLikes
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppCommentLikes", mappedBy="comment",indexBy="id")
     * @ORM\OrderBy({"id" = "ASC"})
     */
    protected $likes;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->children = new \Doctrine\Common\Collections\ArrayCollection();
        $this->likes = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppComments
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
     * Set type.
     *
     * @param string|null $type
     *
     * @return AppComments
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
     * Set createdName.
     *
     * @param string|null $createdName
     *
     * @return AppComments
     */
    public function setCreatedName($createdName = null)
    {
        $this->createdName = $createdName;

        return $this;
    }

    /**
     * Get createdName.
     *
     * @return string|null
     */
    public function getCreatedName()
    {
        return $this->createdName;
    }

    /**
     * Set email.
     *
     * @param string|null $email
     *
     * @return AppComments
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
     * @return AppComments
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
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppComments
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
     * Set rating.
     *
     * @param string|null $rating
     *
     * @return AppComments
     */
    public function setRating($rating = null)
    {
        $this->rating = $rating;

        return $this;
    }

    /**
     * Get rating.
     *
     * @return string|null
     */
    public function getRating()
    {
        return $this->rating;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppComments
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
     * Set visitor.
     *
     * @param \AppEntity\AppVisitorIp|null $visitor
     *
     * @return AppComments
     */
    public function setVisitor(?\AppEntity\AppVisitorIp $visitor = null)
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

    /**
     * Set createdBy.
     *
     * @param \AppEntity\AppCustomers|null $createdBy
     *
     * @return AppComments
     */
    public function setCreatedBy(?\AppEntity\AppCustomers $createdBy = null)
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    /**
     * Get createdBy.
     *
     * @return \AppEntity\AppCustomers|null
     */
    public function getCreatedBy()
    {
        return $this->createdBy;
    }

    /**
     * Set post.
     *
     * @param \AppEntity\AppPosts|null $post
     *
     * @return AppComments
     */
    public function setPost(?\AppEntity\AppPosts $post = null)
    {
        $this->post = $post;

        return $this;
    }

    /**
     * Get post.
     *
     * @return \AppEntity\AppPosts|null
     */
    public function getPost()
    {
        return $this->post;
    }

    /**
     * Set replyOf.
     *
     * @param \AppEntity\AppComments|null $replyOf
     *
     * @return AppComments
     */
    public function setReplyOf(?\AppEntity\AppComments $replyOf = null)
    {
        $this->replyOf = $replyOf;

        return $this;
    }

    /**
     * Get replyOf.
     *
     * @return \AppEntity\AppComments|null
     */
    public function getReplyOf()
    {
        return $this->replyOf;
    }

    /**
     * Add child.
     *
     * @param \AppEntity\AppComments $child
     *
     * @return AppComments
     */
    public function addChild(\AppEntity\AppComments $child)
    {
        $this->children[] = $child;

        return $this;
    }

    /**
     * Remove child.
     *
     * @param \AppEntity\AppComments $child
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeChild(\AppEntity\AppComments $child)
    {
        return $this->children->removeElement($child);
    }

    /**
     * Get children.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getChildren()
    {
        return $this->children;
    }

    /**
     * Add like.
     *
     * @param \AppEntity\AppCommentLikes $like
     *
     * @return AppComments
     */
    public function addLike(\AppEntity\AppCommentLikes $like)
    {
        $this->likes[] = $like;

        return $this;
    }

    /**
     * Remove like.
     *
     * @param \AppEntity\AppCommentLikes $like
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeLike(\AppEntity\AppCommentLikes $like)
    {
        return $this->likes->removeElement($like);
    }

    /**
     * Get likes.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getLikes()
    {
        return $this->likes;
    }
}
