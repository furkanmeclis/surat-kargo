<?php

namespace FurkanMeclis\SuratKargo\Data;

class KasaMuhasebeSablonuSatiri extends MuhasebeSablonuSatiri
{

    /**
     * @var KasaMuhasebeHesapSablonuPointer $KasaMuhasebeHesapSablonu
     */
    protected $KasaMuhasebeHesapSablonu = null;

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
     * @return KasaMuhasebeHesapSablonuPointer
     */
    public function getKasaMuhasebeHesapSablonu()
    {
      return $this->KasaMuhasebeHesapSablonu;
    }

    /**
     * @param KasaMuhasebeHesapSablonuPointer $KasaMuhasebeHesapSablonu
     * @return \FurkanMeclis\SuratKargo\Data\KasaMuhasebeSablonuSatiri
     */
    public function setKasaMuhasebeHesapSablonu($KasaMuhasebeHesapSablonu)
    {
      $this->KasaMuhasebeHesapSablonu = $KasaMuhasebeHesapSablonu;
      return $this;
    }

}
