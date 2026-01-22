<?php

namespace FurkanMeclis\SuratKargo\Data;

class PazaryeriGonderiHareketDetayli
{

    /**
     * @var string $CariKodu
     */
    protected $CariKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @var ArrayOfString $WebSiparisKodlari
     */
    protected $WebSiparisKodlari = null;

    /**
     * @param string $CariKodu
     * @param string $Sifre
     * @param ArrayOfString $WebSiparisKodlari
     */
    public function __construct($CariKodu, $Sifre, $WebSiparisKodlari)
    {
      $this->CariKodu = $CariKodu;
      $this->Sifre = $Sifre;
      $this->WebSiparisKodlari = $WebSiparisKodlari;
    }

    /**
     * @return string
     */
    public function getCariKodu()
    {
      return $this->CariKodu;
    }

    /**
     * @param string $CariKodu
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriGonderiHareketDetayli
     */
    public function setCariKodu($CariKodu)
    {
      $this->CariKodu = $CariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriGonderiHareketDetayli
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriGonderiHareketDetayli
     */
    public function setWebSiparisKodlari($WebSiparisKodlari)
    {
      $this->WebSiparisKodlari = $WebSiparisKodlari;
      return $this;
    }

}
