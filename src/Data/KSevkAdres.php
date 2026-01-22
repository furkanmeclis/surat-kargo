<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSevkAdres extends Entity
{

    /**
     * @var KAdresPointer $Adresi
     */
    protected $Adresi = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var SevkAdresTip $Tipi
     */
    protected $Tipi = null;

    /**
     * @var KCariPointer $Carisi
     */
    protected $Carisi = null;

    /**
     * @var KSubePointer $DagitimSube
     */
    protected $DagitimSube = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param SevkAdresTip $Tipi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tipi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Tipi = $Tipi;
    }

    /**
     * @return KAdresPointer
     */
    public function getAdresi()
    {
      return $this->Adresi;
    }

    /**
     * @param KAdresPointer $Adresi
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdres
     */
    public function setAdresi($Adresi)
    {
      $this->Adresi = $Adresi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdres
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdres
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return SevkAdresTip
     */
    public function getTipi()
    {
      return $this->Tipi;
    }

    /**
     * @param SevkAdresTip $Tipi
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdres
     */
    public function setTipi($Tipi)
    {
      $this->Tipi = $Tipi;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getCarisi()
    {
      return $this->Carisi;
    }

    /**
     * @param KCariPointer $Carisi
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdres
     */
    public function setCarisi($Carisi)
    {
      $this->Carisi = $Carisi;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getDagitimSube()
    {
      return $this->DagitimSube;
    }

    /**
     * @param KSubePointer $DagitimSube
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdres
     */
    public function setDagitimSube($DagitimSube)
    {
      $this->DagitimSube = $DagitimSube;
      return $this;
    }

}
