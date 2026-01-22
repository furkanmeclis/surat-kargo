<?php

namespace FurkanMeclis\SuratKargo\Data;

class BtcBMTPazarlamaGrubu extends SerendipEntity
{

    /**
     * @var BtcButcePazarlamaGrubuPointer $PazarlamaGrubu
     */
    protected $PazarlamaGrubu = null;

    /**
     * @var BtcBMTPointer $BMT
     */
    protected $BMT = null;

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
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMTPazarlamaGrubu
     */
    public function setPazarlamaGrubu($PazarlamaGrubu)
    {
      $this->PazarlamaGrubu = $PazarlamaGrubu;
      return $this;
    }

    /**
     * @return BtcBMTPointer
     */
    public function getBMT()
    {
      return $this->BMT;
    }

    /**
     * @param BtcBMTPointer $BMT
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMTPazarlamaGrubu
     */
    public function setBMT($BMT)
    {
      $this->BMT = $BMT;
      return $this;
    }

}
