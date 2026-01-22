<?php

namespace FurkanMeclis\SuratKargo\Data;

class KCariSozlesmeAnalizRaporu extends Entity
{

    /**
     * @var KCariPointer $Cari
     */
    protected $Cari = null;

    /**
     * @var KFaturaPointer $Fatura
     */
    protected $Fatura = null;

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var KSozlesmePointer $Sozlesme
     */
    protected $Sozlesme = null;

    /**
     * @var TESFATFiyatTip $TEFFiyatTipi
     */
    protected $TEFFiyatTipi = null;

    /**
     * @var float $IndirimOrani
     */
    protected $IndirimOrani = null;

    /**
     * @var float $ArtisOrani
     */
    protected $ArtisOrani = null;

    /**
     * @var float $BasDesi
     */
    protected $BasDesi = null;

    /**
     * @var float $BitDesi
     */
    protected $BitDesi = null;

    /**
     * @var KBirimPointer $Birim
     */
    protected $Birim = null;

    /**
     * @var float $BirimFiyat
     */
    protected $BirimFiyat = null;

    /**
     * @var int $Adet
     */
    protected $Adet = null;

    /**
     * @var float $ToplamFiyat
     */
    protected $ToplamFiyat = null;

    /**
     * @var KMesafeDerecePointer $MesafeDerece
     */
    protected $MesafeDerece = null;

    /**
     * @var KAracTuru $TasimaSekli
     */
    protected $TasimaSekli = null;

    /**
     * @var KEkHizmetPointer $Ekhizmet
     */
    protected $Ekhizmet = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param TESFATFiyatTip $TEFFiyatTipi
     * @param float $IndirimOrani
     * @param float $ArtisOrani
     * @param float $BasDesi
     * @param float $BitDesi
     * @param float $BirimFiyat
     * @param int $Adet
     * @param float $ToplamFiyat
     * @param KAracTuru $TasimaSekli
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TEFFiyatTipi, $IndirimOrani, $ArtisOrani, $BasDesi, $BitDesi, $BirimFiyat, $Adet, $ToplamFiyat, $TasimaSekli)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TEFFiyatTipi = $TEFFiyatTipi;
      $this->IndirimOrani = $IndirimOrani;
      $this->ArtisOrani = $ArtisOrani;
      $this->BasDesi = $BasDesi;
      $this->BitDesi = $BitDesi;
      $this->BirimFiyat = $BirimFiyat;
      $this->Adet = $Adet;
      $this->ToplamFiyat = $ToplamFiyat;
      $this->TasimaSekli = $TasimaSekli;
    }

    /**
     * @return KCariPointer
     */
    public function getCari()
    {
      return $this->Cari;
    }

    /**
     * @param KCariPointer $Cari
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setCari($Cari)
    {
      $this->Cari = $Cari;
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
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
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
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getSozlesme()
    {
      return $this->Sozlesme;
    }

    /**
     * @param KSozlesmePointer $Sozlesme
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setSozlesme($Sozlesme)
    {
      $this->Sozlesme = $Sozlesme;
      return $this;
    }

    /**
     * @return TESFATFiyatTip
     */
    public function getTEFFiyatTipi()
    {
      return $this->TEFFiyatTipi;
    }

    /**
     * @param TESFATFiyatTip $TEFFiyatTipi
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setTEFFiyatTipi($TEFFiyatTipi)
    {
      $this->TEFFiyatTipi = $TEFFiyatTipi;
      return $this;
    }

    /**
     * @return float
     */
    public function getIndirimOrani()
    {
      return $this->IndirimOrani;
    }

    /**
     * @param float $IndirimOrani
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setIndirimOrani($IndirimOrani)
    {
      $this->IndirimOrani = $IndirimOrani;
      return $this;
    }

    /**
     * @return float
     */
    public function getArtisOrani()
    {
      return $this->ArtisOrani;
    }

    /**
     * @param float $ArtisOrani
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setArtisOrani($ArtisOrani)
    {
      $this->ArtisOrani = $ArtisOrani;
      return $this;
    }

    /**
     * @return float
     */
    public function getBasDesi()
    {
      return $this->BasDesi;
    }

    /**
     * @param float $BasDesi
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setBasDesi($BasDesi)
    {
      $this->BasDesi = $BasDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getBitDesi()
    {
      return $this->BitDesi;
    }

    /**
     * @param float $BitDesi
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setBitDesi($BitDesi)
    {
      $this->BitDesi = $BitDesi;
      return $this;
    }

    /**
     * @return KBirimPointer
     */
    public function getBirim()
    {
      return $this->Birim;
    }

    /**
     * @param KBirimPointer $Birim
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setBirim($Birim)
    {
      $this->Birim = $Birim;
      return $this;
    }

    /**
     * @return float
     */
    public function getBirimFiyat()
    {
      return $this->BirimFiyat;
    }

    /**
     * @param float $BirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setBirimFiyat($BirimFiyat)
    {
      $this->BirimFiyat = $BirimFiyat;
      return $this;
    }

    /**
     * @return int
     */
    public function getAdet()
    {
      return $this->Adet;
    }

    /**
     * @param int $Adet
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setAdet($Adet)
    {
      $this->Adet = $Adet;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamFiyat()
    {
      return $this->ToplamFiyat;
    }

    /**
     * @param float $ToplamFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setToplamFiyat($ToplamFiyat)
    {
      $this->ToplamFiyat = $ToplamFiyat;
      return $this;
    }

    /**
     * @return KMesafeDerecePointer
     */
    public function getMesafeDerece()
    {
      return $this->MesafeDerece;
    }

    /**
     * @param KMesafeDerecePointer $MesafeDerece
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setMesafeDerece($MesafeDerece)
    {
      $this->MesafeDerece = $MesafeDerece;
      return $this;
    }

    /**
     * @return KAracTuru
     */
    public function getTasimaSekli()
    {
      return $this->TasimaSekli;
    }

    /**
     * @param KAracTuru $TasimaSekli
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setTasimaSekli($TasimaSekli)
    {
      $this->TasimaSekli = $TasimaSekli;
      return $this;
    }

    /**
     * @return KEkHizmetPointer
     */
    public function getEkhizmet()
    {
      return $this->Ekhizmet;
    }

    /**
     * @param KEkHizmetPointer $Ekhizmet
     * @return \FurkanMeclis\SuratKargo\Data\KCariSozlesmeAnalizRaporu
     */
    public function setEkhizmet($Ekhizmet)
    {
      $this->Ekhizmet = $Ekhizmet;
      return $this;
    }

}
