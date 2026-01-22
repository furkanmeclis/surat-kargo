<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class EvrakBase extends SerendipEvrakBase
{

    /**
     * @var string $EvrakNo
     */
    protected $EvrakNo = null;

    /**
     * @var EvrakTuruPointer $Turu
     */
    protected $Turu = null;

    /**
     * @var BolumPointer $EvrakBolumu
     */
    protected $EvrakBolumu = null;

    /**
     * @var IsYeriPointer $EvrakIsYeri
     */
    protected $EvrakIsYeri = null;

    /**
     * @var NesneGrubu $EvrakGrubu
     */
    protected $EvrakGrubu = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $Tarih
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $Tarih)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tarih);
    }

    /**
     * @return string
     */
    public function getEvrakNo()
    {
      return $this->EvrakNo;
    }

    /**
     * @param string $EvrakNo
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBase
     */
    public function setEvrakNo($EvrakNo)
    {
      $this->EvrakNo = $EvrakNo;
      return $this;
    }

    /**
     * @return EvrakTuruPointer
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param EvrakTuruPointer $Turu
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBase
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return BolumPointer
     */
    public function getEvrakBolumu()
    {
      return $this->EvrakBolumu;
    }

    /**
     * @param BolumPointer $EvrakBolumu
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBase
     */
    public function setEvrakBolumu($EvrakBolumu)
    {
      $this->EvrakBolumu = $EvrakBolumu;
      return $this;
    }

    /**
     * @return IsYeriPointer
     */
    public function getEvrakIsYeri()
    {
      return $this->EvrakIsYeri;
    }

    /**
     * @param IsYeriPointer $EvrakIsYeri
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBase
     */
    public function setEvrakIsYeri($EvrakIsYeri)
    {
      $this->EvrakIsYeri = $EvrakIsYeri;
      return $this;
    }

    /**
     * @return NesneGrubu
     */
    public function getEvrakGrubu()
    {
      return $this->EvrakGrubu;
    }

    /**
     * @param NesneGrubu $EvrakGrubu
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBase
     */
    public function setEvrakGrubu($EvrakGrubu)
    {
      $this->EvrakGrubu = $EvrakGrubu;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\EvrakBase
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

}
