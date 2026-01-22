<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracBakim extends Entity
{

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var KAracHareketPointer $AracHareket
     */
    protected $AracHareket = null;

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
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\KAracBakim
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return KAracHareketPointer
     */
    public function getAracHareket()
    {
      return $this->AracHareket;
    }

    /**
     * @param KAracHareketPointer $AracHareket
     * @return \FurkanMeclis\SuratKargo\Data\KAracBakim
     */
    public function setAracHareket($AracHareket)
    {
      $this->AracHareket = $AracHareket;
      return $this;
    }

}
