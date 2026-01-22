<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaHesabiMuhasebeSablonuSatiri extends MuhasebeSablonuSatiri
{

    /**
     * @var BankaHesabiMuhasebeHesapSablonuPointer $BankaHesabiMuhasebeHesapSablonu
     */
    protected $BankaHesabiMuhasebeHesapSablonu = null;

    /**
     * @var DovizTuruPointer $RefDovizTuru
     */
    protected $RefDovizTuru = null;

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
     * @return BankaHesabiMuhasebeHesapSablonuPointer
     */
    public function getBankaHesabiMuhasebeHesapSablonu()
    {
      return $this->BankaHesabiMuhasebeHesapSablonu;
    }

    /**
     * @param BankaHesabiMuhasebeHesapSablonuPointer $BankaHesabiMuhasebeHesapSablonu
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabiMuhasebeSablonuSatiri
     */
    public function setBankaHesabiMuhasebeHesapSablonu($BankaHesabiMuhasebeHesapSablonu)
    {
      $this->BankaHesabiMuhasebeHesapSablonu = $BankaHesabiMuhasebeHesapSablonu;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getRefDovizTuru()
    {
      return $this->RefDovizTuru;
    }

    /**
     * @param DovizTuruPointer $RefDovizTuru
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabiMuhasebeSablonuSatiri
     */
    public function setRefDovizTuru($RefDovizTuru)
    {
      $this->RefDovizTuru = $RefDovizTuru;
      return $this;
    }

}
