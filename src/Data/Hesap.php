<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class Hesap extends SerendipEntity
{

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var IsYeriPointer $AcanIsYeri
     */
    protected $AcanIsYeri = null;

    /**
     * @var BolumPointer $AcanBolum
     */
    protected $AcanBolum = null;

    /**
     * @var NesneGrubu $HesapGrubu
     */
    protected $HesapGrubu = null;

    /**
     * @var HesapGrubu $Grubu
     */
    protected $Grubu = null;

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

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
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return IsYeriPointer
     */
    public function getAcanIsYeri()
    {
      return $this->AcanIsYeri;
    }

    /**
     * @param IsYeriPointer $AcanIsYeri
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setAcanIsYeri($AcanIsYeri)
    {
      $this->AcanIsYeri = $AcanIsYeri;
      return $this;
    }

    /**
     * @return BolumPointer
     */
    public function getAcanBolum()
    {
      return $this->AcanBolum;
    }

    /**
     * @param BolumPointer $AcanBolum
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setAcanBolum($AcanBolum)
    {
      $this->AcanBolum = $AcanBolum;
      return $this;
    }

    /**
     * @return NesneGrubu
     */
    public function getHesapGrubu()
    {
      return $this->HesapGrubu;
    }

    /**
     * @param NesneGrubu $HesapGrubu
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setHesapGrubu($HesapGrubu)
    {
      $this->HesapGrubu = $HesapGrubu;
      return $this;
    }

    /**
     * @return HesapGrubu
     */
    public function getGrubu()
    {
      return $this->Grubu;
    }

    /**
     * @param HesapGrubu $Grubu
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setGrubu($Grubu)
    {
      $this->Grubu = $Grubu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdi()
    {
      return $this->Adi;
    }

    /**
     * @param string $Adi
     * @return \FurkanMeclis\SuratKargo\Data\Hesap
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

}
