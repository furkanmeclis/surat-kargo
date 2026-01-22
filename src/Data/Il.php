<?php

namespace FurkanMeclis\SuratKargo\Data;

class Il extends Tanim
{

    /**
     * @var UlkePointer $Ulkesi
     */
    protected $Ulkesi = null;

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
     * @return UlkePointer
     */
    public function getUlkesi()
    {
      return $this->Ulkesi;
    }

    /**
     * @param UlkePointer $Ulkesi
     * @return \FurkanMeclis\SuratKargo\Data\Il
     */
    public function setUlkesi($Ulkesi)
    {
      $this->Ulkesi = $Ulkesi;
      return $this;
    }

}
