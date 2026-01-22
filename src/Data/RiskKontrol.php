<?php

namespace FurkanMeclis\SuratKargo\Data;

class RiskKontrol extends SerendipEntity
{

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var RiskDovizTipi $RiskTakipDovizi
     */
    protected $RiskTakipDovizi = null;

    /**
     * @var float $CekCarpani
     */
    protected $CekCarpani = null;

    /**
     * @var float $SenetCarpani
     */
    protected $SenetCarpani = null;

    /**
     * @var float $SiparisCarpani
     */
    protected $SiparisCarpani = null;

    /**
     * @var float $BorcRiskLimiti
     */
    protected $BorcRiskLimiti = null;

    /**
     * @var float $AlacakRiskLimiti
     */
    protected $AlacakRiskLimiti = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param RiskDovizTipi $RiskTakipDovizi
     * @param float $CekCarpani
     * @param float $SenetCarpani
     * @param float $SiparisCarpani
     * @param float $BorcRiskLimiti
     * @param float $AlacakRiskLimiti
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $RiskTakipDovizi, $CekCarpani, $SenetCarpani, $SiparisCarpani, $BorcRiskLimiti, $AlacakRiskLimiti)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->RiskTakipDovizi = $RiskTakipDovizi;
      $this->CekCarpani = $CekCarpani;
      $this->SenetCarpani = $SenetCarpani;
      $this->SiparisCarpani = $SiparisCarpani;
      $this->BorcRiskLimiti = $BorcRiskLimiti;
      $this->AlacakRiskLimiti = $AlacakRiskLimiti;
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
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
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
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return RiskDovizTipi
     */
    public function getRiskTakipDovizi()
    {
      return $this->RiskTakipDovizi;
    }

    /**
     * @param RiskDovizTipi $RiskTakipDovizi
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setRiskTakipDovizi($RiskTakipDovizi)
    {
      $this->RiskTakipDovizi = $RiskTakipDovizi;
      return $this;
    }

    /**
     * @return float
     */
    public function getCekCarpani()
    {
      return $this->CekCarpani;
    }

    /**
     * @param float $CekCarpani
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setCekCarpani($CekCarpani)
    {
      $this->CekCarpani = $CekCarpani;
      return $this;
    }

    /**
     * @return float
     */
    public function getSenetCarpani()
    {
      return $this->SenetCarpani;
    }

    /**
     * @param float $SenetCarpani
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setSenetCarpani($SenetCarpani)
    {
      $this->SenetCarpani = $SenetCarpani;
      return $this;
    }

    /**
     * @return float
     */
    public function getSiparisCarpani()
    {
      return $this->SiparisCarpani;
    }

    /**
     * @param float $SiparisCarpani
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setSiparisCarpani($SiparisCarpani)
    {
      $this->SiparisCarpani = $SiparisCarpani;
      return $this;
    }

    /**
     * @return float
     */
    public function getBorcRiskLimiti()
    {
      return $this->BorcRiskLimiti;
    }

    /**
     * @param float $BorcRiskLimiti
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setBorcRiskLimiti($BorcRiskLimiti)
    {
      $this->BorcRiskLimiti = $BorcRiskLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getAlacakRiskLimiti()
    {
      return $this->AlacakRiskLimiti;
    }

    /**
     * @param float $AlacakRiskLimiti
     * @return \FurkanMeclis\SuratKargo\Data\RiskKontrol
     */
    public function setAlacakRiskLimiti($AlacakRiskLimiti)
    {
      $this->AlacakRiskLimiti = $AlacakRiskLimiti;
      return $this;
    }

}
