<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * Class AppCustomers
 * @ORM\Table(name="app_customers", options={"comment":"Bang luu thong tin khach hang"})
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_customers")
 */
class AppCustomers extends AbstractEntityModel{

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
     * @ORM\Column(name="name", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $name;

    /**
     * @var string
     * Ma KH
     * @ORM\Column(name="code", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $code;
    /**
     * @var string
     *
     * Ma gui ve khi quen mat khau
     * @ORM\Column(name="recover_code", type="string", length=255,  nullable=true, unique=false)
     */
    protected $recoverCode;

    /**
     * @var string
     *
     * @ORM\Column(name="username", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $username;
    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $email;

    /**
     * @var string
     *
     * @ORM\Column(name="password", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $password;

    /**
     *
     * @ORM\Column(name="avatar", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $avatar;
    /**
     * @ORM\Column(name="cover", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $cover;
     /**
     *
     * @ORM\Column(name="id_card_front", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $idCardFront;
     /**
     *
     * @ORM\Column(name="id_card_back", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $idCardBack;
     /**
     * @var string
     *
     * @ORM\Column(name="nationality", type="string", length=255, nullable=true, unique=false)
     */
    protected $nationality;
     /**
     * @var string
     *
     * @ORM\Column(name="id_card_number", type="string", length=255, nullable=true, unique=false)
     */
    protected $idCardNumber;
    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=255, nullable=true, unique=false)
     */
    protected $phone;
    /**
     * @var \AppEntity\AppLocationCity
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppLocationCity")
     * @ORM\Cache(usage="READ_WRITE", region="app_location_city")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="city", referencedColumnName="id",nullable=true,onDelete="Cascade")
     * })
     */
    protected $city;
    /**
     * @var string
     *
     * @ORM\Column(name="address", type="string", length=2048, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $address;

    /**
     * @var string
     *
     * @ORM\Column(name="about", type="text", nullable=true, unique=false)
     */
    protected $about;

    /**
     * @var smallint
     *
     * @ORM\Column(name="state", type="smallint", nullable=true, unique=false, options={"default":"1"})
     */
    protected $state = 1;
    /**
     * @var smallint
     * Tình trạng người bán
     * -1: Bị từ chối (đã đăng ký trở thành người bán nhưng bị từ chối do không dủ điều kiện)
     * -2: Bị khoá tài khoản người bán do vi phạm chính sách hoặc vấn đề gì đó
     * 0: Chưa đăng ký
     * 1: Đã đăng ký nhưng đợi duyệt
     * 2: Đã duyệt
     * @ORM\Column(name="seller_status", type="integer", nullable=true, unique=false, options={"default":"0"})
     */
    protected $sellerStatus = 0;
    /**
     * @var smallint
     * 0 : Cá nhân
     * 1 : Hộ kinh doanh
     * 2 : Công ty
     * Này có thể switch để chuyển đổi giao diện
     * @ORM\Column(name="business_type", type="smallint", nullable=true, unique=false, options={"default":"0","comment":"Mặc định là cá nhân"})
     */
    protected $businessType = 0;
    /**
     * @var string
     * Mã số thuế
     * 
     * @ORM\Column(name="business_name", type="string", length=1024, nullable=true, unique=false, options={"default":""})
     */
    protected $businessName = '';
    /**
     * @var string
     * Mã số thuế
     * 
     * @ORM\Column(name="tax_id", type="string", length=50, nullable=true, unique=false, options={"default":""})
     */
    protected $taxId = '';
    /**
     * @var string
     * Mã số thuế
     * 
     * @ORM\Column(name="cccd", type="string", nullable=true, length=50, unique=false, options={"default":""})
     */
    protected $cccd = '';

    /**
     * @var integer
     * 0 : người mua
     * 1 : người bán
     * Này có thể switch để chuyểnđổi giao diện
     * @ORM\Column(name="account_type", type="integer", nullable=true, unique=false, options={"default":"0","comment":"Mặc định là người mua hàng"})
     */
    protected $accountType = 0;
    
    
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true, unique=false, options={"comment":"ngay dang ky"})
     */
    protected $created;

    /**
     * @var string
     *
     * @ORM\Column(name="accessToken", type="text", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $accessToken;
    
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
     * @var \AppEntity\AppCustomers
     * người giới thiệu
     * 
     * @ORM\ManyToOne(targetEntity="AppEntity\AppCustomers")
     * @ORM\Cache(usage="READ_WRITE", region="app_customers")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="referral_by", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $referralBy;
    /**
     * @var string
     * Cây 3 cấp
     * Lưu dạng string như sau: _1_2_3_: '_'.implode('_',$ids).'_'
     *
     * @ORM\Column(name="nearest_referral_tree", type="text", nullable=true, options={"default":""})
     */
    protected $nearestReferralTree = '';
    /**
     * @var string
     * Cây all cấp
     * Lưu dạng string như sau: _1_2_3_: '_'.implode('_',$ids).'_'
     *
     * @ORM\Column(name="referral_tree", type="text", nullable=true, options={"default":""})
     */
    protected $referralTree = '';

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
     * @return AppCustomers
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
     * Set code.
     *
     * @param string|null $code
     *
     * @return AppCustomers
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
     * Set recoverCode.
     *
     * @param string|null $recoverCode
     *
     * @return AppCustomers
     */
    public function setRecoverCode($recoverCode = null)
    {
        $this->recoverCode = $recoverCode;

        return $this;
    }

    /**
     * Get recoverCode.
     *
     * @return string|null
     */
    public function getRecoverCode()
    {
        return $this->recoverCode;
    }

    /**
     * Set username.
     *
     * @param string|null $username
     *
     * @return AppCustomers
     */
    public function setUsername($username = null)
    {
        $this->username = $username;

        return $this;
    }

    /**
     * Get username.
     *
     * @return string|null
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * Set email.
     *
     * @param string|null $email
     *
     * @return AppCustomers
     */
    public function setEmail($email = null)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get email.
     *
     * @return string|null
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set password.
     *
     * @param string|null $password
     *
     * @return AppCustomers
     */
    public function setPassword($password = null)
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get password.
     *
     * @return string|null
     */
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Set avatar.
     *
     * @param string|null $avatar
     *
     * @return AppCustomers
     */
    public function setAvatar($avatar = null)
    {
        $this->avatar = $avatar;

        return $this;
    }

    /**
     * Get avatar.
     *
     * @return string|null
     */
    public function getAvatar()
    {
        return $this->avatar;
    }

    /**
     * Set cover.
     *
     * @param string|null $cover
     *
     * @return AppCustomers
     */
    public function setCover($cover = null)
    {
        $this->cover = $cover;

        return $this;
    }

    /**
     * Get cover.
     *
     * @return string|null
     */
    public function getCover()
    {
        return $this->cover;
    }

    /**
     * Set idCardNumber.
     *
     * @param string|null $idCardNumber
     *
     * @return AppCustomers
     */
    public function setIdCardNumber($idCardNumber = null)
    {
        $this->idCardNumber = $idCardNumber;

        return $this;
    }

    /**
     * Get idCardNumber.
     *
     * @return string|null
     */
    public function getIdCardNumber()
    {
        return $this->idCardNumber;
    }

    /**
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppCustomers
     */
    public function setPhone($phone = null)
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * Get phone.
     *
     * @return string|null
     */
    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * Set address.
     *
     * @param string|null $address
     *
     * @return AppCustomers
     */
    public function setAddress($address = null)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * Get address.
     *
     * @return string|null
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Set about.
     *
     * @param string|null $about
     *
     * @return AppCustomers
     */
    public function setAbout($about = null)
    {
        $this->about = $about;

        return $this;
    }

    /**
     * Get about.
     *
     * @return string|null
     */
    public function getAbout()
    {
        return $this->about;
    }

    /**
     * Set state.
     *
     * @param int|null $state
     *
     * @return AppCustomers
     */
    public function setState($state = null)
    {
        $this->state = $state;

        return $this;
    }

    /**
     * Get state.
     *
     * @return int|null
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * Set sellerStatus.
     *
     * @param int|null $sellerStatus
     *
     * @return AppCustomers
     */
    public function setSellerStatus($sellerStatus = null)
    {
        $this->sellerStatus = $sellerStatus;

        return $this;
    }

    /**
     * Get sellerStatus.
     *
     * @return int|null
     */
    public function getSellerStatus()
    {
        return $this->sellerStatus;
    }

    /**
     * Set taxId.
     *
     * @param string|null $taxId
     *
     * @return AppCustomers
     */
    public function setTaxId($taxId = null)
    {
        $this->taxId = $taxId;

        return $this;
    }

    /**
     * Get taxId.
     *
     * @return string|null
     */
    public function getTaxId()
    {
        return $this->taxId;
    }

    /**
     * Set cccd.
     *
     * @param string|null $cccd
     *
     * @return AppCustomers
     */
    public function setCccd($cccd = null)
    {
        $this->cccd = $cccd;

        return $this;
    }

    /**
     * Get cccd.
     *
     * @return string|null
     */
    public function getCccd()
    {
        return $this->cccd;
    }

    /**
     * Set accountType.
     *
     * @param int|null $accountType
     *
     * @return AppCustomers
     */
    public function setAccountType($accountType = null)
    {
        $this->accountType = $accountType;

        return $this;
    }

    /**
     * Get accountType.
     *
     * @return int|null
     */
    public function getAccountType()
    {
        return $this->accountType;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppCustomers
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
     * Set accessToken.
     *
     * @param string|null $accessToken
     *
     * @return AppCustomers
     */
    public function setAccessToken($accessToken = null)
    {
        $this->accessToken = $accessToken;

        return $this;
    }

    /**
     * Get accessToken.
     *
     * @return string|null
     */
    public function getAccessToken()
    {
        return $this->accessToken;
    }

    /**
     * Set city.
     *
     * @param \AppEntity\AppLocationCity|null $city
     *
     * @return AppCustomers
     */
    public function setCity(?\AppEntity\AppLocationCity $city = null)
    {
        $this->city = $city;

        return $this;
    }

    /**
     * Get city.
     *
     * @return \AppEntity\AppLocationCity|null
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * Set businessType.
     *
     * @param int|null $businessType
     *
     * @return AppCustomers
     */
    public function setBusinessType($businessType = null)
    {
        $this->businessType = $businessType;

        return $this;
    }

    /**
     * Get businessType.
     *
     * @return int|null
     */
    public function getBusinessType()
    {
        return $this->businessType;
    }

    /**
     * Set businessName.
     *
     * @param string|null $businessName
     *
     * @return AppCustomers
     */
    public function setBusinessName($businessName = null)
    {
        $this->businessName = $businessName;

        return $this;
    }

    /**
     * Get businessName.
     *
     * @return string|null
     */
    public function getBusinessName()
    {
        return $this->businessName;
    }

    /**
     * Set idCardFront.
     *
     * @param string|null $idCardFront
     *
     * @return AppCustomers
     */
    public function setIdCardFront($idCardFront = null)
    {
        $this->idCardFront = $idCardFront;

        return $this;
    }

    /**
     * Get idCardFront.
     *
     * @return string|null
     */
    public function getIdCardFront()
    {
        return $this->idCardFront;
    }

    /**
     * Set idCardBack.
     *
     * @param string|null $idCardBack
     *
     * @return AppCustomers
     */
    public function setIdCardBack($idCardBack = null)
    {
        $this->idCardBack = $idCardBack;

        return $this;
    }

    /**
     * Get idCardBack.
     *
     * @return string|null
     */
    public function getIdCardBack()
    {
        return $this->idCardBack;
    }

    /**
     * Set nationality.
     *
     * @param string|null $nationality
     *
     * @return AppCustomers
     */
    public function setNationality($nationality = null)
    {
        $this->nationality = $nationality;

        return $this;
    }

    /**
     * Get nationality.
     *
     * @return string|null
     */
    public function getNationality()
    {
        return $this->nationality;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppCustomers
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
     * @return AppCustomers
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

    /**
     * Set referralTree.
     *
     * @param string|null $referralTree
     *
     * @return AppCustomers
     */
    public function setReferralTree($referralTree = null)
    {
        $this->referralTree = $referralTree;

        return $this;
    }

    /**
     * Get referralTree.
     *
     * @return string|null
     */
    public function getReferralTree()
    {
        return $this->referralTree;
    }

    /**
     * Set referralBy.
     *
     * @param \AppEntity\AppCustomers|null $referralBy
     *
     * @return AppCustomers
     */
    public function setReferralBy(?\AppEntity\AppCustomers $referralBy = null)
    {
        $this->referralBy = $referralBy;

        return $this;
    }

    /**
     * Get referralBy.
     *
     * @return \AppEntity\AppCustomers|null
     */
    public function getReferralBy()
    {
        return $this->referralBy;
    }

    /**
     * Set nearestReferralTree.
     *
     * @param string|null $nearestReferralTree
     *
     * @return AppCustomers
     */
    public function setNearestReferralTree($nearestReferralTree = null)
    {
        $this->nearestReferralTree = $nearestReferralTree;

        return $this;
    }

    /**
     * Get nearestReferralTree.
     *
     * @return string|null
     */
    public function getNearestReferralTree()
    {
        return $this->nearestReferralTree;
    }
}
