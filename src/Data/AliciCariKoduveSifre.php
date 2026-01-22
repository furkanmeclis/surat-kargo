<?php

namespace FurkanMeclis\SuratKargo\Data;

class AliciCariKoduveSifre
{

    /**
     * @var string $AliciCariKodu
     */
    protected $AliciCariKodu = null;

    /**
     * @var string $WebPassword
     */
    protected $WebPassword = null;

    /**
     * @var string $BasTar
     */
    protected $BasTar = null;

    /**
     * @var string $BitTar
     */
    protected $BitTar = null;

    /**
     * @var boolean $IsWebSiparisKoduOlsun
     */
    protected $IsWebSiparisKoduOlsun = null;

    /**
     * @param string $AliciCariKodu
     * @param string $WebPassword
     * @param string $BasTar
     * @param string $BitTar
     * @param boolean $IsWebSiparisKoduOlsun
     */
    public function __construct($AliciCariKodu, $WebPassword, $BasTar, $BitTar, $IsWebSiparisKoduOlsun)
    {
      $this->AliciCariKodu = $AliciCariKodu;
      $this->WebPassword = $WebPassword;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
      $this->IsWebSiparisKoduOlsun = $IsWebSiparisKoduOlsun;
    }

    /**
     * @return string
     */
    public function getAliciCariKodu()
    {
      return $this->AliciCariKodu;
    }

    /**
     * @param string $AliciCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\AliciCariKoduveSifre
     */
    public function setAliciCariKodu($AliciCariKodu)
    {
      $this->AliciCariKodu = $AliciCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebPassword()
    {
      return $this->WebPassword;
    }

    /**
     * @param string $WebPassword
     * @return \FurkanMeclis\SuratKargo\Data\AliciCariKoduveSifre
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return string
     */
    public function getBasTar()
    {
      return $this->BasTar;
    }

    /**
     * @param string $BasTar
     * @return \FurkanMeclis\SuratKargo\Data\AliciCariKoduveSifre
     */
    public function setBasTar($BasTar)
    {
      $this->BasTar = $BasTar;
      return $this;
    }

    /**
     * @return string
     */
    public function getBitTar()
    {
      return $this->BitTar;
    }

    /**
     * @param string $BitTar
     * @return \FurkanMeclis\SuratKargo\Data\AliciCariKoduveSifre
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsWebSiparisKoduOlsun()
    {
      return $this->IsWebSiparisKoduOlsun;
    }

    /**
     * @param boolean $IsWebSiparisKoduOlsun
     * @return \FurkanMeclis\SuratKargo\Data\AliciCariKoduveSifre
     */
    public function setIsWebSiparisKoduOlsun($IsWebSiparisKoduOlsun)
    {
      $this->IsWebSiparisKoduOlsun = $IsWebSiparisKoduOlsun;
      return $this;
    }

}
