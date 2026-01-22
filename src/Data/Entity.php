<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class Entity extends BaseEntity
{

    /**
     * @var SirketPointer $Sirketi
     */
    protected $Sirketi = null;

    /**
     * @var SistemBilgileri $Sistem
     */
    protected $Sistem = null;

    /**
     * @var int $ObjId
     */
    protected $ObjId = null;

    /**
     * @var boolean $Aktif
     */
    protected $Aktif = null;

    /**
     * @var int $IsOther
     */
    protected $IsOther = null;

    /**
     * @var boolean $usedObjIdForInsert
     */
    protected $usedObjIdForInsert = null;

    /**
     * @var OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     */
    protected $ValidasyonAsamasi = null;

    /**
     * @var string $ApprovalKey
     */
    protected $ApprovalKey = null;

    /**
     * @var boolean $KayitGirisSiniriKontroluUygula
     */
    protected $KayitGirisSiniriKontroluUygula = null;

    /**
     * @var string $NameForDeletion
     */
    protected $NameForDeletion = null;

    /**
     * @var anyType $OldMuhasebeFisi
     */
    protected $OldMuhasebeFisi = null;

    /**
     * @var anyType $NewMuhasebeFisi
     */
    protected $NewMuhasebeFisi = null;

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
      parent::__construct($ReadState);
      $this->ObjId = $ObjId;
      $this->Aktif = $Aktif;
      $this->IsOther = $IsOther;
      $this->usedObjIdForInsert = $usedObjIdForInsert;
      $this->ValidasyonAsamasi = $ValidasyonAsamasi;
      $this->KayitGirisSiniriKontroluUygula = $KayitGirisSiniriKontroluUygula;
    }

    /**
     * @return SirketPointer
     */
    public function getSirketi()
    {
      return $this->Sirketi;
    }

    /**
     * @param SirketPointer $Sirketi
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setSirketi($Sirketi)
    {
      $this->Sirketi = $Sirketi;
      return $this;
    }

    /**
     * @return SistemBilgileri
     */
    public function getSistem()
    {
      return $this->Sistem;
    }

    /**
     * @param SistemBilgileri $Sistem
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setSistem($Sistem)
    {
      $this->Sistem = $Sistem;
      return $this;
    }

    /**
     * @return int
     */
    public function getObjId()
    {
      return $this->ObjId;
    }

    /**
     * @param int $ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setObjId($ObjId)
    {
      $this->ObjId = $ObjId;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getAktif()
    {
      return $this->Aktif;
    }

    /**
     * @param boolean $Aktif
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setAktif($Aktif)
    {
      $this->Aktif = $Aktif;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsOther()
    {
      return $this->IsOther;
    }

    /**
     * @param int $IsOther
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setIsOther($IsOther)
    {
      $this->IsOther = $IsOther;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getUsedObjIdForInsert()
    {
      return $this->usedObjIdForInsert;
    }

    /**
     * @param boolean $usedObjIdForInsert
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setUsedObjIdForInsert($usedObjIdForInsert)
    {
      $this->usedObjIdForInsert = $usedObjIdForInsert;
      return $this;
    }

    /**
     * @return OncekiAylaraKayitGirisSiniriValidasyonAsamalari
     */
    public function getValidasyonAsamasi()
    {
      return $this->ValidasyonAsamasi;
    }

    /**
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setValidasyonAsamasi($ValidasyonAsamasi)
    {
      $this->ValidasyonAsamasi = $ValidasyonAsamasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getApprovalKey()
    {
      return $this->ApprovalKey;
    }

    /**
     * @param string $ApprovalKey
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setApprovalKey($ApprovalKey)
    {
      $this->ApprovalKey = $ApprovalKey;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKayitGirisSiniriKontroluUygula()
    {
      return $this->KayitGirisSiniriKontroluUygula;
    }

    /**
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setKayitGirisSiniriKontroluUygula($KayitGirisSiniriKontroluUygula)
    {
      $this->KayitGirisSiniriKontroluUygula = $KayitGirisSiniriKontroluUygula;
      return $this;
    }

    /**
     * @return string
     */
    public function getNameForDeletion()
    {
      return $this->NameForDeletion;
    }

    /**
     * @param string $NameForDeletion
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setNameForDeletion($NameForDeletion)
    {
      $this->NameForDeletion = $NameForDeletion;
      return $this;
    }

    /**
     * @return anyType
     */
    public function getOldMuhasebeFisi()
    {
      return $this->OldMuhasebeFisi;
    }

    /**
     * @param anyType $OldMuhasebeFisi
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setOldMuhasebeFisi($OldMuhasebeFisi)
    {
      $this->OldMuhasebeFisi = $OldMuhasebeFisi;
      return $this;
    }

    /**
     * @return anyType
     */
    public function getNewMuhasebeFisi()
    {
      return $this->NewMuhasebeFisi;
    }

    /**
     * @param anyType $NewMuhasebeFisi
     * @return \FurkanMeclis\SuratKargo\Data\Entity
     */
    public function setNewMuhasebeFisi($NewMuhasebeFisi)
    {
      $this->NewMuhasebeFisi = $NewMuhasebeFisi;
      return $this;
    }

}
