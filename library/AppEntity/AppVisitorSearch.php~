<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * Class AppVisitorSearch
 * @ORM\Table(name="app_visitor_search", options={"comment":"Bảng thống kê tìm kiếm"})
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_visitor_search")
 */
class AppVisitorSearch extends AbstractEntityModel{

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
     * @ORM\Column(name="type",  type="string", length=40, nullable=true)
     */
    protected $type;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="search_date", type="datetime", nullable=true, unique=false)
     */
    protected $searchDate;
    /**
     * @var string
     *
     * @ORM\Column(name="keyword",  type="string", length=1024, nullable=true)
     */
    protected $keyword;
    /**
     * @var string
     *
     * @ORM\Column(name="alias",  type="string", length=1024, nullable=true)
     */
    protected $alias;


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
     * @return AppVisitorSearch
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
     * Set searchDate.
     *
     * @param \DateTime|null $searchDate
     *
     * @return AppVisitorSearch
     */
    public function setSearchDate($searchDate = null)
    {
        $this->searchDate = $searchDate;

        return $this;
    }

    /**
     * Get searchDate.
     *
     * @return \DateTime|null
     */
    public function getSearchDate()
    {
        return $this->searchDate;
    }

    /**
     * Set keyword.
     *
     * @param string|null $keyword
     *
     * @return AppVisitorSearch
     */
    public function setKeyword($keyword = null)
    {
        $this->keyword = $keyword;

        return $this;
    }

    /**
     * Get keyword.
     *
     * @return string|null
     */
    public function getKeyword()
    {
        return $this->keyword;
    }

    /**
     * Set alias.
     *
     * @param string|null $alias
     *
     * @return AppVisitorSearch
     */
    public function setAlias($alias = null)
    {
        $this->alias = $alias;

        return $this;
    }

    /**
     * Get alias.
     *
     * @return string|null
     */
    public function getAlias()
    {
        return $this->alias;
    }
}
