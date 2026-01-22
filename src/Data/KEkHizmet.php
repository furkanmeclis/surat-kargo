<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEkHizmet extends Tanim
{

    /**
     * @var int $SiraNo
     */
    protected $SiraNo = null;

    /**
     * @var float $KdvOran
     */
    protected $KdvOran = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $SiraNo
     * @param float $KdvOran
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $SiraNo, $KdvOran)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->SiraNo = $SiraNo;
      $this->KdvOran = $KdvOran;
    }

    /**
     * @return int
     */
    public function getSiraNo()
    {
      return $this->SiraNo;
    }

    /**
     * @param int $SiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KEkHizmet
     */
    public function setSiraNo($SiraNo)
    {
      $this->SiraNo = $SiraNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getKdvOran()
    {
      return $this->KdvOran;
    }

    /**
     * @param float $KdvOran
     * @return \FurkanMeclis\SuratKargo\Data\KEkHizmet
     */
    public function setKdvOran($KdvOran)
    {
      $this->KdvOran = $KdvOran;
      return $this;
    }

}
