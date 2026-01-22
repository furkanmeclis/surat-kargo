<?php

namespace FurkanMeclis\SuratKargo\Data;

class WebSiparisKoduTopluAlicidan
{

    /**
     * @var ArrayOfString $AliciCariKodlari
     */
    protected $AliciCariKodlari = null;

    /**
     * @var ArrayOfString $WebSiparisKodlari
     */
    protected $WebSiparisKodlari = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param ArrayOfString $AliciCariKodlari
     * @param ArrayOfString $WebSiparisKodlari
     * @param string $Sifre
     */
    public function __construct($AliciCariKodlari, $WebSiparisKodlari, $Sifre)
    {
      $this->AliciCariKodlari = $AliciCariKodlari;
      $this->WebSiparisKodlari = $WebSiparisKodlari;
      $this->Sifre = $Sifre;
    }

    /**
     * @return ArrayOfString
     */
    public function getAliciCariKodlari()
    {
      return $this->AliciCariKodlari;
    }

    /**
     * @param ArrayOfString $AliciCariKodlari
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluAlicidan
     */
    public function setAliciCariKodlari($AliciCariKodlari)
    {
      $this->AliciCariKodlari = $AliciCariKodlari;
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluAlicidan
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
     * @return \FurkanMeclis\SuratKargo\Data\WebSiparisKoduTopluAlicidan
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
