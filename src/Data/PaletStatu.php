<?php

namespace FurkanMeclis\SuratKargo\Data;

class PaletStatu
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
     * @var string $paletNo
     */
    protected $paletNo = null;

    /**
     * @var ArrayOfString $SiparisKodlari
     */
    protected $SiparisKodlari = null;

    /**
     * @param string $KullaniciAdi
     * @param string $Sifre
     * @param string $paletNo
     * @param ArrayOfString $SiparisKodlari
     */
    public function __construct($KullaniciAdi, $Sifre, $paletNo, $SiparisKodlari)
    {
      $this->KullaniciAdi = $KullaniciAdi;
      $this->Sifre = $Sifre;
      $this->paletNo = $paletNo;
      $this->SiparisKodlari = $SiparisKodlari;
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
     * @return \FurkanMeclis\SuratKargo\Data\PaletStatu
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
     * @return \FurkanMeclis\SuratKargo\Data\PaletStatu
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

    /**
     * @return string
     */
    public function getPaletNo()
    {
      return $this->paletNo;
    }

    /**
     * @param string $paletNo
     * @return \FurkanMeclis\SuratKargo\Data\PaletStatu
     */
    public function setPaletNo($paletNo)
    {
      $this->paletNo = $paletNo;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getSiparisKodlari()
    {
      return $this->SiparisKodlari;
    }

    /**
     * @param ArrayOfString $SiparisKodlari
     * @return \FurkanMeclis\SuratKargo\Data\PaletStatu
     */
    public function setSiparisKodlari($SiparisKodlari)
    {
      $this->SiparisKodlari = $SiparisKodlari;
      return $this;
    }

}
