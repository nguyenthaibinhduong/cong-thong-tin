<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppGallery
 *
 * @ORM\Table(name="app_gallery")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_gallery")
 */
class AppGallery extends AbstractEntityModel{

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
     * @ORM\Column(name="context", type="string", length=64, nullable=true)
     */
    protected $context;

    /**
     * @var string
     *
     * @ORM\Column(name="default_format", type="string", length=255, nullable=true)
     */
    protected $defaultFormat;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=true)
     */
    protected $enabled=1;

    /**
     *
     * @ORM\OneToMany(targetEntity="AppEntity\AppMediaGallery", mappedBy="gallery",indexBy="id", cascade={"persist", "remove", "merge"}, orphanRemoval=true)
     * @ORM\Cache(usage="READ_WRITE", region="app__gallery_media")
     * @ORM\OrderBy({"id" = "ASC"})
     * @ORM\JoinColumn(name="medias", referencedColumnName="id", onDelete="CASCADE") 
     */
    protected $medias;
    public function __toString() {
        if($this->medias->count()):
            $media = $this->medias->first()->getMedia();
            return $media->__toString();
        endif;
        return '';
    }
   
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->medias = new \Doctrine\Common\Collections\ArrayCollection();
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
     * @return AppGallery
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
     * Set context.
     *
     * @param string|null $context
     *
     * @return AppGallery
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
     * Set defaultFormat.
     *
     * @param string|null $defaultFormat
     *
     * @return AppGallery
     */
    public function setDefaultFormat($defaultFormat = null)
    {
        $this->defaultFormat = $defaultFormat;

        return $this;
    }

    /**
     * Get defaultFormat.
     *
     * @return string|null
     */
    public function getDefaultFormat()
    {
        return $this->defaultFormat;
    }

    /**
     * Set enabled.
     *
     * @param bool|null $enabled
     *
     * @return AppGallery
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
     * Add media.
     *
     * @param \AppEntity\AppMediaGallery $media
     *
     * @return AppGallery
     */
    public function addMedia(\AppEntity\AppMediaGallery $media)
    {
        $this->medias[] = $media;

        return $this;
    }

    /**
     * Remove media.
     *
     * @param \AppEntity\AppMediaGallery $media
     *
     * @return boolean TRUE if this collection contained the specified element, FALSE otherwise.
     */
    public function removeMedia(\AppEntity\AppMediaGallery $media)
    {
        return $this->medias->removeElement($media);
    }

    /**
     * Get medias.
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getMedias()
    {
        return $this->medias;
    }
}
