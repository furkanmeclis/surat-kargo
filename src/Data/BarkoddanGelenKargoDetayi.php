<?php

namespace FurkanMeclis\SuratKargo\Data;

class BarkoddanGelenKargoDetayi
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
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @param string $CariKodu
     * @param string $Sifre
     * @param string $Barkod
     */
    public function __construct($CariKodu, $Sifre, $Barkod)
    {
      $this->CariKodu = $CariKodu;
      $this->Sifre = $Sifre;
      $this->Barkod = $Barkod;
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
     * @return \FurkanMeclis\SuratKargo\Data\BarkoddanGelenKargoDetayi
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
     * @return \FurkanMeclis\SuratKargo\Data\BarkoddanGelenKargoDetayi
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

    /**
     * @return string
     */
    public function getBarkod()
    {
      return $this->Barkod;
    }

    /**
     * @param string $Barkod
     * @return \FurkanMeclis\SuratKargo\Data\BarkoddanGelenKargoDetayi
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

}
