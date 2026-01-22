<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaHesabiMuhasebeHesapSablonu extends MuhasebeHesapSablonuBase
{

    /**
     * @var ArrayOfBankaHesabiMuhasebeSablonuSatiri $Satirlar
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
     * @return ArrayOfBankaHesabiMuhasebeSablonuSatiri
     */
    public function getSatirlar()
    {
      return $this->Satirlar;
    }

    /**
     * @param ArrayOfBankaHesabiMuhasebeSablonuSatiri $Satirlar
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabiMuhasebeHesapSablonu
     */
    public function setSatirlar($Satirlar)
    {
      $this->Satirlar = $Satirlar;
      return $this;
    }

}
