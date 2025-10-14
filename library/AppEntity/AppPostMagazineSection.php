<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppPostMagazineSection 
 *
 * @ORM\Table(name="app_post_magazine_section")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_post_magazine_section")
 */
class AppPostMagazineSection  extends AbstractEntityModel{
     /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;
     /**
     * @var \AppEntity\AppPostEMagazine
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppPostEMagazine", inversedBy="sections")
     * @ORM\Cache(usage="READ_WRITE", region="app_post_e_magazine")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="post", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $post;
     /**
     * @var string
     *
     * @ORM\Column(name="type", type="string",length=20, nullable=true,options={"comment":"","default":"text"})
     */
    protected $type;
     /**
     * @var string
     *
     * @ORM\Column(name="position", type="text", nullable=true,options={"comment":"Vị trí, có thể sử dụng key hoặc mở rộng viết style thêm"})
     */
    protected $position;
     /**
     * @var smallint
     *
     * @ORM\Column(name="ordering", type="smallint", nullable=true,options={"default":"0"})
     */
    protected $ordering;
    /**
     * @var text
     *
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    protected $content;
    /**
     * @var text
     *
     * @ORM\Column(name="data", type="text", nullable=true)
     */
    protected $data;

   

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
     * Set type.
     *
     * @param string|null $type
     *
     * @return AppPostMagazineSection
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
     * Set position.
     *
     * @param string|null $position
     *
     * @return AppPostMagazineSection
     */
    public function setPosition($position = null)
    {
        $this->position = $position;

        return $this;
    }

    /**
     * Get position.
     *
     * @return string|null
     */
    public function getPosition()
    {
        return $this->position;
    }

    /**
     * Set ordering.
     *
     * @param int|null $ordering
     *
     * @return AppPostMagazineSection
     */
    public function setOrdering($ordering = null)
    {
        $this->ordering = $ordering;

        return $this;
    }

    /**
     * Get ordering.
     *
     * @return int|null
     */
    public function getOrdering()
    {
        return $this->ordering;
    }

    /**
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppPostMagazineSection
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
     * Set data.
     *
     * @param string|null $data
     *
     * @return AppPostMagazineSection
     */
    public function setData($data = null)
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Get data.
     *
     * @return string|null
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * Set post.
     *
     * @param \AppEntity\AppPostEMagazine|null $post
     *
     * @return AppPostMagazineSection
     */
    public function setPost(?\AppEntity\AppPostEMagazine $post = null)
    {
        $this->post = $post;

        return $this;
    }

    /**
     * Get post.
     *
     * @return \AppEntity\AppPostEMagazine|null
     */
    public function getPost()
    {
        return $this->post;
    }
}
