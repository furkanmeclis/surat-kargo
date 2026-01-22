<?php

namespace FurkanMeclis\SuratKargo\Data;

class MuhasebeHesabiBakiyesi extends Bakiye
{

    /**
     * @var boolean $UstHesapMi
     */
    protected $UstHesapMi = null;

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
     * @param boolean $UstHesapMi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $UstHesapMi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->UstHesapMi = $UstHesapMi;
    }

    /**
     * @return boolean
     */
    public function getUstHesapMi()
    {
      return $this->UstHesapMi;
    }

    /**
     * @param boolean $UstHesapMi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabiBakiyesi
     */
    public function setUstHesapMi($UstHesapMi)
    {
      $this->UstHesapMi = $UstHesapMi;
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
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabiBakiyesi
     */
    public function setMuhasebeHesabi($MuhasebeHesabi)
    {
      $this->MuhasebeHesabi = $MuhasebeHesabi;
      return $this;
    }

}
