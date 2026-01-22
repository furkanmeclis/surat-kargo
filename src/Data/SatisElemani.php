<?php

namespace FurkanMeclis\SuratKargo\Data;

class SatisElemani extends AlimSatisElemani
{

    /**
     * @var SatisPozisyonPointer $Pozisyonu
     */
    protected $Pozisyonu = null;

    /**
     * @var HesapGrubu $Gruplar
     */
    protected $Gruplar = null;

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
     * @return SatisPozisyonPointer
     */
    public function getPozisyonu()
    {
      return $this->Pozisyonu;
    }

    /**
     * @param SatisPozisyonPointer $Pozisyonu
     * @return \FurkanMeclis\SuratKargo\Data\SatisElemani
     */
    public function setPozisyonu($Pozisyonu)
    {
      $this->Pozisyonu = $Pozisyonu;
      return $this;
    }

    /**
     * @return HesapGrubu
     */
    public function getGruplar()
    {
      return $this->Gruplar;
    }

    /**
     * @param HesapGrubu $Gruplar
     * @return \FurkanMeclis\SuratKargo\Data\SatisElemani
     */
    public function setGruplar($Gruplar)
    {
      $this->Gruplar = $Gruplar;
      return $this;
    }

}
