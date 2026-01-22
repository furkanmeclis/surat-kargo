<?php

namespace FurkanMeclis\SuratKargo\Data;

class KVergiDairesi extends Tanim
{

    /**
     * @var KInterlandPointer $Ili
     */
    protected $Ili = null;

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
     * @return KInterlandPointer
     */
    public function getIli()
    {
      return $this->Ili;
    }

    /**
     * @param KInterlandPointer $Ili
     * @return \FurkanMeclis\SuratKargo\Data\KVergiDairesi
     */
    public function setIli($Ili)
    {
      $this->Ili = $Ili;
      return $this;
    }

}
