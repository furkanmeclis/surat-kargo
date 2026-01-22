<?php

namespace FurkanMeclis\SuratKargo\Data;

class EvrakBazliKargoTakipHareketDetayi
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
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @param string $CariKodu
     * @param string $Sifre
     * @param string $WebSiparisKodu
     */
    public function __construct($CariKodu, $Sifre, $WebSiparisKodu)
    {
      $this->CariKodu = $CariKodu;
      $this->Sifre = $Sifre;
      $this->WebSiparisKodu = $WebSiparisKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBazliKargoTakipHareketDetayi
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
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBazliKargoTakipHareketDetayi
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBazliKargoTakipHareketDetayi
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

}
