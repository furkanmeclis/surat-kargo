<?php

namespace FurkanMeclis\SuratKargo\Data;

class KasaHesabiBakiye extends Bakiye
{

    /**
     * @var KasaHesabiPointer $KasaHesabi
     */
    protected $KasaHesabi = null;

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
     * @return KasaHesabiPointer
     */
    public function getKasaHesabi()
    {
      return $this->KasaHesabi;
    }

    /**
     * @param KasaHesabiPointer $KasaHesabi
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabiBakiye
     */
    public function setKasaHesabi($KasaHesabi)
    {
      $this->KasaHesabi = $KasaHesabi;
      return $this;
    }

}
