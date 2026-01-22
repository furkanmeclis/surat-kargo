<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduAlicidan
{

    /**
     * @var string $AliciCariKodu
     */
    protected $AliciCariKodu = null;

    /**
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param string $AliciCariKodu
     * @param string $WebSiparisKodu
     * @param string $Sifre
     */
    public function __construct($AliciCariKodu, $WebSiparisKodu, $Sifre)
    {
      $this->AliciCariKodu = $AliciCariKodu;
      $this->WebSiparisKodu = $WebSiparisKodu;
      $this->Sifre = $Sifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduAlicidan
     */
    public function setAliciCariKodu($AliciCariKodu)
    {
      $this->AliciCariKodu = $AliciCariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduAlicidan
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSifre()
    {
      return $this->Sifre;
    }

    /**
     * @param string $Sifre
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduAlicidan
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
