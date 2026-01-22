<?php

namespace FurkanMeclis\SuratKargo\Data;

class KHizmet extends Tanim
{

    /**
     * @var HizmetHesapTipi $Turu
     */
    protected $Turu = null;

    /**
     * @var HizmetTipi $Tipi
     */
    protected $Tipi = null;

    /**
     * @var int $SP_HizmetObjId
     */
    protected $SP_HizmetObjId = null;

    /**
     * @var int $SP_HizmetMuhasebeHesapSablonObjId
     */
    protected $SP_HizmetMuhasebeHesapSablonObjId = null;

    /**
     * @var float $KDVOran
     */
    protected $KDVOran = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param HizmetHesapTipi $Turu
     * @param HizmetTipi $Tipi
     * @param int $SP_HizmetObjId
     * @param int $SP_HizmetMuhasebeHesapSablonObjId
     * @param float $KDVOran
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Turu, $Tipi, $SP_HizmetObjId, $SP_HizmetMuhasebeHesapSablonObjId, $KDVOran)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Turu = $Turu;
      $this->Tipi = $Tipi;
      $this->SP_HizmetObjId = $SP_HizmetObjId;
      $this->SP_HizmetMuhasebeHesapSablonObjId = $SP_HizmetMuhasebeHesapSablonObjId;
      $this->KDVOran = $KDVOran;
    }

    /**
     * @return HizmetHesapTipi
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param HizmetHesapTipi $Turu
     * @return \FurkanMeclis\SuratKargo\Data\KHizmet
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return HizmetTipi
     */
    public function getTipi()
    {
      return $this->Tipi;
    }

    /**
     * @param HizmetTipi $Tipi
     * @return \FurkanMeclis\SuratKargo\Data\KHizmet
     */
    public function setTipi($Tipi)
    {
      $this->Tipi = $Tipi;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_HizmetObjId()
    {
      return $this->SP_HizmetObjId;
    }

    /**
     * @param int $SP_HizmetObjId
     * @return \FurkanMeclis\SuratKargo\Data\KHizmet
     */
    public function setSP_HizmetObjId($SP_HizmetObjId)
    {
      $this->SP_HizmetObjId = $SP_HizmetObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_HizmetMuhasebeHesapSablonObjId()
    {
      return $this->SP_HizmetMuhasebeHesapSablonObjId;
    }

    /**
     * @param int $SP_HizmetMuhasebeHesapSablonObjId
     * @return \FurkanMeclis\SuratKargo\Data\KHizmet
     */
    public function setSP_HizmetMuhasebeHesapSablonObjId($SP_HizmetMuhasebeHesapSablonObjId)
    {
      $this->SP_HizmetMuhasebeHesapSablonObjId = $SP_HizmetMuhasebeHesapSablonObjId;
      return $this;
    }

    /**
     * @return float
     */
    public function getKDVOran()
    {
      return $this->KDVOran;
    }

    /**
     * @param float $KDVOran
     * @return \FurkanMeclis\SuratKargo\Data\KHizmet
     */
    public function setKDVOran($KDVOran)
    {
      $this->KDVOran = $KDVOran;
      return $this;
    }

}
