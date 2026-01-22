<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiyiKargoyaGonderYeniSiparisBarkodOlustur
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
     * @var GonderiModel $Gonderi
     */
    protected $Gonderi = null;

    /**
     * @param string $KullaniciAdi
     * @param string $Sifre
     * @param GonderiModel $Gonderi
     */
    public function __construct($KullaniciAdi, $Sifre, $Gonderi)
    {
      $this->KullaniciAdi = $KullaniciAdi;
      $this->Sifre = $Sifre;
      $this->Gonderi = $Gonderi;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiyiKargoyaGonderYeniSiparisBarkodOlustur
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiyiKargoyaGonderYeniSiparisBarkodOlustur
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

    /**
     * @return GonderiModel
     */
    public function getGonderi()
    {
      return $this->Gonderi;
    }

    /**
     * @param GonderiModel $Gonderi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiyiKargoyaGonderYeniSiparisBarkodOlustur
     */
    public function setGonderi($Gonderi)
    {
      $this->Gonderi = $Gonderi;
      return $this;
    }

}
