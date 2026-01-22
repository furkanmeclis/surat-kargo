<?php

namespace FurkanMeclis\SuratKargo\Data;

class KasaMuhasebeHesapSablonu extends MuhasebeHesapSablonuBase
{

    /**
     * @var ArrayOfKasaMuhasebeSablonuSatiri $Satirlar
     */
    protected $Satirlar = null;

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
     * @return ArrayOfKasaMuhasebeSablonuSatiri
     */
    public function getSatirlar()
    {
      return $this->Satirlar;
    }

    /**
     * @param ArrayOfKasaMuhasebeSablonuSatiri $Satirlar
     * @return \FurkanMeclis\SuratKargo\Data\KasaMuhasebeHesapSablonu
     */
    public function setSatirlar($Satirlar)
    {
      $this->Satirlar = $Satirlar;
      return $this;
    }

}
