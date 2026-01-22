<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAraciFirmaHareket extends ValueEntity
{

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @var KCariPointer $AraciFirma
     */
    protected $AraciFirma = null;

    /**
     * @var KCariPointer $AraciFirmaSube
     */
    protected $AraciFirmaSube = null;

    /**
     * @var DovizliTutar $ToplamTutar
     */
    protected $ToplamTutar = null;

    /**
     * @var float $KDVOrani
     */
    protected $KDVOrani = null;

    /**
     * @var DovizliTutar $KDVTutar
     */
    protected $KDVTutar = null;

    /**
     * @var \DateTime $Tarih
     */
    protected $Tarih = null;

    /**
     * @var KFaturaPointer $Faturasi
     */
    protected $Faturasi = null;

    /**
     * @param EntityReadState $ReadState
     * @param float $KDVOrani
     * @param \DateTime $Tarih
     */
    public function __construct($ReadState, $KDVOrani, \DateTime $Tarih)
    {
      parent::__construct($ReadState);
      $this->KDVOrani = $KDVOrani;
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->TakipNo;
    }

    /**
     * @param string $TakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getAraciFirma()
    {
      return $this->AraciFirma;
    }

    /**
     * @param KCariPointer $AraciFirma
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setAraciFirma($AraciFirma)
    {
      $this->AraciFirma = $AraciFirma;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getAraciFirmaSube()
    {
      return $this->AraciFirmaSube;
    }

    /**
     * @param KCariPointer $AraciFirmaSube
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setAraciFirmaSube($AraciFirmaSube)
    {
      $this->AraciFirmaSube = $AraciFirmaSube;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getToplamTutar()
    {
      return $this->ToplamTutar;
    }

    /**
     * @param DovizliTutar $ToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setToplamTutar($ToplamTutar)
    {
      $this->ToplamTutar = $ToplamTutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getKDVOrani()
    {
      return $this->KDVOrani;
    }

    /**
     * @param float $KDVOrani
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setKDVOrani($KDVOrani)
    {
      $this->KDVOrani = $KDVOrani;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getKDVTutar()
    {
      return $this->KDVTutar;
    }

    /**
     * @param DovizliTutar $KDVTutar
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setKDVTutar($KDVTutar)
    {
      $this->KDVTutar = $KDVTutar;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTarih()
    {
      if ($this->Tarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Tarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Tarih
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setTarih(\DateTime $Tarih)
    {
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KFaturaPointer
     */
    public function getFaturasi()
    {
      return $this->Faturasi;
    }

    /**
     * @param KFaturaPointer $Faturasi
     * @return \FurkanMeclis\SuratKargo\Data\KAraciFirmaHareket
     */
    public function setFaturasi($Faturasi)
    {
      $this->Faturasi = $Faturasi;
      return $this;
    }

}
