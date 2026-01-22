<?php

namespace FurkanMeclis\SuratKargo\Data;

class IadeKargolarToplu
{

    /**
     * @var ArrayOfString $GondericiCariKodlari
     */
    protected $GondericiCariKodlari = null;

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
     * @var ArrayOfString $WebSiparisKodlari
     */
    protected $WebSiparisKodlari = null;

    /**
     * @param ArrayOfString $GondericiCariKodlari
     * @param string $WebPassword
     * @param string $BasTar
     * @param string $BitTar
     * @param ArrayOfString $WebSiparisKodlari
     */
    public function __construct($GondericiCariKodlari, $WebPassword, $BasTar, $BitTar, $WebSiparisKodlari)
    {
      $this->GondericiCariKodlari = $GondericiCariKodlari;
      $this->WebPassword = $WebPassword;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
      $this->WebSiparisKodlari = $WebSiparisKodlari;
    }

    /**
     * @return ArrayOfString
     */
    public function getGondericiCariKodlari()
    {
      return $this->GondericiCariKodlari;
    }

    /**
     * @param ArrayOfString $GondericiCariKodlari
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarToplu
     */
    public function setGondericiCariKodlari($GondericiCariKodlari)
    {
      $this->GondericiCariKodlari = $GondericiCariKodlari;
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
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarToplu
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
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarToplu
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
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarToplu
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getWebSiparisKodlari()
    {
      return $this->WebSiparisKodlari;
    }

    /**
     * @param ArrayOfString $WebSiparisKodlari
     * @return \FurkanMeclis\SuratKargo\Data\IadeKargolarToplu
     */
    public function setWebSiparisKodlari($WebSiparisKodlari)
    {
      $this->WebSiparisKodlari = $WebSiparisKodlari;
      return $this;
    }

}
