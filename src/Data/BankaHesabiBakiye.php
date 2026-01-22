<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaHesabiBakiye extends Bakiye
{

    /**
     * @var BankaHesabiPointer $BankaHesabi
     */
    protected $BankaHesabi = null;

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
     * @return BankaHesabiPointer
     */
    public function getBankaHesabi()
    {
      return $this->BankaHesabi;
    }

    /**
     * @param BankaHesabiPointer $BankaHesabi
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabiBakiye
     */
    public function setBankaHesabi($BankaHesabi)
    {
      $this->BankaHesabi = $BankaHesabi;
      return $this;
    }

}
