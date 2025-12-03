<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppMediaGallery
 *
 * @ORM\Table(name="app__gallery_media")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app__gallery_media")
 */
class AppMediaGallery extends AbstractEntityModel{

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=true,options={"default":"1"})
     */
    protected $enabled=1;

    /**
     * @var \AppEntity\AppGallery
     
     * @ORM\ManyToOne(targetEntity="AppEntity\AppGallery")
     * @ORM\Cache(usage="READ_WRITE", region="app_gallery")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="gallery_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $gallery;

    /**
     * @var \AppEntity\AppMedia

     * @ORM\ManyToOne(targetEntity="AppEntity\AppMedia")
     * @ORM\Cache(usage="READ_WRITE", region="app_media")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="media_id", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $media;

    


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
     * Set enabled.
     *
     * @param bool|null $enabled
     *
     * @return AppMediaGallery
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
     * Set gallery.
     *
     * @param \AppEntity\AppGallery|null $gallery
     *
     * @return AppMediaGallery
     */
    public function setGallery(\AppEntity\AppGallery $gallery = null)
    {
        $this->gallery = $gallery;

        return $this;
    }

    /**
     * Get gallery.
     *
     * @return \AppEntity\AppGallery|null
     */
    public function getGallery()
    {
        return $this->gallery;
    }

    /**
     * Set media.
     *
     * @param \AppEntity\AppMedia|null $media
     *
     * @return AppMediaGallery
     */
    public function setMedia(\AppEntity\AppMedia $media = null)
    {
        $this->media = $media;

        return $this;
    }

    /**
     * Get media.
     *
     * @return \AppEntity\AppMedia|null
     */
    public function getMedia()
    {
        return $this->media;
    }
}
