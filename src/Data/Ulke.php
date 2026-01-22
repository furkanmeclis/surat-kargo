<?php

namespace FurkanMeclis\SuratKargo\Data;

class Ulke extends Tanim
{

    /**
     * @var TOVizeDurumu $VizeDurumu
     */
    protected $VizeDurumu = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param TOVizeDurumu $VizeDurumu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $VizeDurumu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->VizeDurumu = $VizeDurumu;
    }

    /**
     * @return TOVizeDurumu
     */
    public function getVizeDurumu()
    {
      return $this->VizeDurumu;
    }

    /**
     * @param TOVizeDurumu $VizeDurumu
     * @return \FurkanMeclis\SuratKargo\Data\Ulke
     */
    public function setVizeDurumu($VizeDurumu)
    {
      $this->VizeDurumu = $VizeDurumu;
      return $this;
    }

}
