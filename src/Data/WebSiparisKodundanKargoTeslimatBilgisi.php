<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKodundanKargoTeslimatBilgisi
{

    /**
     * @var string $gonderenCariKodu
     */
    protected $gonderenCariKodu = null;

    /**
     * @var string $satisKodu
     */
    protected $satisKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param string $gonderenCariKodu
     * @param string $satisKodu
     * @param string $Sifre
     */
    public function __construct($gonderenCariKodu, $satisKodu, $Sifre)
    {
      $this->gonderenCariKodu = $gonderenCariKodu;
      $this->satisKodu = $satisKodu;
      $this->Sifre = $Sifre;
    }

    /**
     * @return string
     */
    public function getGonderenCariKodu()
    {
      return $this->gonderenCariKodu;
    }

    /**
     * @param string $gonderenCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKodundanKargoTeslimatBilgisi
     */
    public function setGonderenCariKodu($gonderenCariKodu)
    {
      $this->gonderenCariKodu = $gonderenCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSatisKodu()
    {
      return $this->satisKodu;
    }

    /**
     * @param string $satisKodu
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKodundanKargoTeslimatBilgisi
     */
    public function setSatisKodu($satisKodu)
    {
      $this->satisKodu = $satisKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKodundanKargoTeslimatBilgisi
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
