<?php

namespace FurkanMeclis\SuratKargo\Data;

class GrupluTakipNo
{

    /**
     * @var ArrayOfString $GonderenCariKodlari
     */
    protected $GonderenCariKodlari = null;

    /**
     * @var ArrayOfString $TakipNolar
     */
    protected $TakipNolar = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param ArrayOfString $GonderenCariKodlari
     * @param ArrayOfString $TakipNolar
     * @param string $Sifre
     */
    public function __construct($GonderenCariKodlari, $TakipNolar, $Sifre)
    {
      $this->GonderenCariKodlari = $GonderenCariKodlari;
      $this->TakipNolar = $TakipNolar;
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
     * @return \FurkanMeclis\SuratKargo\Data\GrupluTakipNo
     */
    public function setGonderenCariKodlari($GonderenCariKodlari)
    {
      $this->GonderenCariKodlari = $GonderenCariKodlari;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getTakipNolar()
    {
      return $this->TakipNolar;
    }

    /**
     * @param ArrayOfString $TakipNolar
     * @return \FurkanMeclis\SuratKargo\Data\GrupluTakipNo
     */
    public function setTakipNolar($TakipNolar)
    {
      $this->TakipNolar = $TakipNolar;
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
     * @return \FurkanMeclis\SuratKargo\Data\GrupluTakipNo
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
