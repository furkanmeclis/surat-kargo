<?php

namespace FurkanMeclis\SuratKargo\Data;

class KapidanTakip
{

    /**
     * @var string $GonderenCariKodu
     */
    protected $GonderenCariKodu = null;

    /**
     * @var string $SiparisKodu
     */
    protected $SiparisKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param string $GonderenCariKodu
     * @param string $SiparisKodu
     * @param string $Sifre
     */
    public function __construct($GonderenCariKodu, $SiparisKodu, $Sifre)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      $this->SiparisKodu = $SiparisKodu;
      $this->Sifre = $Sifre;
    }

    /**
     * @return string
     */
    public function getGonderenCariKodu()
    {
      return $this->GonderenCariKodu;
    }

    /**
     * @param string $GonderenCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\KapidanTakip
     */
    public function setGonderenCariKodu($GonderenCariKodu)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSiparisKodu()
    {
      return $this->SiparisKodu;
    }

    /**
     * @param string $SiparisKodu
     * @return \FurkanMeclis\SuratKargo\Data\KapidanTakip
     */
    public function setSiparisKodu($SiparisKodu)
    {
      $this->SiparisKodu = $SiparisKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KapidanTakip
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
