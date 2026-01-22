<?php

namespace FurkanMeclis\SuratKargo\Data;

class MLYPersonelFaaliyet extends MaliyetBaseEntity
{

    /**
     * @var int $Entity_ObjId
     */
    protected $Entity_ObjId = null;

    /**
     * @var string $EntityName
     */
    protected $EntityName = null;

    /**
     * @var boolean $DirektPersonel
     */
    protected $DirektPersonel = null;

    /**
     * @var ArrayOfMLYPersonelFaaliyetSatiri $MLYPersonelFaaliyetSatiri
     */
    protected $MLYPersonelFaaliyetSatiri = null;

    /**
     * @var string $PersonelNo
     */
    protected $PersonelNo = null;

    /**
     * @var string $TcKimlikNo
     */
    protected $TcKimlikNo = null;

    /**
     * @var boolean $PersonelCalismaDurumu
     */
    protected $PersonelCalismaDurumu = null;

    /**
     * @var ArrayOfMLYPersonelFaaliyetSatiri $Satirlar
     */
    protected $Satirlar = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Entity_ObjId
     * @param boolean $DirektPersonel
     * @param boolean $PersonelCalismaDurumu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Entity_ObjId, $DirektPersonel, $PersonelCalismaDurumu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Entity_ObjId = $Entity_ObjId;
      $this->DirektPersonel = $DirektPersonel;
      $this->PersonelCalismaDurumu = $PersonelCalismaDurumu;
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
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setEntity_ObjId($Entity_ObjId)
    {
      $this->Entity_ObjId = $Entity_ObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setEntityName($EntityName)
    {
      $this->EntityName = $EntityName;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getDirektPersonel()
    {
      return $this->DirektPersonel;
    }

    /**
     * @param boolean $DirektPersonel
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setDirektPersonel($DirektPersonel)
    {
      $this->DirektPersonel = $DirektPersonel;
      return $this;
    }

    /**
     * @return ArrayOfMLYPersonelFaaliyetSatiri
     */
    public function getMLYPersonelFaaliyetSatiri()
    {
      return $this->MLYPersonelFaaliyetSatiri;
    }

    /**
     * @param ArrayOfMLYPersonelFaaliyetSatiri $MLYPersonelFaaliyetSatiri
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setMLYPersonelFaaliyetSatiri($MLYPersonelFaaliyetSatiri)
    {
      $this->MLYPersonelFaaliyetSatiri = $MLYPersonelFaaliyetSatiri;
      return $this;
    }

    /**
     * @return string
     */
    public function getPersonelNo()
    {
      return $this->PersonelNo;
    }

    /**
     * @param string $PersonelNo
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setPersonelNo($PersonelNo)
    {
      $this->PersonelNo = $PersonelNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTcKimlikNo()
    {
      return $this->TcKimlikNo;
    }

    /**
     * @param string $TcKimlikNo
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setTcKimlikNo($TcKimlikNo)
    {
      $this->TcKimlikNo = $TcKimlikNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getPersonelCalismaDurumu()
    {
      return $this->PersonelCalismaDurumu;
    }

    /**
     * @param boolean $PersonelCalismaDurumu
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setPersonelCalismaDurumu($PersonelCalismaDurumu)
    {
      $this->PersonelCalismaDurumu = $PersonelCalismaDurumu;
      return $this;
    }

    /**
     * @return ArrayOfMLYPersonelFaaliyetSatiri
     */
    public function getSatirlar()
    {
      return $this->Satirlar;
    }

    /**
     * @param ArrayOfMLYPersonelFaaliyetSatiri $Satirlar
     * @return \FurkanMeclis\SuratKargo\Data\MLYPersonelFaaliyet
     */
    public function setSatirlar($Satirlar)
    {
      $this->Satirlar = $Satirlar;
      return $this;
    }

}
