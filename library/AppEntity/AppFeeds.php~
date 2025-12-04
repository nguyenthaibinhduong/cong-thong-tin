<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppFeeds
 *
 * @ORM\Table(name="app_feeds")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_feeds")
 * 
 *  title,description,pubDate,updated,guid,atom:link,link,category,thumb,image
 */
class AppFeeds extends AbstractEntityModel {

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
    protected $title;

    /**
     * @var string
     *
     * @ORM\Column(name="description",  type="text", nullable=true)
     */
    protected $description;

    /**
     * @var string
     *
     * @ORM\Column(name="content",  type="text", nullable=true)
     */
    protected $content;

    /**
     * @ORM\Column(name="image", type="string",  length=1024, nullable=true, unique=false)
     */
    protected $image;

    /**
     * @ORM\Column(name="thumb", type="string",  length=1024, nullable=true, unique=false)
     */
    protected $thumb;

    /**
     * @var \AppEntity\AppCategories
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCategories")
     * @ORM\Cache(usage="READ_WRITE", region="app_categories")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="category", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $category;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="pub_date", type="datetime", nullable=true,  options={"comment":"thời gian publịc"})
     */
    protected $pubDate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="updated", type="datetime", nullable=true,  options={"comment":"thời gian update"})
     */
    protected $updated;

    /**
     * @ORM\Column(name="link", type="string",  length=1024, nullable=true, unique=false)
     */
    protected $link;

    /**
     * @ORM\Column(name="guid", type="string",  length=1024, nullable=true, unique=false)
     */
    protected $guid;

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
     * Set title.
     *
     * @param string|null $title
     *
     * @return AppFeeds
     */
    public function setTitle($title = null)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Get title.
     *
     * @return string|null
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set description.
     *
     * @param string|null $description
     *
     * @return AppFeeds
     */
    public function setDescription($description = null)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description.
     *
     * @return string|null
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppFeeds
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
     * Set image.
     *
     * @param string|null $image
     *
     * @return AppFeeds
     */
    public function setImage($image = null)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get image.
     *
     * @return string|null
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * Set thumb.
     *
     * @param string|null $thumb
     *
     * @return AppFeeds
     */
    public function setThumb($thumb = null)
    {
        $this->thumb = $thumb;

        return $this;
    }

    /**
     * Get thumb.
     *
     * @return string|null
     */
    public function getThumb()
    {
        return $this->thumb;
    }

    /**
     * Set pubDate.
     *
     * @param \DateTime|null $pubDate
     *
     * @return AppFeeds
     */
    public function setPubDate($pubDate = null)
    {
        $this->pubDate = $pubDate;

        return $this;
    }

    /**
     * Get pubDate.
     *
     * @return \DateTime|null
     */
    public function getPubDate()
    {
        return $this->pubDate;
    }

    /**
     * Set updated.
     *
     * @param \DateTime|null $updated
     *
     * @return AppFeeds
     */
    public function setUpdated($updated = null)
    {
        $this->updated = $updated;

        return $this;
    }

    /**
     * Get updated.
     *
     * @return \DateTime|null
     */
    public function getUpdated()
    {
        return $this->updated;
    }

    /**
     * Set link.
     *
     * @param string|null $link
     *
     * @return AppFeeds
     */
    public function setLink($link = null)
    {
        $this->link = $link;

        return $this;
    }

    /**
     * Get link.
     *
     * @return string|null
     */
    public function getLink()
    {
        return $this->link;
    }

    /**
     * Set guid.
     *
     * @param string|null $guid
     *
     * @return AppFeeds
     */
    public function setGuid($guid = null)
    {
        $this->guid = $guid;

        return $this;
    }

    /**
     * Get guid.
     *
     * @return string|null
     */
    public function getGuid()
    {
        return $this->guid;
    }

    /**
     * Set category.
     *
     * @param \AppEntity\AppCategories|null $category
     *
     * @return AppFeeds
     */
    public function setCategory(?\AppEntity\AppCategories $category = null)
    {
        $this->category = $category;

        return $this;
    }

    /**
     * Get category.
     *
     * @return \AppEntity\AppCategories|null
     */
    public function getCategory()
    {
        return $this->category;
    }
}
