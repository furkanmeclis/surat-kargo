<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariHesabiBakiye extends Bakiye
{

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
     * @return CariHesabiPointer
     */
    public function getCariHesabi()
    {
      return $this->CariHesabi;
    }

    /**
     * @param CariHesabiPointer $CariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiBakiye
     */
    public function setCariHesabi($CariHesabi)
    {
      $this->CariHesabi = $CariHesabi;
      return $this;
    }

}
