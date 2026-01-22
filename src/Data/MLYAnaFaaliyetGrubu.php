<?php

namespace FurkanMeclis\SuratKargo\Data;

class MLYAnaFaaliyetGrubu extends MaliyetBaseEntity
{

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var int $Oncelik
     */
    protected $Oncelik = null;

    /**
     * @var string $FaaliyetKodu
     */
    protected $FaaliyetKodu = null;

    /**
     * @var boolean $Faaliyet
     */
    protected $Faaliyet = null;

    /**
     * @var int $Parent_ObjId
     */
    protected $Parent_ObjId = null;

    /**
     * @var int $Root_ObjId
     */
    protected $Root_ObjId = null;

    /**
     * @var string $Path
     */
    protected $Path = null;

    /**
     * @var int $ChildCount
     */
    protected $ChildCount = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Oncelik
     * @param boolean $Faaliyet
     * @param int $Parent_ObjId
     * @param int $Root_ObjId
     * @param int $ChildCount
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Oncelik, $Faaliyet, $Parent_ObjId, $Root_ObjId, $ChildCount)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Oncelik = $Oncelik;
      $this->Faaliyet = $Faaliyet;
      $this->Parent_ObjId = $Parent_ObjId;
      $this->Root_ObjId = $Root_ObjId;
      $this->ChildCount = $ChildCount;
    }

    /**
     * @return string
     */
    public function getAdi()
    {
      return $this->Adi;
    }

    /**
     * @param string $Adi
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return int
     */
    public function getOncelik()
    {
      return $this->Oncelik;
    }

    /**
     * @param int $Oncelik
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setOncelik($Oncelik)
    {
      $this->Oncelik = $Oncelik;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaaliyetKodu()
    {
      return $this->FaaliyetKodu;
    }

    /**
     * @param string $FaaliyetKodu
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setFaaliyetKodu($FaaliyetKodu)
    {
      $this->FaaliyetKodu = $FaaliyetKodu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getFaaliyet()
    {
      return $this->Faaliyet;
    }

    /**
     * @param boolean $Faaliyet
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setFaaliyet($Faaliyet)
    {
      $this->Faaliyet = $Faaliyet;
      return $this;
    }

    /**
     * @return int
     */
    public function getParent_ObjId()
    {
      return $this->Parent_ObjId;
    }

    /**
     * @param int $Parent_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setParent_ObjId($Parent_ObjId)
    {
      $this->Parent_ObjId = $Parent_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getRoot_ObjId()
    {
      return $this->Root_ObjId;
    }

    /**
     * @param int $Root_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setRoot_ObjId($Root_ObjId)
    {
      $this->Root_ObjId = $Root_ObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getPath()
    {
      return $this->Path;
    }

    /**
     * @param string $Path
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setPath($Path)
    {
      $this->Path = $Path;
      return $this;
    }

    /**
     * @return int
     */
    public function getChildCount()
    {
      return $this->ChildCount;
    }

    /**
     * @param int $ChildCount
     * @return \FurkanMeclis\SuratKargo\Data\MLYAnaFaaliyetGrubu
     */
    public function setChildCount($ChildCount)
    {
      $this->ChildCount = $ChildCount;
      return $this;
    }

}
