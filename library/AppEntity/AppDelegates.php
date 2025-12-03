<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;

/**
 * AppDelegates
 *
 * @ORM\Table(name="app_delegates")
 * @ORM\Entity
 */
class AppDelegates extends AbstractEntityModel
{
    // ... Các trường cơ bản của Đại biểu (id, name, position, etc.) ...
    
    /**
     * @var \AppEntity\AppTerms
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppTerms")
     * @ORM\Cache(usage="READ_WRITE", region="app_terms")
     * @ORM\JoinColumns({
     * @ORM\JoinColumn(name="term_id", referencedColumnName="id", nullable=true, onDelete="SET NULL")
     * })
     */
    protected $term; // <-- Đây là trường quan trọng

    // ... Các thuộc tính khác (name, position, image, ...) ...

    // Ví dụ Getter/Setter cho term
    public function setTerm(\AppEntity\AppTerms $term = null)
    {
        $this->term = $term;
        return $this;
    }

    public function getTerm()
    {
        return $this->term;
    }
}