<?php

namespace FurkanMeclis\SuratKargo\Data;

class BirimResponseModel
{

    /**
     * @var string $SubeKodu
     */
    protected $SubeKodu = null;

    /**
     * @var string $TEFSeriNo
     */
    protected $TEFSeriNo = null;

    /**
     * @var string $TEFSiraNo
     */
    protected $TEFSiraNo = null;

    /**
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var string $KargoTakipNo
     */
    protected $KargoTakipNo = null;

    /**
     * @var string $OdemeSekli
     */
    protected $OdemeSekli = null;

    /**
     * @var string $GonderenUnvan
     */
    protected $GonderenUnvan = null;

    /**
     * @var string $GonderenAdres
     */
    protected $GonderenAdres = null;

    /**
     * @var string $AliciUnvan
     */
    protected $AliciUnvan = null;

    /**
     * @var string $AliciAdres
     */
    protected $AliciAdres = null;

    /**
     * @var string $Adet
     */
    protected $Adet = null;

    /**
     * @var string $SonBulunduguYer
     */
    protected $SonBulunduguYer = null;

    /**
     * @var string $TeslimatDurum
     */
    protected $TeslimatDurum = null;

    /**
     * @var string $Durum
     */
    protected $Durum = null;

    /**
     * @var string $DevirDurum
     */
    protected $DevirDurum = null;

    /**
     * @var string $DevirSebebi
     */
    protected $DevirSebebi = null;

    /**
     * @var string $GonderenSubeAdi
     */
    protected $GonderenSubeAdi = null;

    /**
     * @var string $GonderenSubeTel
     */
    protected $GonderenSubeTel = null;

    /**
     * @var string $AliciSubeAdi
     */
    protected $AliciSubeAdi = null;

    /**
     * @var string $AliciSubeTel
     */
    protected $AliciSubeTel = null;

    /**
     * @var string $TeslimAlan
     */
    protected $TeslimAlan = null;

    /**
     * @var string $FaturaTarihi
     */
    protected $FaturaTarihi = null;

    /**
     * @var string $Desi
     */
    protected $Desi = null;

    /**
     * @var string $Kg
     */
    protected $Kg = null;

    /**
     * @var string $Tutar
     */
    protected $Tutar = null;

    /**
     * @var string $EvrakTur
     */
    protected $EvrakTur = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getSubeKodu()
    {
      return $this->SubeKodu;
    }

    /**
     * @param string $SubeKodu
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setSubeKodu($SubeKodu)
    {
      $this->SubeKodu = $SubeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFSeriNo()
    {
      return $this->TEFSeriNo;
    }

    /**
     * @param string $TEFSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setTEFSeriNo($TEFSeriNo)
    {
      $this->TEFSeriNo = $TEFSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFSiraNo()
    {
      return $this->TEFSiraNo;
    }

    /**
     * @param string $TEFSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setTEFSiraNo($TEFSiraNo)
    {
      $this->TEFSiraNo = $TEFSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebSiparisKodu()
    {
      return $this->WebSiparisKodu;
    }

    /**
     * @param string $WebSiparisKodu
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoTakipNo()
    {
      return $this->KargoTakipNo;
    }

    /**
     * @param string $KargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setKargoTakipNo($KargoTakipNo)
    {
      $this->KargoTakipNo = $KargoTakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getOdemeSekli()
    {
      return $this->OdemeSekli;
    }

    /**
     * @param string $OdemeSekli
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setOdemeSekli($OdemeSekli)
    {
      $this->OdemeSekli = $OdemeSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenUnvan()
    {
      return $this->GonderenUnvan;
    }

    /**
     * @param string $GonderenUnvan
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setGonderenUnvan($GonderenUnvan)
    {
      $this->GonderenUnvan = $GonderenUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenAdres()
    {
      return $this->GonderenAdres;
    }

    /**
     * @param string $GonderenAdres
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setGonderenAdres($GonderenAdres)
    {
      $this->GonderenAdres = $GonderenAdres;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciUnvan()
    {
      return $this->AliciUnvan;
    }

    /**
     * @param string $AliciUnvan
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setAliciUnvan($AliciUnvan)
    {
      $this->AliciUnvan = $AliciUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciAdres()
    {
      return $this->AliciAdres;
    }

    /**
     * @param string $AliciAdres
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setAliciAdres($AliciAdres)
    {
      $this->AliciAdres = $AliciAdres;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdet()
    {
      return $this->Adet;
    }

    /**
     * @param string $Adet
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setAdet($Adet)
    {
      $this->Adet = $Adet;
      return $this;
    }

    /**
     * @return string
     */
    public function getSonBulunduguYer()
    {
      return $this->SonBulunduguYer;
    }

    /**
     * @param string $SonBulunduguYer
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setSonBulunduguYer($SonBulunduguYer)
    {
      $this->SonBulunduguYer = $SonBulunduguYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimatDurum()
    {
      return $this->TeslimatDurum;
    }

    /**
     * @param string $TeslimatDurum
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setTeslimatDurum($TeslimatDurum)
    {
      $this->TeslimatDurum = $TeslimatDurum;
      return $this;
    }

    /**
     * @return string
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param string $Durum
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return string
     */
    public function getDevirDurum()
    {
      return $this->DevirDurum;
    }

    /**
     * @param string $DevirDurum
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setDevirDurum($DevirDurum)
    {
      $this->DevirDurum = $DevirDurum;
      return $this;
    }

    /**
     * @return string
     */
    public function getDevirSebebi()
    {
      return $this->DevirSebebi;
    }

    /**
     * @param string $DevirSebebi
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setDevirSebebi($DevirSebebi)
    {
      $this->DevirSebebi = $DevirSebebi;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenSubeAdi()
    {
      return $this->GonderenSubeAdi;
    }

    /**
     * @param string $GonderenSubeAdi
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setGonderenSubeAdi($GonderenSubeAdi)
    {
      $this->GonderenSubeAdi = $GonderenSubeAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenSubeTel()
    {
      return $this->GonderenSubeTel;
    }

    /**
     * @param string $GonderenSubeTel
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setGonderenSubeTel($GonderenSubeTel)
    {
      $this->GonderenSubeTel = $GonderenSubeTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciSubeAdi()
    {
      return $this->AliciSubeAdi;
    }

    /**
     * @param string $AliciSubeAdi
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setAliciSubeAdi($AliciSubeAdi)
    {
      $this->AliciSubeAdi = $AliciSubeAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciSubeTel()
    {
      return $this->AliciSubeTel;
    }

    /**
     * @param string $AliciSubeTel
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setAliciSubeTel($AliciSubeTel)
    {
      $this->AliciSubeTel = $AliciSubeTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimAlan()
    {
      return $this->TeslimAlan;
    }

    /**
     * @param string $TeslimAlan
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setTeslimAlan($TeslimAlan)
    {
      $this->TeslimAlan = $TeslimAlan;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaTarihi()
    {
      return $this->FaturaTarihi;
    }

    /**
     * @param string $FaturaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setFaturaTarihi($FaturaTarihi)
    {
      $this->FaturaTarihi = $FaturaTarihi;
      return $this;
    }

    /**
     * @return string
     */
    public function getDesi()
    {
      return $this->Desi;
    }

    /**
     * @param string $Desi
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setDesi($Desi)
    {
      $this->Desi = $Desi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKg()
    {
      return $this->Kg;
    }

    /**
     * @param string $Kg
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setKg($Kg)
    {
      $this->Kg = $Kg;
      return $this;
    }

    /**
     * @return string
     */
    public function getTutar()
    {
      return $this->Tutar;
    }

    /**
     * @param string $Tutar
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setTutar($Tutar)
    {
      $this->Tutar = $Tutar;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakTur()
    {
      return $this->EvrakTur;
    }

    /**
     * @param string $EvrakTur
     * @return \FurkanMeclis\SuratKargo\Data\BirimResponseModel
     */
    public function setEvrakTur($EvrakTur)
    {
      $this->EvrakTur = $EvrakTur;
      return $this;
    }

}
