<?php

namespace AppEntity;

use Doctrine\ORM\Mapping as ORM;
use AppKernel\Models\AbstractEntityModel;
/**
 * Class AppVisitorStatistic
 * @ORM\Table(name="app_visitor_statistic", options={"comment":"Bảng thống kê truy cập"})
 * @ORM\Entity
 * @ORM\Cache(usage="READ_WRITE", region="app_visitor_statistic")
 */
class AppVisitorStatistic extends AbstractEntityModel{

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
     * @ORM\Column(name="session_id", type="string", length=100, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $sessionId;
    /**
     * @var string
     *
     * @ORM\Column(name="utm_source", type="string", length=255, precision=0, scale=0, nullable=true, unique=false)
     */
    protected $utmSource;

    /**
     * @var string
     *
     * @ORM\Column(name="utm_campaign",  type="string", length=255, nullable=true)
     */
    protected $utmCampaign;
    /**
     * @var smallint
     *
     * @ORM\Column(name="utm_medium", type="string", length=255,  nullable=true)
     */
    protected $utmMedium;
    /**
     * @var string
     *
     * @ORM\Column(name="utm_content",  type="string", length=255, nullable=true)
     */
    protected $utmContent;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="view_date", type="datetime", nullable=true, unique=false)
     */
    protected $viewDate;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="user_agent", type="string",length=1024, nullable=true, unique=false)
     */
    protected $userAgent;
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="browser", type="string",length=1024, nullable=true, unique=false)
     */
    protected $browser;
    /**
     * @var string
     *
     * @ORM\Column(name="ip",  type="string", length=40, nullable=true)
     */
    protected $ip;
    /**
     * @var string
     *
     * @ORM\Column(name="country",  type="string", length=40, nullable=true)
     */
    protected $country;
    /**
     * @var string
     *
     * @ORM\Column(name="city",  type="string", length=255, nullable=true)
     */
    protected $city;
    /**
     * @var string
     *
     * @ORM\Column(name="referred",  type="string", length=1024, nullable=true)
     */
    protected $referred;
    /**
     * @var string
     *
     * @ORM\Column(name="uri_title",  type="string", length=1024, nullable=true)
     */
    protected $uriTitle;
    /**
     * @var string
     *
     * @ORM\Column(name="uri",  type="string", length=1024, nullable=true)
     */
    protected $uri;
    
    /**
     * @var string
     *
     * @ORM\Column(name="pathname",  type="string", length=1024, nullable=true)
     */
    protected $pathname;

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
     * Set sessionId.
     *
     * @param string|null $sessionId
     *
     * @return AppVisitorStatistic
     */
    public function setSessionId($sessionId = null)
    {
        $this->sessionId = $sessionId;

        return $this;
    }

    /**
     * Get sessionId.
     *
     * @return string|null
     */
    public function getSessionId()
    {
        return $this->sessionId;
    }

    /**
     * Set utmSource.
     *
     * @param string|null $utmSource
     *
     * @return AppVisitorStatistic
     */
    public function setUtmSource($utmSource = null)
    {
        $this->utmSource = $utmSource;

        return $this;
    }

    /**
     * Get utmSource.
     *
     * @return string|null
     */
    public function getUtmSource()
    {
        return $this->utmSource;
    }

    /**
     * Set utmCampaign.
     *
     * @param string|null $utmCampaign
     *
     * @return AppVisitorStatistic
     */
    public function setUtmCampaign($utmCampaign = null)
    {
        $this->utmCampaign = $utmCampaign;

        return $this;
    }

    /**
     * Get utmCampaign.
     *
     * @return string|null
     */
    public function getUtmCampaign()
    {
        return $this->utmCampaign;
    }

    /**
     * Set utmMedium.
     *
     * @param string|null $utmMedium
     *
     * @return AppVisitorStatistic
     */
    public function setUtmMedium($utmMedium = null)
    {
        $this->utmMedium = $utmMedium;

        return $this;
    }

    /**
     * Get utmMedium.
     *
     * @return string|null
     */
    public function getUtmMedium()
    {
        return $this->utmMedium;
    }

    /**
     * Set utmContent.
     *
     * @param string|null $utmContent
     *
     * @return AppVisitorStatistic
     */
    public function setUtmContent($utmContent = null)
    {
        $this->utmContent = $utmContent;

        return $this;
    }

    /**
     * Get utmContent.
     *
     * @return string|null
     */
    public function getUtmContent()
    {
        return $this->utmContent;
    }

    /**
     * Set viewDate.
     *
     * @param \DateTime|null $viewDate
     *
     * @return AppVisitorStatistic
     */
    public function setViewDate($viewDate = null)
    {
        $this->viewDate = $viewDate;

        return $this;
    }

    /**
     * Get viewDate.
     *
     * @return \DateTime|null
     */
    public function getViewDate()
    {
        return $this->viewDate;
    }

    /**
     * Set userAgent.
     *
     * @param string|null $userAgent
     *
     * @return AppVisitorStatistic
     */
    public function setUserAgent($userAgent = null)
    {
        $this->userAgent = $userAgent;

        return $this;
    }

    /**
     * Get userAgent.
     *
     * @return string|null
     */
    public function getUserAgent()
    {
        return $this->userAgent;
    }

    /**
     * Set browser.
     *
     * @param string|null $browser
     *
     * @return AppVisitorStatistic
     */
    public function setBrowser($browser = null)
    {
        $this->browser = $browser;

        return $this;
    }

    /**
     * Get browser.
     *
     * @return string|null
     */
    public function getBrowser()
    {
        return $this->browser;
    }

    /**
     * Set ip.
     *
     * @param string|null $ip
     *
     * @return AppVisitorStatistic
     */
    public function setIp($ip = null)
    {
        $this->ip = $ip;

        return $this;
    }

    /**
     * Get ip.
     *
     * @return string|null
     */
    public function getIp()
    {
        return $this->ip;
    }

    /**
     * Set country.
     *
     * @param string|null $country
     *
     * @return AppVisitorStatistic
     */
    public function setCountry($country = null)
    {
        $this->country = $country;

        return $this;
    }

    /**
     * Get country.
     *
     * @return string|null
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * Set city.
     *
     * @param string|null $city
     *
     * @return AppVisitorStatistic
     */
    public function setCity($city = null)
    {
        $this->city = $city;

        return $this;
    }

    /**
     * Get city.
     *
     * @return string|null
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * Set referred.
     *
     * @param string|null $referred
     *
     * @return AppVisitorStatistic
     */
    public function setReferred($referred = null)
    {
        $this->referred = $referred;

        return $this;
    }

    /**
     * Get referred.
     *
     * @return string|null
     */
    public function getReferred()
    {
        return $this->referred;
    }

    /**
     * Set uriTitle.
     *
     * @param string|null $uriTitle
     *
     * @return AppVisitorStatistic
     */
    public function setUriTitle($uriTitle = null)
    {
        $this->uriTitle = $uriTitle;

        return $this;
    }

    /**
     * Get uriTitle.
     *
     * @return string|null
     */
    public function getUriTitle()
    {
        return $this->uriTitle;
    }

    /**
     * Set uri.
     *
     * @param string|null $uri
     *
     * @return AppVisitorStatistic
     */
    public function setUri($uri = null)
    {
        $this->uri = $uri;

        return $this;
    }

    /**
     * Get uri.
     *
     * @return string|null
     */
    public function getUri()
    {
        return $this->uri;
    }

    /**
     * Set pathname.
     *
     * @param string|null $pathname
     *
     * @return AppVisitorStatistic
     */
    public function setPathname($pathname = null)
    {
        $this->pathname = $pathname;

        return $this;
    }

    /**
     * Get pathname.
     *
     * @return string|null
     */
    public function getPathname()
    {
        return $this->pathname;
    }
}
