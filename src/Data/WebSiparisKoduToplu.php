<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduToplu
{

    /**
     * @var ArrayOfString $GonderenCariKodlari
     */
    protected $GonderenCariKodlari = null;

    /**
     * @var ArrayOfString $WebSiparisKodlari
     */
    protected $WebSiparisKodlari = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param ArrayOfString $GonderenCariKodlari
     * @param ArrayOfString $WebSiparisKodlari
     * @param string $Sifre
     */
    public function __construct($GonderenCariKodlari, $WebSiparisKodlari, $Sifre)
    {
      $this->GonderenCariKodlari = $GonderenCariKodlari;
      $this->WebSiparisKodlari = $WebSiparisKodlari;
      $this->Sifre = $Sifre;
    }

    /**
     * @return ArrayOfString
     */
    public function getGonderenCariKodlari()
    {
      return $this->GonderenCariKodlari;
    }

    /**
     * @param ArrayOfString $GonderenCariKodlari
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduToplu
     */
    public function setGonderenCariKodlari($GonderenCariKodlari)
    {
      $this->GonderenCariKodlari = $GonderenCariKodlari;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduToplu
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduToplu
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
