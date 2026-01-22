<?php

namespace FurkanMeclis\SuratKargo\Data;

class SozlesmeyeGoreKargoTakip
{

    /**
     * @var string $CariKodu
     */
    protected $CariKodu = null;

    /**
     * @var ArrayOfString $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var string $sifre
     */
    protected $sifre = null;

    /**
     * @param string $CariKodu
     * @param ArrayOfString $WebSiparisKodu
     * @param string $sifre
     */
    public function __construct($CariKodu, $WebSiparisKodu, $sifre)
    {
      $this->CariKodu = $CariKodu;
      $this->WebSiparisKodu = $WebSiparisKodu;
      $this->sifre = $sifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyeGoreKargoTakip
     */
    public function setCariKodu($CariKodu)
    {
      $this->CariKodu = $CariKodu;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getWebSiparisKodu()
    {
      return $this->WebSiparisKodu;
    }

    /**
     * @param ArrayOfString $WebSiparisKodu
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyeGoreKargoTakip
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
      return $this->sifre;
    }

    /**
     * @param string $sifre
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyeGoreKargoTakip
     */
    public function setSifre($sifre)
    {
      $this->sifre = $sifre;
      return $this;
    }

}
