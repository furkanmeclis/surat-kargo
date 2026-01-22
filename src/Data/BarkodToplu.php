<?php

namespace FurkanMeclis\SuratKargo\Data;

class BarkodToplu
{

    /**
     * @var ArrayOfString $GonderenCariKodlari
     */
    protected $GonderenCariKodlari = null;

    /**
     * @var ArrayOfString $Barkodlar
     */
    protected $Barkodlar = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param ArrayOfString $GonderenCariKodlari
     * @param ArrayOfString $Barkodlar
     * @param string $Sifre
     */
    public function __construct($GonderenCariKodlari, $Barkodlar, $Sifre)
    {
      $this->GonderenCariKodlari = $GonderenCariKodlari;
      $this->Barkodlar = $Barkodlar;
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
     * @return \FurkanMeclis\SuratKargo\Data\BarkodToplu
     */
    public function setGonderenCariKodlari($GonderenCariKodlari)
    {
      $this->GonderenCariKodlari = $GonderenCariKodlari;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getBarkodlar()
    {
      return $this->Barkodlar;
    }

    /**
     * @param ArrayOfString $Barkodlar
     * @return \FurkanMeclis\SuratKargo\Data\BarkodToplu
     */
    public function setBarkodlar($Barkodlar)
    {
      $this->Barkodlar = $Barkodlar;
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
     * @return \FurkanMeclis\SuratKargo\Data\BarkodToplu
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
