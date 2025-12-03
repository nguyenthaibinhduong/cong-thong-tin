<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * AppBlocks
 *
 * @ORM\Table(name="app_blocks")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_blocks")
 */
class AppBlocks  extends AbstractEntityModel{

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
     * @ORM\Column(name="name",  type="string", length=255, nullable=true)
     */
    protected $name;
    /**
     * @var string
     *
     * @ORM\Column(name="subname",  type="string", length=255, nullable=true)
     */
    protected $subname;
    /**
     * @var smallint
     *
     * @ORM\Column(name="type", type="smallint", nullable=true,options={"default":"1"})
     */
    protected $type;
    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true)
     */
    protected $status;
    
    /**
     * @var text
     *
     * @ORM\Column(name="content", type="text", nullable=true)
     */
    protected $content;
    /**
     * @var text
     *
     * @ORM\Column(name="config", type="text", nullable=true)
     */
    protected $config;
    /**
     * @var string
     *
     * @ORM\Column(name="block_template", type="string",length=255, nullable=true)
     */
    protected $blockTemplate;
    /**
     * @var string
     *
     * @ORM\Column(name="main_system", type="string",length=255, nullable=true, options={"default":""})
     */
    protected $mainSystem = '';
    /**
     * @var string
     * các hệ thống tham gia
     * Lưu dạng string như sau: _nongsan_bds_tram_: '_'.implode('_',systemIds).'_'
     *
     * @ORM\Column(name="join_systems", type="string",length=1024, nullable=true, options={"default":""})
     */
    protected $joinSystems = '';
    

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
     * @return AppBlocks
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
     * Set subname.
     *
     * @param string|null $subname
     *
     * @return AppBlocks
     */
    public function setSubname($subname = null)
    {
        $this->subname = $subname;

        return $this;
    }

    /**
     * Get subname.
     *
     * @return string|null
     */
    public function getSubname()
    {
        return $this->subname;
    }

    /**
     * Set type.
     *
     * @param int|null $type
     *
     * @return AppBlocks
     */
    public function setType($type = null)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type.
     *
     * @return int|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppBlocks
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
     * Set content.
     *
     * @param string|null $content
     *
     * @return AppBlocks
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
     * Set config.
     *
     * @param string|null $config
     *
     * @return AppBlocks
     */
    public function setConfig($config = null)
    {
        $this->config = $config;

        return $this;
    }

    /**
     * Get config.
     *
     * @return string|null
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Set blockTemplate.
     *
     * @param string|null $blockTemplate
     *
     * @return AppBlocks
     */
    public function setBlockTemplate($blockTemplate = null)
    {
        $this->blockTemplate = $blockTemplate;

        return $this;
    }

    /**
     * Get blockTemplate.
     *
     * @return string|null
     */
    public function getBlockTemplate()
    {
        return $this->blockTemplate;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppBlocks
     */
    public function setMainSystem($mainSystem = null)
    {
        $this->mainSystem = $mainSystem;

        return $this;
    }

    /**
     * Get mainSystem.
     *
     * @return string|null
     */
    public function getMainSystem()
    {
        return $this->mainSystem;
    }

    /**
     * Set joinSystems.
     *
     * @param string|null $joinSystems
     *
     * @return AppBlocks
     */
    public function setJoinSystems($joinSystems = null)
    {
        $this->joinSystems = $joinSystems;

        return $this;
    }

    /**
     * Get joinSystems.
     *
     * @return string|null
     */
    public function getJoinSystems()
    {
        return $this->joinSystems;
    }
}
