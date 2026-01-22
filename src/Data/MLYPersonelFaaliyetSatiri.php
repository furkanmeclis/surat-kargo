<?php

namespace FurkanMeclis\SuratKargo\Data;

class MLYPersonelFaaliyetSatiri extends MaliyetBaseEntity
{

    /**
     * @var MLYPersonelFaaliyetPointer $MLYPersonelFaaliyet
     */
    protected $MLYPersonelFaaliyet = null;

    /**
     * @var int $Entity_ObjId
     */
    protected $Entity_ObjId = null;

    /**
     * @var float $CalismaOrani
     */
    protected $CalismaOrani = null;

    /**
     * @var FaaliyetNoktasi $FaaliyetNoktasi
     */
    protected $FaaliyetNoktasi = null;

    /**
     * @var MLYAnaFaaliyetGrubu $MLYAnaFaaliyetGrubu
     */
    protected $MLYAnaFaaliyetGrubu = null;

    /**
     * @var int $AnaFaaliyetGrubuObjId
     */
    protected $AnaFaaliyetGrubuObjId = null;

    /**
     * @var string $EntityName
     */
    protected $EntityName = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Entity_ObjId
     * @param float $CalismaOrani
     * @param FaaliyetNoktasi $FaaliyetNoktasi
     * @param int $AnaFaaliyetGrubuObjId
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Entity_ObjId, $CalismaOrani, $FaaliyetNoktasi, $AnaFaaliyetGrubuObjId)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Entity_ObjId = $Entity_ObjId;
      $this->CalismaOrani = $CalismaOrani;
      $this->FaaliyetNoktasi = $FaaliyetNoktasi;
      $this->AnaFaaliyetGrubuObjId = $AnaFaaliyetGrubuObjId;
    }

    /**
     * @return MLYPersonelFaaliyetPointer
     */
    public function getMLYPersonelFaaliyet()
    {
      return $this->MLYPersonelFaaliyet;
    }

    /**
     * @param MLYPersonelFaaliyetPointer $MLYPersonelFaaliyet
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setMLYPersonelFaaliyet($MLYPersonelFaaliyet)
    {
      $this->MLYPersonelFaaliyet = $MLYPersonelFaaliyet;
      return $this;
    }

    /**
     * @return int
     */
    public function getEntity_ObjId()
    {
      return $this->Entity_ObjId;
    }

    /**
     * @param int $Entity_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setEntity_ObjId($Entity_ObjId)
    {
      $this->Entity_ObjId = $Entity_ObjId;
      return $this;
    }

    /**
     * @return float
     */
    public function getCalismaOrani()
    {
      return $this->CalismaOrani;
    }

    /**
     * @param float $CalismaOrani
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setCalismaOrani($CalismaOrani)
    {
      $this->CalismaOrani = $CalismaOrani;
      return $this;
    }

    /**
     * @return FaaliyetNoktasi
     */
    public function getFaaliyetNoktasi()
    {
      return $this->FaaliyetNoktasi;
    }

    /**
     * @param FaaliyetNoktasi $FaaliyetNoktasi
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setFaaliyetNoktasi($FaaliyetNoktasi)
    {
      $this->FaaliyetNoktasi = $FaaliyetNoktasi;
      return $this;
    }

    /**
     * @return MLYAnaFaaliyetGrubu
     */
    public function getMLYAnaFaaliyetGrubu()
    {
      return $this->MLYAnaFaaliyetGrubu;
    }

    /**
     * @param MLYAnaFaaliyetGrubu $MLYAnaFaaliyetGrubu
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setMLYAnaFaaliyetGrubu($MLYAnaFaaliyetGrubu)
    {
      $this->MLYAnaFaaliyetGrubu = $MLYAnaFaaliyetGrubu;
      return $this;
    }

    /**
     * @return int
     */
    public function getAnaFaaliyetGrubuObjId()
    {
      return $this->AnaFaaliyetGrubuObjId;
    }

    /**
     * @param int $AnaFaaliyetGrubuObjId
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setAnaFaaliyetGrubuObjId($AnaFaaliyetGrubuObjId)
    {
      $this->AnaFaaliyetGrubuObjId = $AnaFaaliyetGrubuObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntityName()
    {
      return $this->EntityName;
    }

    /**
     * @param string $EntityName
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyetSatiri
     */
    public function setEntityName($EntityName)
    {
      $this->EntityName = $EntityName;
      return $this;
    }

}
