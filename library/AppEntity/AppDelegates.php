<?php

declare(strict_types=1);

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * AppDelegates
 *
 * @ORM\Table(name="app_delegates")
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_delegates")
 */
class AppDelegates extends AbstractEntityModel
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    protected $id;

    /**
     * Họ và tên Đại biểu (Tương đương 'name' trong Post)
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=true)
     */
    protected $name;

    /**
     * Ngày sinh
     * @var \DateTime
     *
     * @ORM\Column(name="date_of_birth", type="date", nullable=true)
     */
    protected $dateOfBirth;

    /**
     * Quê quán/Nơi sinh
     * @var string
     *
     * @ORM\Column(name="birth_place", type="string", length=500, nullable=true)
     */
    protected $birthPlace;

    /**
     * Trình độ học vấn (Thạc sĩ Kinh tế,...)
     * @var string
     *
     * @ORM\Column(name="education_level", type="text", nullable=true)
     */
    protected $educationLevel;

    /**
     * Chức vụ hiện tại (Chủ tịch, Phó Chủ tịch,...)
     * @var string
     *
     * @ORM\Column(name="position", type="string", length=255, nullable=true)
     */
    protected $position;

    /**
     * Đường dẫn ảnh đại diện
     * @var string
     *
     * @ORM\Column(name="image", type="string", length=500, nullable=true)
     */
    protected $image;

    // --- BỔ SUNG: Thứ tự sắp xếp ---
    /**
     * Thứ tự sắp xếp
     * @var integer
     *
     * @ORM\Column(name="ordering", type="smallint", nullable=true, options={"default":1})
     */
    protected $ordering = 1;

    // --- BỔ SUNG: Cấp bậc / Level ---
    /**
     * Cấp bậc của Đại biểu (Ví dụ: 1-Chủ tịch, 2-Phó Chủ tịch,...)
     * @var integer
     *
     * @ORM\Column(name="level", type="smallint", nullable=true, options={"default":1})
     */
    protected $level = 1;

    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppTerms")
     * @ORM\Cache(usage="READ_WRITE", region="app_terms")
     * @ORM\JoinTable(name="app__delegate_term",
     * joinColumns={
     * @ORM\JoinColumn(name="delegate_id", referencedColumnName="id", onDelete="CASCADE")
     * },
     * inverseJoinColumns={
     * @ORM\JoinColumn(name="term_id", referencedColumnName="id", onDelete="CASCADE")
     * }
     * )
     */
    protected $terms;

    // --- Các trường chung khác ---

    /**
     * @var smallint
     *
     * @ORM\Column(name="status", type="smallint", nullable=true, options={"default":1})
     */
    protected $status = 1;



    /**
     * @var \Doctrine\Common\Collections\Collection
     *
     * @ORM\ManyToMany(targetEntity="AppEntity\AppCommittees", inversedBy="delegates")
     * @ORM\Cache(usage="READ_WRITE", region="app_committees")
     * @ORM\JoinTable(name="app__delegate_committee",
     * joinColumns={
     * @ORM\JoinColumn(name="delegate_id", referencedColumnName="id", onDelete="CASCADE")
     * },
     * inverseJoinColumns={
     * @ORM\JoinColumn(name="committee_id", referencedColumnName="id", onDelete="CASCADE")
     * }
     * )
     */
    protected $committees;

    public function __construct()
    {
        // Khởi tạo Collection cho mối quan hệ Many-to-Many
        $this->terms = new ArrayCollection();
        $this->committees = new ArrayCollection(); // Khởi tạo Committees

    }

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }
    public function setName($name = null)
    {
        $this->name = $name;
        return $this;
    }

    // --- Ngày sinh ---
    public function getDateOfBirth()
    {
        return $this->dateOfBirth;
    }
    public function setDateOfBirth($dateOfBirth = null)
    {
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }

    // --- Quê quán ---
    public function getBirthPlace()
    {
        return $this->birthPlace;
    }
    public function setBirthPlace($birthPlace = null)
    {
        $this->birthPlace = $birthPlace;
        return $this;
    }

    // --- Trình độ học vấn ---
    public function getEducationLevel()
    {
        return $this->educationLevel;
    }
    public function setEducationLevel($educationLevel = null)
    {
        $this->educationLevel = $educationLevel;
        return $this;
    }

    // --- Chức vụ ---
    public function getPosition()
    {
        return $this->position;
    }
    public function setPosition($position = null)
    {
        $this->position = $position;
        return $this;
    }

    // --- Ảnh đại diện ---
    public function getImage()
    {
        return $this->image;
    }
    public function setImage($image = null)
    {
        $this->image = $image;
        return $this;
    }

    // --- Thứ tự sắp xếp ---
    public function getOrdering()
    {
        return $this->ordering;
    }
    public function setOrdering($ordering = null)
    {
        $this->ordering = $ordering;
        return $this;
    }

    // --- Cấp bậc / Level ---
    public function getLevel()
    {
        return $this->level;
    }
    public function setLevel($level = null)
    {
        $this->level = $level;
        return $this;
    }

    // --- Nhiệm kỳ (Terms) - Many-to-Many ---

    /**
     * @return Collection<\AppEntity\AppTerms>
     */
    public function getTerms()
    {
        return $this->terms;
    }

    /**
     * @param \AppEntity\AppTerms $term
     * @return self
     */
    public function addTerm(\AppEntity\AppTerms $term): self
    {
        if (!$this->terms->contains($term)) {
            $this->terms->add($term);
        }
        return $this;
    }

    /**
     * @param \AppEntity\AppTerms $term
     * @return self
     */
    public function removeTerm(\AppEntity\AppTerms $term): self
    {
        $this->terms->removeElement($term);
        return $this;
    }


    public function getStatus()
    {
        return $this->status;
    }
    public function setStatus($status = null)
    {
        $this->status = $status;
        return $this;
    }

    public function getCommittees(): Collection
    {
        return $this->committees;
    }

    /**
     * @param Collection $committees
     * @return self
     */
    public function setCommittees(Collection $committees): self
    {
        $this->committees = $committees;
        return $this;
    }

    /**
     * @param AppCommittees $committee
     * @return self
     */
    public function addCommittee(AppCommittees $committee): self
    {
        if (!$this->committees->contains($committee)) {
            $this->committees->add($committee);
        }
        return $this;
    }

    /**
     * @param AppCommittees $committee
     * @return self
     */
    public function removeCommittee(AppCommittees $committee): self
    {
        if ($this->committees->contains($committee)) {
            $this->committees->removeElement($committee);
        }
        return $this;
    }
}
