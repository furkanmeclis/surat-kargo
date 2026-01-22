<?php

namespace FurkanMeclis\SuratKargo\Data;

class DovizTuru extends Tanim
{

    /**
     * @var UlkePointer $Ulkesi
     */
    protected $Ulkesi = null;

    /**
     * @var string $ParaBirimi
     */
    protected $ParaBirimi = null;

    /**
     * @var string $AltParaBirimi
     */
    protected $AltParaBirimi = null;

    /**
     * @var string $KisaAdi
     */
    protected $KisaAdi = null;

    /**
     * @var string $KisaAltParaBirimiAdi
     */
    protected $KisaAltParaBirimiAdi = null;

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
     * @return UlkePointer
     */
    public function getUlkesi()
    {
      return $this->Ulkesi;
    }

    /**
     * @param UlkePointer $Ulkesi
     * @return \FurkanMeclis\SuratKargo\Data\DovizTuru
     */
    public function setUlkesi($Ulkesi)
    {
      $this->Ulkesi = $Ulkesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getParaBirimi()
    {
      return $this->ParaBirimi;
    }

    /**
     * @param string $ParaBirimi
     * @return \FurkanMeclis\SuratKargo\Data\DovizTuru
     */
    public function setParaBirimi($ParaBirimi)
    {
      $this->ParaBirimi = $ParaBirimi;
      return $this;
    }

    /**
     * @return string
     */
    public function getAltParaBirimi()
    {
      return $this->AltParaBirimi;
    }

    /**
     * @param string $AltParaBirimi
     * @return \FurkanMeclis\SuratKargo\Data\DovizTuru
     */
    public function setAltParaBirimi($AltParaBirimi)
    {
      $this->AltParaBirimi = $AltParaBirimi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKisaAdi()
    {
      return $this->KisaAdi;
    }

    /**
     * @param string $KisaAdi
     * @return \FurkanMeclis\SuratKargo\Data\DovizTuru
     */
    public function setKisaAdi($KisaAdi)
    {
      $this->KisaAdi = $KisaAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKisaAltParaBirimiAdi()
    {
      return $this->KisaAltParaBirimiAdi;
    }

    /**
     * @param string $KisaAltParaBirimiAdi
     * @return \FurkanMeclis\SuratKargo\Data\DovizTuru
     */
    public function setKisaAltParaBirimiAdi($KisaAltParaBirimiAdi)
    {
      $this->KisaAltParaBirimiAdi = $KisaAltParaBirimiAdi;
      return $this;
    }

}
