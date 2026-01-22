<?php

namespace FurkanMeclis\SuratKargo\Data;

class EvrakTuru extends Tanim
{

    /**
     * @var ModulPointer $Kaynak
     */
    protected $Kaynak = null;

    /**
     * @var boolean $Muhasebelesecek
     */
    protected $Muhasebelesecek = null;

    /**
     * @var boolean $OfflineMuhasebelesecek
     */
    protected $OfflineMuhasebelesecek = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $Muhasebelesecek
     * @param boolean $OfflineMuhasebelesecek
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Muhasebelesecek, $OfflineMuhasebelesecek)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Muhasebelesecek = $Muhasebelesecek;
      $this->OfflineMuhasebelesecek = $OfflineMuhasebelesecek;
    }

    /**
     * @return ModulPointer
     */
    public function getKaynak()
    {
      return $this->Kaynak;
    }

    /**
     * @param ModulPointer $Kaynak
     * @return \FurkanMeclis\SuratKargo\Data\EvrakTuru
     */
    public function setKaynak($Kaynak)
    {
      $this->Kaynak = $Kaynak;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMuhasebelesecek()
    {
      return $this->Muhasebelesecek;
    }

    /**
     * @param boolean $Muhasebelesecek
     * @return \FurkanMeclis\SuratKargo\Data\EvrakTuru
     */
    public function setMuhasebelesecek($Muhasebelesecek)
    {
      $this->Muhasebelesecek = $Muhasebelesecek;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getOfflineMuhasebelesecek()
    {
      return $this->OfflineMuhasebelesecek;
    }

    /**
     * @param boolean $OfflineMuhasebelesecek
     * @return \FurkanMeclis\SuratKargo\Data\EvrakTuru
     */
    public function setOfflineMuhasebelesecek($OfflineMuhasebelesecek)
    {
      $this->OfflineMuhasebelesecek = $OfflineMuhasebelesecek;
      return $this;
    }

}
