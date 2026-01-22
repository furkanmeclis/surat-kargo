<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class MuhasebeSablonuSatiri extends SerendipEntity
{

    /**
     * @var MuhasebelestirmeHesapTipiPointer $HesapTipi
     */
    protected $HesapTipi = null;

    /**
     * @var DovizTuruPointer $DovizTuru
     */
    protected $DovizTuru = null;

    /**
     * @var MuhasebeHesabiPointer $MuhasebeHesabi
     */
    protected $MuhasebeHesabi = null;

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
     * @return MuhasebelestirmeHesapTipiPointer
     */
    public function getHesapTipi()
    {
      return $this->HesapTipi;
    }

    /**
     * @param MuhasebelestirmeHesapTipiPointer $HesapTipi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeSablonuSatiri
     */
    public function setHesapTipi($HesapTipi)
    {
      $this->HesapTipi = $HesapTipi;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getDovizTuru()
    {
      return $this->DovizTuru;
    }

    /**
     * @param DovizTuruPointer $DovizTuru
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeSablonuSatiri
     */
    public function setDovizTuru($DovizTuru)
    {
      $this->DovizTuru = $DovizTuru;
      return $this;
    }

    /**
     * @return MuhasebeHesabiPointer
     */
    public function getMuhasebeHesabi()
    {
      return $this->MuhasebeHesabi;
    }

    /**
     * @param MuhasebeHesabiPointer $MuhasebeHesabi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeSablonuSatiri
     */
    public function setMuhasebeHesabi($MuhasebeHesabi)
    {
      $this->MuhasebeHesabi = $MuhasebeHesabi;
      return $this;
    }

}
