<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariHesabiMusteriKartBilgisi extends SerendipEntity
{

    /**
     * @var string $MusteriKartNo
     */
    protected $MusteriKartNo = null;

    /**
     * @var CariHesabiPointer $CariHesabi
     */
    protected $CariHesabi = null;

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
    public function getMusteriKartNo()
    {
      return $this->MusteriKartNo;
    }

    /**
     * @param string $MusteriKartNo
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiMusteriKartBilgisi
     */
    public function setMusteriKartNo($MusteriKartNo)
    {
      $this->MusteriKartNo = $MusteriKartNo;
      return $this;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getCariHesabi()
    {
      return $this->CariHesabi;
    }

    /**
     * @param CariHesabiPointer $CariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiMusteriKartBilgisi
     */
    public function setCariHesabi($CariHesabi)
    {
      $this->CariHesabi = $CariHesabi;
      return $this;
    }

}
