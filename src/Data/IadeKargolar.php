<?php

namespace FurkanMeclis\SuratKargo\Data;

class IadeKargolar
{

    /**
     * @var string $GondericiCariKodu
     */
    protected $GondericiCariKodu = null;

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
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @param string $GondericiCariKodu
     * @param string $WebPassword
     * @param string $BasTar
     * @param string $BitTar
     * @param string $WebSiparisKodu
     */
    public function __construct($GondericiCariKodu, $WebPassword, $BasTar, $BitTar, $WebSiparisKodu)
    {
      $this->GondericiCariKodu = $GondericiCariKodu;
      $this->WebPassword = $WebPassword;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
      $this->WebSiparisKodu = $WebSiparisKodu;
    }

    /**
     * @return string
     */
    public function getGondericiCariKodu()
    {
      return $this->GondericiCariKodu;
    }

    /**
     * @param string $GondericiCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolar
     */
    public function setGondericiCariKodu($GondericiCariKodu)
    {
      $this->GondericiCariKodu = $GondericiCariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolar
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
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolar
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
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolar
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebSiparisKodu()
    {
      return $this->WebSiparisKodu;
    }

    /**
     * @param string $WebSiparisKodu
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolar
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

}
