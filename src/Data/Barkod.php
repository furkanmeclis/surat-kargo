<?php

namespace FurkanMeclis\SuratKargo\Data;

class Barkod
{

    /**
     * @var string $GonderenCariKodu
     */
    protected $GonderenCariKodu = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param string $GonderenCariKodu
     * @param string $Barkod
     * @param string $Sifre
     */
    public function __construct($GonderenCariKodu, $Barkod, $Sifre)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      $this->Barkod = $Barkod;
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
     * @return \FurkanMeclis\SuratKargo\Data\Barkod
     */
    public function setGonderenCariKodu($GonderenCariKodu)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\Barkod
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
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
     * @return \FurkanMeclis\SuratKargo\Data\Barkod
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
