<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppYoutubeFeeds
 *
 * @ORM\Table(name="app_youtube_feeds")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_youtube_feeds")
 * 
 *  
 */
class AppYoutubeFeeds extends AbstractEntityModel {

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
     * @ORM\Column(name="url",  type="text", nullable=true)
     */
    protected $url;

    /**
     * @var string
     *
     * @ORM\Column(name="yt_id",  type="string",length=100, nullable=true)
     */
    protected $ytId;

    /**
     * @ORM\Column(name="image", type="string",  length=1024, nullable=true, unique=false)
     */
    protected $image;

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
     * @ORM\Column(name="published", type="datetime", nullable=true,  options={"comment":"thời gian publịc"})
     */
    protected $published;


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
     * @return AppYoutubeFeeds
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
     * Set url.
     *
     * @param string|null $url
     *
     * @return AppYoutubeFeeds
     */
    public function setUrl($url = null)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get url.
     *
     * @return string|null
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set ytId.
     *
     * @param string|null $ytId
     *
     * @return AppYoutubeFeeds
     */
    public function setYtId($ytId = null)
    {
        $this->ytId = $ytId;

        return $this;
    }

    /**
     * Get ytId.
     *
     * @return string|null
     */
    public function getYtId()
    {
        return $this->ytId;
    }

    /**
     * Set image.
     *
     * @param string|null $image
     *
     * @return AppYoutubeFeeds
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
     * Set published.
     *
     * @param \DateTime|null $published
     *
     * @return AppYoutubeFeeds
     */
    public function setPublished($published = null)
    {
        $this->published = $published;

        return $this;
    }

    /**
     * Get published.
     *
     * @return \DateTime|null
     */
    public function getPublished()
    {
        return $this->published;
    }

    /**
     * Set category.
     *
     * @param \AppEntity\AppCategories|null $category
     *
     * @return AppYoutubeFeeds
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
