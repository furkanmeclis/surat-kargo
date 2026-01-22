<?php

namespace FurkanMeclis\SuratKargo\Data;

class BtcButcePazarlamaGrubuIsYeriBolgesi extends SerendipEntity
{

    /**
     * @var BtcButcePazarlamaGrubuPointer $PazarlamaGrubu
     */
    protected $PazarlamaGrubu = null;

    /**
     * @var IsYeriBolgesiPointer $IsYeriBolgesi
     */
    protected $IsYeriBolgesi = null;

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
     * @return BtcButcePazarlamaGrubuPointer
     */
    public function getPazarlamaGrubu()
    {
      return $this->PazarlamaGrubu;
    }

    /**
     * @param BtcButcePazarlamaGrubuPointer $PazarlamaGrubu
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubuIsYeriBolgesi
     */
    public function setPazarlamaGrubu($PazarlamaGrubu)
    {
      $this->PazarlamaGrubu = $PazarlamaGrubu;
      return $this;
    }

    /**
     * @return IsYeriBolgesiPointer
     */
    public function getIsYeriBolgesi()
    {
      return $this->IsYeriBolgesi;
    }

    /**
     * @param IsYeriBolgesiPointer $IsYeriBolgesi
     * @return \FurkanMeclis\SuratKargo\Data\BtcButcePazarlamaGrubuIsYeriBolgesi
     */
    public function setIsYeriBolgesi($IsYeriBolgesi)
    {
      $this->IsYeriBolgesi = $IsYeriBolgesi;
      return $this;
    }

}
