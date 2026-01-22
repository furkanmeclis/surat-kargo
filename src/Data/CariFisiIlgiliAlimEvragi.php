<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariFisiIlgiliAlimEvragi extends SerendipEntity
{

    /**
     * @var SatinalmaFaturasiPointer $SatinalmaFaturasi
     */
    protected $SatinalmaFaturasi = null;

    /**
     * @var SatinalmaSiparisPointer $SatinalmaSiparis
     */
    protected $SatinalmaSiparis = null;

    /**
     * @var CariFisiSatiriPointer $CariFisiSatiri
     */
    protected $CariFisiSatiri = null;

    /**
     * @var DovizliTutar $OdenenTutar
     */
    protected $OdenenTutar = null;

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
     * @return SatinalmaFaturasiPointer
     */
    public function getSatinalmaFaturasi()
    {
      return $this->SatinalmaFaturasi;
    }

    /**
     * @param SatinalmaFaturasiPointer $SatinalmaFaturasi
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiIlgiliAlimEvragi
     */
    public function setSatinalmaFaturasi($SatinalmaFaturasi)
    {
      $this->SatinalmaFaturasi = $SatinalmaFaturasi;
      return $this;
    }

    /**
     * @return SatinalmaSiparisPointer
     */
    public function getSatinalmaSiparis()
    {
      return $this->SatinalmaSiparis;
    }

    /**
     * @param SatinalmaSiparisPointer $SatinalmaSiparis
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiIlgiliAlimEvragi
     */
    public function setSatinalmaSiparis($SatinalmaSiparis)
    {
      $this->SatinalmaSiparis = $SatinalmaSiparis;
      return $this;
    }

    /**
     * @return CariFisiSatiriPointer
     */
    public function getCariFisiSatiri()
    {
      return $this->CariFisiSatiri;
    }

    /**
     * @param CariFisiSatiriPointer $CariFisiSatiri
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiIlgiliAlimEvragi
     */
    public function setCariFisiSatiri($CariFisiSatiri)
    {
      $this->CariFisiSatiri = $CariFisiSatiri;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getOdenenTutar()
    {
      return $this->OdenenTutar;
    }

    /**
     * @param DovizliTutar $OdenenTutar
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiIlgiliAlimEvragi
     */
    public function setOdenenTutar($OdenenTutar)
    {
      $this->OdenenTutar = $OdenenTutar;
      return $this;
    }

}
