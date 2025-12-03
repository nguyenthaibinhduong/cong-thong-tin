<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * Class AppAdminUsers
 * @ORM\Table(name="app_admin_users", options={"comment":"Bang tam luu thong tin user"})
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_admin_users")
 */
class AppAdminUsers extends AbstractEntityModel{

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
     * Mã bảo mật 2 lớp
     * @ORM\Column(name="code", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $code;
    /**
     * @var string
     *
     * Mã gửi về khi quên mật khẩu
     * @ORM\Column(name="recover_code", type="string", length=255,  nullable=true, unique=false)
     */
    protected $recoverCode;

    /**
     * @var string
     *
     * @ORM\Column(name="username", type="string", length=100, precision=0, scale=0, nullable=false, unique=true)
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
     * @ORM\Column(name="password", type="string", length=255, precision=0, scale=0, nullable=false, unique=false)
     */
    protected $password;

    /**
     * @var string
     *
     * @ORM\Column(name="avatar", type="string", length=1024, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $avatar;
    

    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=255, nullable=true, unique=false)
     */
    protected $phone;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="birthday", type="datetime", nullable=true, unique=false)
     */
    protected $birthday;

    /**
     * @var integer
     *
     * @ORM\Column(name="gender", type="integer", nullable=true, unique=false)
     */
    protected $gender;
    

    /**
     * @var string
     *
     * @ORM\Column(name="address", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $address;

    /**
     * @var string
     *
     * @ORM\Column(name="about", type="text", nullable=true, unique=false)
     */
    protected $about;

    /**
     * @var integer
     *
     * @ORM\Column(name="state", type="integer", nullable=true, unique=false, options={"default":"1"})
     */
    protected $state = 1;
    /**
     * @var string
     *
     * @ORM\Column(name="source", type="string",length=255, nullable=true, options={"default":""})
     */
    protected $source = '';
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
     * @var boolean
     *
     * @ORM\Column(name="updatePassword", type="boolean", nullable=true, unique=false, options={"comment":"User da doi mat khau"})
     */
    protected $updatePassword = false;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created", type="datetime", nullable=true, unique=false, options={"comment":"ngay dang ky"})
     */
    protected $created;

    /**
     * @var \AppEntity\AppRoles
     *
     * @ORM\ManyToOne(targetEntity="AppEntity\AppRoles")
     * @ORM\Cache(usage="READ_WRITE", region="app_roles")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="role_id", referencedColumnName="id",nullable=true,onDelete="SET NULL")
     * })
     */
    protected $roles;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isAdmin", type="boolean", precision=0, scale=0, nullable=true, unique=false)
     */
    protected $isAdmin;
    /**
     * @var boolean
     * Bật bảo mật 2 lớp
     * @ORM\Column(name="enable2FA", type="boolean", precision=0, scale=0, nullable=true, unique=false)
     */
    protected $enable2FA;

    
    /**
     * @var string
     *
     * @ORM\Column(name="accessToken", type="text", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $accessToken;
    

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
     * @return AppAdminUsers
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
     * @return AppAdminUsers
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
     * @return AppAdminUsers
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
     * @param string $username
     *
     * @return AppAdminUsers
     */
    public function setUsername($username)
    {
        $this->username = $username;

        return $this;
    }

    /**
     * Get username.
     *
     * @return string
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
     * @return AppAdminUsers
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
     * @param string $password
     *
     * @return AppAdminUsers
     */
    public function setPassword($password)
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get password.
     *
     * @return string
     */
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Set avatar.
     *
     * @param string $avatar
     *
     * @return AppAdminUsers
     */
    public function setAvatar($avatar)
    {
        $this->avatar = $avatar;

        return $this;
    }

    /**
     * Get avatar.
     *
     * @return string
     */
    public function getAvatar()
    {
        return $this->avatar;
    }

    /**
     * Set phone.
     *
     * @param string|null $phone
     *
     * @return AppAdminUsers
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
     * Set birthday.
     *
     * @param \DateTime|null $birthday
     *
     * @return AppAdminUsers
     */
    public function setBirthday($birthday = null)
    {
        $this->birthday = $birthday;

        return $this;
    }

    /**
     * Get birthday.
     *
     * @return \DateTime|null
     */
    public function getBirthday()
    {
        return $this->birthday;
    }

    /**
     * Set gender.
     *
     * @param int|null $gender
     *
     * @return AppAdminUsers
     */
    public function setGender($gender = null)
    {
        $this->gender = $gender;

        return $this;
    }

    /**
     * Get gender.
     *
     * @return int|null
     */
    public function getGender()
    {
        return $this->gender;
    }

    /**
     * Set address.
     *
     * @param string|null $address
     *
     * @return AppAdminUsers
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
     * @return AppAdminUsers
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
     * @param int $state
     *
     * @return AppAdminUsers
     */
    public function setState($state)
    {
        $this->state = $state;

        return $this;
    }

    /**
     * Get state.
     *
     * @return int
     */
    public function getState()
    {
        return $this->state;
    }

    /**
     * Set source.
     *
     * @param string|null $source
     *
     * @return AppAdminUsers
     */
    public function setSource($source = null)
    {
        $this->source = $source;

        return $this;
    }

    /**
     * Get source.
     *
     * @return string|null
     */
    public function getSource()
    {
        return $this->source;
    }

    /**
     * Set updatePassword.
     *
     * @param bool|null $updatePassword
     *
     * @return AppAdminUsers
     */
    public function setUpdatePassword($updatePassword = null)
    {
        $this->updatePassword = $updatePassword;

        return $this;
    }

    /**
     * Get updatePassword.
     *
     * @return bool|null
     */
    public function getUpdatePassword()
    {
        return $this->updatePassword;
    }

    /**
     * Set created.
     *
     * @param \DateTime|null $created
     *
     * @return AppAdminUsers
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
     * Set isAdmin.
     *
     * @param bool|null $isAdmin
     *
     * @return AppAdminUsers
     */
    public function setIsAdmin($isAdmin = null)
    {
        $this->isAdmin = $isAdmin;

        return $this;
    }

    /**
     * Get isAdmin.
     *
     * @return bool|null
     */
    public function getIsAdmin()
    {
        return $this->isAdmin;
    }

    /**
     * Set enable2FA.
     *
     * @param bool|null $enable2FA
     *
     * @return AppAdminUsers
     */
    public function setEnable2FA($enable2FA = null)
    {
        $this->enable2FA = $enable2FA;

        return $this;
    }

    /**
     * Get enable2FA.
     *
     * @return bool|null
     */
    public function getEnable2FA()
    {
        return $this->enable2FA;
    }

    /**
     * Set accessToken.
     *
     * @param string|null $accessToken
     *
     * @return AppAdminUsers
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
     * Set roles.
     *
     * @param \AppEntity\AppRoles|null $roles
     *
     * @return AppAdminUsers
     */
    public function setRoles(?\AppEntity\AppRoles $roles = null)
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * Get roles.
     *
     * @return \AppEntity\AppRoles|null
     */
    public function getRoles()
    {
        return $this->roles;
    }

    /**
     * Set mainSystem.
     *
     * @param string|null $mainSystem
     *
     * @return AppAdminUsers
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
     * @return AppAdminUsers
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
