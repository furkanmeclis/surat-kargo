<?php

namespace FurkanMeclis\SuratKargo\Data;

class Banka extends Tanim
{

    /**
     * @var DovizliTutar $KrediLimiti
     */
    protected $KrediLimiti = null;

    /**
     * @var DovizliTutar $TeminatMektubuLimiti
     */
    protected $TeminatMektubuLimiti = null;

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
     * @return DovizliTutar
     */
    public function getKrediLimiti()
    {
      return $this->KrediLimiti;
    }

    /**
     * @param DovizliTutar $KrediLimiti
     * @return \FurkanMeclis\SuratKargo\Data\Banka
     */
    public function setKrediLimiti($KrediLimiti)
    {
      $this->KrediLimiti = $KrediLimiti;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTeminatMektubuLimiti()
    {
      return $this->TeminatMektubuLimiti;
    }

    /**
     * @param DovizliTutar $TeminatMektubuLimiti
     * @return \FurkanMeclis\SuratKargo\Data\Banka
     */
    public function setTeminatMektubuLimiti($TeminatMektubuLimiti)
    {
      $this->TeminatMektubuLimiti = $TeminatMektubuLimiti;
      return $this;
    }

}
