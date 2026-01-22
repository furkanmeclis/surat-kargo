<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduBorcludan
{

    /**
     * @var string $BorcluCariKodu
     */
    protected $BorcluCariKodu = null;

    /**
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param string $BorcluCariKodu
     * @param string $WebSiparisKodu
     * @param string $Sifre
     */
    public function __construct($BorcluCariKodu, $WebSiparisKodu, $Sifre)
    {
      $this->BorcluCariKodu = $BorcluCariKodu;
      $this->WebSiparisKodu = $WebSiparisKodu;
      $this->Sifre = $Sifre;
    }

    /**
     * @return string
     */
    public function getBorcluCariKodu()
    {
      return $this->BorcluCariKodu;
    }

    /**
     * @param string $BorcluCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduBorcludan
     */
    public function setBorcluCariKodu($BorcluCariKodu)
    {
      $this->BorcluCariKodu = $BorcluCariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduBorcludan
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduBorcludan
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
