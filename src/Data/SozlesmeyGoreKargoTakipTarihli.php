<?php

namespace FurkanMeclis\SuratKargo\Data;

class SozlesmeyGoreKargoTakipTarihli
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
     * @var string $BasTar
     */
    protected $BasTar = null;

    /**
     * @var string $BitTar
     */
    protected $BitTar = null;

    /**
     * @var string $sifre
     */
    protected $sifre = null;

    /**
     * @param string $CariKodu
     * @param ArrayOfString $WebSiparisKodu
     * @param string $BasTar
     * @param string $BitTar
     * @param string $sifre
     */
    public function __construct($CariKodu, $WebSiparisKodu, $BasTar, $BitTar, $sifre)
    {
      $this->CariKodu = $CariKodu;
      $this->WebSiparisKodu = $WebSiparisKodu;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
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
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyGoreKargoTakipTarihli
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
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyGoreKargoTakipTarihli
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyGoreKargoTakipTarihli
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
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyGoreKargoTakipTarihli
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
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
     * @return \FurkanMeclis\SuratKargo\Data\SozlesmeyGoreKargoTakipTarihli
     */
    public function setSifre($sifre)
    {
      $this->sifre = $sifre;
      return $this;
    }

}
