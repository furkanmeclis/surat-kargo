<?php

namespace FurkanMeclis\SuratKargo\Data;

class HesapGrubuTanimi extends SerendipEntity
{

    /**
     * @var int $SiraNo
     */
    protected $SiraNo = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var HesapGrubuTanimiPointer $UstGrup
     */
    protected $UstGrup = null;

    /**
     * @var HesapTuruPointer $Turu
     */
    protected $Turu = null;

    /**
     * @var string $KisaKodu
     */
    protected $KisaKodu = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $SiraNo
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $SiraNo)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->SiraNo = $SiraNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubuTanimi
     */
    public function setSiraNo($SiraNo)
    {
      $this->SiraNo = $SiraNo;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubuTanimi
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getUstGrup()
    {
      return $this->UstGrup;
    }

    /**
     * @param HesapGrubuTanimiPointer $UstGrup
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubuTanimi
     */
    public function setUstGrup($UstGrup)
    {
      $this->UstGrup = $UstGrup;
      return $this;
    }

    /**
     * @return HesapTuruPointer
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param HesapTuruPointer $Turu
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubuTanimi
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKisaKodu()
    {
      return $this->KisaKodu;
    }

    /**
     * @param string $KisaKodu
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubuTanimi
     */
    public function setKisaKodu($KisaKodu)
    {
      $this->KisaKodu = $KisaKodu;
      return $this;
    }

}
