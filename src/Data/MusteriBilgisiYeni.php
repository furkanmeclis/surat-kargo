<?php

namespace FurkanMeclis\SuratKargo\Data;

class MusteriBilgisiYeni
{

    /**
     * @var string $KullaniciAdi
     */
    protected $KullaniciAdi = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @var AliciBilgi $musteri
     */
    protected $musteri = null;

    /**
     * @param string $KullaniciAdi
     * @param string $Sifre
     * @param AliciBilgi $musteri
     */
    public function __construct($KullaniciAdi, $Sifre, $musteri)
    {
      $this->KullaniciAdi = $KullaniciAdi;
      $this->Sifre = $Sifre;
      $this->musteri = $musteri;
    }

    /**
     * @return string
     */
    public function getKullaniciAdi()
    {
      return $this->KullaniciAdi;
    }

    /**
     * @param string $KullaniciAdi
     * @return \FurkanMeclis\SuratKargo\Data\MusteriBilgisiYeni
     */
    public function setKullaniciAdi($KullaniciAdi)
    {
      $this->KullaniciAdi = $KullaniciAdi;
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
     * @return \FurkanMeclis\SuratKargo\Data\MusteriBilgisiYeni
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

    /**
     * @return AliciBilgi
     */
    public function getMusteri()
    {
      return $this->musteri;
    }

    /**
     * @param AliciBilgi $musteri
     * @return \FurkanMeclis\SuratKargo\Data\MusteriBilgisiYeni
     */
    public function setMusteri($musteri)
    {
      $this->musteri = $musteri;
      return $this;
    }

}
