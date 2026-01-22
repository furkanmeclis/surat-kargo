<?php

namespace FurkanMeclis\SuratKargo\Data;

class EvrakIslemTuru extends Tanim
{

    /**
     * @var EvrakTuru $IslemTuruEvrak
     */
    protected $IslemTuruEvrak = null;

    /**
     * @var MuhasebeHesabi $IslemMuhasebe
     */
    protected $IslemMuhasebe = null;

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
     * @return EvrakTuru
     */
    public function getIslemTuruEvrak()
    {
      return $this->IslemTuruEvrak;
    }

    /**
     * @param EvrakTuru $IslemTuruEvrak
     * @return \FurkanMeclis\SuratKargo\Data\EvrakIslemTuru
     */
    public function setIslemTuruEvrak($IslemTuruEvrak)
    {
      $this->IslemTuruEvrak = $IslemTuruEvrak;
      return $this;
    }

    /**
     * @return MuhasebeHesabi
     */
    public function getIslemMuhasebe()
    {
      return $this->IslemMuhasebe;
    }

    /**
     * @param MuhasebeHesabi $IslemMuhasebe
     * @return \FurkanMeclis\SuratKargo\Data\EvrakIslemTuru
     */
    public function setIslemMuhasebe($IslemMuhasebe)
    {
      $this->IslemMuhasebe = $IslemMuhasebe;
      return $this;
    }

}
