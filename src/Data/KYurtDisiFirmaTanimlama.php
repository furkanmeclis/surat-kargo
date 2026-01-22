<?php

namespace FurkanMeclis\SuratKargo\Data;

class KYurtDisiFirmaTanimlama extends Entity
{

    /**
     * @var string $FirmaAdi
     */
    protected $FirmaAdi = null;

    /**
     * @var string $KullaniciAdi
     */
    protected $KullaniciAdi = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
    }

    /**
     * @return string
     */
    public function getFirmaAdi()
    {
      return $this->FirmaAdi;
    }

    /**
     * @param string $FirmaAdi
     * @return \FurkanMeclis\SuratKargo\Data\KYurtDisiFirmaTanimlama
     */
    public function setFirmaAdi($FirmaAdi)
    {
      $this->FirmaAdi = $FirmaAdi;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KYurtDisiFirmaTanimlama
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
     * @return \FurkanMeclis\SuratKargo\Data\KYurtDisiFirmaTanimlama
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
