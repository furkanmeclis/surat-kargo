<?php

namespace FurkanMeclis\SuratKargo\Data;

class KFaturaTesellumEkHizmet extends Entity
{

    /**
     * @var KEkHizmetPointer $EkHizmet
     */
    protected $EkHizmet = null;

    /**
     * @var DovizliTutar $Fiyat
     */
    protected $Fiyat = null;

    /**
     * @var DovizliTutar $YFLFiyat
     */
    protected $YFLFiyat = null;

    /**
     * @var float $KDVOrani
     */
    protected $KDVOrani = null;

    /**
     * @var DovizliTutar $KDVTutari
     */
    protected $KDVTutari = null;

    /**
     * @var DovizliTutar $YFLKDVTutari
     */
    protected $YFLKDVTutari = null;

    /**
     * @var KFaturaPointer $Fatura
     */
    protected $Fatura = null;

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var string $FiyatHesaplamaAciklamasi
     */
    protected $FiyatHesaplamaAciklamasi = null;

    /**
     * @var float $ArtisOranTutari
     */
    protected $ArtisOranTutari = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $KDVOrani
     * @param float $ArtisOranTutari
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $KDVOrani, $ArtisOranTutari)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->KDVOrani = $KDVOrani;
      $this->ArtisOranTutari = $ArtisOranTutari;
    }

    /**
     * @return KEkHizmetPointer
     */
    public function getEkHizmet()
    {
      return $this->EkHizmet;
    }

    /**
     * @param KEkHizmetPointer $EkHizmet
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setEkHizmet($EkHizmet)
    {
      $this->EkHizmet = $EkHizmet;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getFiyat()
    {
      return $this->Fiyat;
    }

    /**
     * @param DovizliTutar $Fiyat
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setFiyat($Fiyat)
    {
      $this->Fiyat = $Fiyat;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLFiyat()
    {
      return $this->YFLFiyat;
    }

    /**
     * @param DovizliTutar $YFLFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setYFLFiyat($YFLFiyat)
    {
      $this->YFLFiyat = $YFLFiyat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setKDVOrani($KDVOrani)
    {
      $this->KDVOrani = $KDVOrani;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getKDVTutari()
    {
      return $this->KDVTutari;
    }

    /**
     * @param DovizliTutar $KDVTutari
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setKDVTutari($KDVTutari)
    {
      $this->KDVTutari = $KDVTutari;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLKDVTutari()
    {
      return $this->YFLKDVTutari;
    }

    /**
     * @param DovizliTutar $YFLKDVTutari
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setYFLKDVTutari($YFLKDVTutari)
    {
      $this->YFLKDVTutari = $YFLKDVTutari;
      return $this;
    }

    /**
     * @return KFaturaPointer
     */
    public function getFatura()
    {
      return $this->Fatura;
    }

    /**
     * @param KFaturaPointer $Fatura
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setFatura($Fatura)
    {
      $this->Fatura = $Fatura;
      return $this;
    }

    /**
     * @return KTesellumPointer
     */
    public function getTesellum()
    {
      return $this->Tesellum;
    }

    /**
     * @param KTesellumPointer $Tesellum
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return string
     */
    public function getFiyatHesaplamaAciklamasi()
    {
      return $this->FiyatHesaplamaAciklamasi;
    }

    /**
     * @param string $FiyatHesaplamaAciklamasi
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setFiyatHesaplamaAciklamasi($FiyatHesaplamaAciklamasi)
    {
      $this->FiyatHesaplamaAciklamasi = $FiyatHesaplamaAciklamasi;
      return $this;
    }

    /**
     * @return float
     */
    public function getArtisOranTutari()
    {
      return $this->ArtisOranTutari;
    }

    /**
     * @param float $ArtisOranTutari
     * @return \FurkanMeclis\SuratKargo\Data\KFaturaTesellumEkHizmet
     */
    public function setArtisOranTutari($ArtisOranTutari)
    {
      $this->ArtisOranTutari = $ArtisOranTutari;
      return $this;
    }

}
