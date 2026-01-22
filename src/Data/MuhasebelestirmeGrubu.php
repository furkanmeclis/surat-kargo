<?php

namespace FurkanMeclis\SuratKargo\Data;

class MuhasebelestirmeGrubu extends SerendipEntity
{

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var MuhasebelestirmeHesapGrubu $HesapGrubu
     */
    protected $HesapGrubu = null;

    /**
     * @var MuhasebelestirmeHesapTipiPointer $MuhasebelestirmeHesapTipi
     */
    protected $MuhasebelestirmeHesapTipi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param MuhasebelestirmeHesapGrubu $HesapGrubu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $HesapGrubu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->HesapGrubu = $HesapGrubu;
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
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebelestirmeGrubu
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return MuhasebelestirmeHesapGrubu
     */
    public function getHesapGrubu()
    {
      return $this->HesapGrubu;
    }

    /**
     * @param MuhasebelestirmeHesapGrubu $HesapGrubu
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebelestirmeGrubu
     */
    public function setHesapGrubu($HesapGrubu)
    {
      $this->HesapGrubu = $HesapGrubu;
      return $this;
    }

    /**
     * @return MuhasebelestirmeHesapTipiPointer
     */
    public function getMuhasebelestirmeHesapTipi()
    {
      return $this->MuhasebelestirmeHesapTipi;
    }

    /**
     * @param MuhasebelestirmeHesapTipiPointer $MuhasebelestirmeHesapTipi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebelestirmeGrubu
     */
    public function setMuhasebelestirmeHesapTipi($MuhasebelestirmeHesapTipi)
    {
      $this->MuhasebelestirmeHesapTipi = $MuhasebelestirmeHesapTipi;
      return $this;
    }

}
