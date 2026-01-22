<?php

namespace FurkanMeclis\SuratKargo\Data;

class IsYeriBolgesi extends Tanim
{

    /**
     * @var string $Yonetici
     */
    protected $Yonetici = null;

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
    public function getYonetici()
    {
      return $this->Yonetici;
    }

    /**
     * @param string $Yonetici
     * @return \FurkanMeclis\SuratKargo\Data\IsYeriBolgesi
     */
    public function setYonetici($Yonetici)
    {
      $this->Yonetici = $Yonetici;
      return $this;
    }

}
