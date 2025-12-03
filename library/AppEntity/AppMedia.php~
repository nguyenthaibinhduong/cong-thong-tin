<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppMedia
 *
 * @ORM\Table(name="app_media")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_media")
 * 
 */
class AppMedia extends AbstractEntityModel{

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
     * @ORM\Column(name="filename", type="string", length=255, nullable=true)
     */
    protected $filename;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="text",  nullable=true)
     */
    protected $description;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=true,options={"default":"1"})
     */
    protected $enabled=1;
    /**
     * @var integer
     *
     * @ORM\Column(name="wpid", type="integer", nullable=true,options={"default":"0"})
     */
    protected $wpid;

    /**
     * @var integer
     *
     * @ORM\Column(name="width", type="integer", nullable=true)
     */
    protected $width;

    /**
     * @var integer
     *
     * @ORM\Column(name="height", type="integer", nullable=true)
     */
    protected $height;

    /**
     * @var string
     *
     * @ORM\Column(name="content_type", type="string", length=255, nullable=true)
     */
    protected $contentType;

    /**
     * @var integer
     *
     * @ORM\Column(name="content_size", type="integer", nullable=true)
     */
    protected $contentSize;

    /**
     * @var string
     *
     * @ORM\Column(name="context", type="string", length=64, nullable=true)
     */
    protected $context;
    /**
     * @var string
     *
     * @ORM\Column(name="folder", type="string", length=64, nullable=true,options={"default":""})
     */
    protected $folder;

    /**
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppMediaGallery", mappedBy="media",indexBy="id", cascade={"persist", "remove", "merge"}, orphanRemoval=true)
     * @ORM\Cache(usage="READ_WRITE", region="app__gallery_media")
     * @ORM\JoinColumn(name="galleries", referencedColumnName="id", onDelete="CASCADE") 
     */
    protected $galleries;
    public function __toString() {
        $folder = $this->getFolder();
        if($folder):
            return $folder.'/'.$this->getFilename();
        endif;
         return $this->getFilename();
    }
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->galleries = new \Doctrine\Common\Collections\ArrayCollection();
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
     * Set name.
     *
     * @param string|null $name
     *
     * @return AppMedia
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
     * Set filename.
     *
     * @param string $filename
     *
     * @return AppMedia
     */
    public function setFilename($filename)
    {
        $this->filename = $filename;

        return $this;
    }

    /**
     * Get filename.
     *
     * @return string
     */
    public function getFilename()
    {
        return $this->filename;
    }

    /**
     * Set description.
     *
     * @param string|null $description
     *
     * @return AppMedia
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
     * Set enabled.
     *
     * @param bool|null $enabled
     *
     * @return AppMedia
     */
    public function setEnabled($enabled = null)
    {
        $this->enabled = $enabled;

        return $this;
    }

    /**
     * Get enabled.
     *
     * @return bool|null
     */
    public function getEnabled()
    {
        return $this->enabled;
    }

    /**
     * Set width.
     *
     * @param int|null $width
     *
     * @return AppMedia
     */
    public function setWidth($width = null)
    {
        $this->width = $width;

        return $this;
    }

    /**
     * Get width.
     *
     * @return int|null
     */
    public function getWidth()
    {
        return $this->width;
    }

    /**
     * Set height.
     *
     * @param int|null $height
     *
     * @return AppMedia
     */
    public function setHeight($height = null)
    {
        $this->height = $height;

        return $this;
    }

    /**
     * Get height.
     *
     * @return int|null
     */
    public function getHeight()
    {
        return $this->height;
    }

    /**
     * Set contentType.
     *
     * @param string|null $contentType
     *
     * @return AppMedia
     */
    public function setContentType($contentType = null)
    {
        $this->contentType = $contentType;

        return $this;
    }

    /**
     * Get contentType.
     *
     * @return string|null
     */
    public function getContentType()
    {
        return $this->contentType;
    }

    /**
     * Set contentSize.
     *
     * @param int|null $contentSize
     *
     * @return AppMedia
     */
    public function setContentSize($contentSize = null)
    {
        $this->contentSize = $contentSize;

        return $this;
    }

    /**
     * Get contentSize.
     *
     * @return int|null
     */
    public function getContentSize()
    {
        return $this->contentSize;
    }

    /**
     * Set context.
     *
     * @param string|null $context
     *
     * @return AppMedia
     */
    public function setContext($context = null)
    {
        $this->context = $context;

        return $this;
    }

    /**
     * Get context.
     *
     * @return string|null
     */
    public function getContext()
    {
        return $this->context;
    }

    /**
     * Set folder.
     *
     * @param string|null $folder
     *
     * @return AppMedia
     */
    public function setFolder($folder = null)
    {
        $this->folder = $folder;

        return $this;
    }

    /**
     * Get folder.
     *
     * @return string|null
     */
    public function getFolder()
    {
        return $this->folder;
    }

    /**
     * Add gallery.
     *
     * @param \AppEntity\AppMediaGallery $gallery
     *
     * @return AppMedia
     */
    public function addGallery(\AppEntity\AppMediaGallery $gallery)
    {
        $this->galleries[] = $gallery;

        return $this;
    }

    /**
     * Remove gallery.
     *
     * @param \AppEntity\AppMediaGallery $gallery
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeGallery(\AppEntity\AppMediaGallery $gallery)
    {
        return $this->galleries->removeElement($gallery);
    }

    /**
     * Get galleries.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getGalleries()
    {
        return $this->galleries;
    }

    /**
     * Set wpid.
     *
     * @param int|null $wpid
     *
     * @return AppMedia
     */
    public function setWpid($wpid = null)
    {
        $this->wpid = $wpid;

        return $this;
    }

    /**
     * Get wpid.
     *
     * @return int|null
     */
    public function getWpid()
    {
        return $this->wpid;
    }
}
