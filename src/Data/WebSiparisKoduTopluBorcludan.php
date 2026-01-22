<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduTopluBorcludan
{

    /**
     * @var ArrayOfString $BorcluCariKodlari
     */
    protected $BorcluCariKodlari = null;

    /**
     * @var ArrayOfString $WebSiparisKodlari
     */
    protected $WebSiparisKodlari = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param ArrayOfString $BorcluCariKodlari
     * @param ArrayOfString $WebSiparisKodlari
     * @param string $Sifre
     */
    public function __construct($BorcluCariKodlari, $WebSiparisKodlari, $Sifre)
    {
      $this->BorcluCariKodlari = $BorcluCariKodlari;
      $this->WebSiparisKodlari = $WebSiparisKodlari;
      $this->Sifre = $Sifre;
    }

    /**
     * @return ArrayOfString
     */
    public function getBorcluCariKodlari()
    {
      return $this->BorcluCariKodlari;
    }

    /**
     * @param ArrayOfString $BorcluCariKodlari
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluBorcludan
     */
    public function setBorcluCariKodlari($BorcluCariKodlari)
    {
      $this->BorcluCariKodlari = $BorcluCariKodlari;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluBorcludan
     */
    public function setWebSiparisKodlari($WebSiparisKodlari)
    {
      $this->WebSiparisKodlari = $WebSiparisKodlari;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluBorcludan
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
