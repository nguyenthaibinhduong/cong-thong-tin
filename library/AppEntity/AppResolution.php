<?php


namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppResolution
 *
 * @ORM\Table(name="app_resolution")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_resolution")
 */
class AppResolution extends AbstractEntityModel{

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
     * Số / ký hiệu
     * @ORM\Column(name="code",  type="text", nullable=true)
     */
    protected $code;
    /**
     * @var string
     * Trích yếu
     * @ORM\Column(name="short_desc",  type="text", nullable=true)
     */
    protected $shortDesc;

    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true)
     */
    protected $status;
    /**
     * @var integer
     *
     * @ORM\Column(name="ordering", type="integer", nullable=true)
     */
    protected $ordering;
    /**
     * @var string
     *
     * @ORM\Column(name="document_file", type="text", nullable=true)
     */
    protected $documentFile;
    
     /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true,  options={"comment":"thời gian gui"})
     */
    protected $created;
    
     /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_of_issue", type="datetime", nullable=true,  options={"comment":"Ngày ban hành"})
     */
    protected $dateOfIssue;
    /**
     * @var \AppEntity\AppOrganization
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppOrganization")
     * @ORM\Cache(usage="READ_WRITE", region="app_organization")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="organization", referencedColumnName="id",nullable=true,onDelete="set null")
     * })
     */
    protected $organization;
   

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
     * Set code.
     *
     * @param string|null $code
     *
     * @return AppResolution
     */
    public function setCode($code = null)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code.
     *
     * @return string|null
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set shortDesc.
     *
     * @param string|null $shortDesc
     *
     * @return AppResolution
     */
    public function setShortDesc($shortDesc = null)
    {
        $this->shortDesc = $shortDesc;

        return $this;
    }

    /**
     * Get shortDesc.
     *
     * @return string|null
     */
    public function getShortDesc()
    {
        return $this->shortDesc;
    }

    /**
     * Set status.
     *
     * @param int|null $status
     *
     * @return AppResolution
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
     * Set ordering.
     *
     * @param int|null $ordering
     *
     * @return AppResolution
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
     * Set documentFile.
     *
     * @param string|null $documentFile
     *
     * @return AppResolution
     */
    public function setDocumentFile($documentFile = null)
    {
        $this->documentFile = $documentFile;

        return $this;
    }

    /**
     * Get documentFile.
     *
     * @return string|null
     */
    public function getDocumentFile()
    {
        return $this->documentFile;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppResolution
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
     * Set dateOfIssue.
     *
     * @param \DateTime|null $dateOfIssue
     *
     * @return AppResolution
     */
    public function setDateOfIssue($dateOfIssue = null)
    {
        $this->dateOfIssue = $dateOfIssue;

        return $this;
    }

    /**
     * Get dateOfIssue.
     *
     * @return \DateTime|null
     */
    public function getDateOfIssue()
    {
        return $this->dateOfIssue;
    }

    /**
     * Set organization.
     *
     * @param \AppEntity\AppOrganization|null $organization
     *
     * @return AppResolution
     */
    public function setOrganization(?\AppEntity\AppOrganization $organization = null)
    {
        $this->organization = $organization;

        return $this;
    }

    /**
     * Get organization.
     *
     * @return \AppEntity\AppOrganization|null
     */
    public function getOrganization()
    {
        return $this->organization;
    }
}
