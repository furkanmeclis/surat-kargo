<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderilenKargoDetayi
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
     * @var string $BasTar
     */
    protected $BasTar = null;

    /**
     * @var string $BitTar
     */
    protected $BitTar = null;

    /**
     * @param string $CariKodu
     * @param string $Sifre
     * @param string $BasTar
     * @param string $BitTar
     */
    public function __construct($CariKodu, $Sifre, $BasTar, $BitTar)
    {
      $this->CariKodu = $CariKodu;
      $this->Sifre = $Sifre;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderilenKargoDetayi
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderilenKargoDetayi
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderilenKargoDetayi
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderilenKargoDetayi
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

}
