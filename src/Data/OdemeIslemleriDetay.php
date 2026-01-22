<?php

namespace FurkanMeclis\SuratKargo\Data;

class OdemeIslemleriDetay
{

    /**
     * @var string $FaturaBilgisi
     */
    protected $FaturaBilgisi = null;

    /**
     * @var string $TEFSeriNo
     */
    protected $TEFSeriNo = null;

    /**
     * @var string $TEFSiraNo
     */
    protected $TEFSiraNo = null;

    /**
     * @var string $TEFTarih
     */
    protected $TEFTarih = null;

    /**
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var string $AliciCariKodu
     */
    protected $AliciCariKodu = null;

    /**
     * @var string $AliciCariUnvan
     */
    protected $AliciCariUnvan = null;

    /**
     * @var string $TahsilatTutari
     */
    protected $TahsilatTutari = null;

    /**
     * @var string $FaturaBedeli
     */
    protected $FaturaBedeli = null;

    /**
     * @var string $TaksitSayisi
     */
    protected $TaksitSayisi = null;

    /**
     * @var string $TaksitNo
     */
    protected $TaksitNo = null;

    /**
     * @var string $VadeTarihi
     */
    protected $VadeTarihi = null;

    /**
     * @var string $TaksitTutari
     */
    protected $TaksitTutari = null;

    /**
     * @var string $KargoKesintiBedeli
     */
    protected $KargoKesintiBedeli = null;

    /**
     * @var string $KesilecekTutar
     */
    protected $KesilecekTutar = null;

    /**
     * @var string $GecmiseYonelikAlacak
     */
    protected $GecmiseYonelikAlacak = null;

    /**
     * @var string $OdenecekTutar
     */
    protected $OdenecekTutar = null;

    /**
     * @var string $OdemeTarihi
     */
    protected $OdemeTarihi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var string $TEFMusteriEvrakSeriNo
     */
    protected $TEFMusteriEvrakSeriNo = null;

    /**
     * @var string $TEFMusteriEvrakSiraNo
     */
    protected $TEFMusteriEvrakSiraNo = null;

    /**
     * @var string $IlkEvrakSeriNo
     */
    protected $IlkEvrakSeriNo = null;

    /**
     * @var string $IlkEvrakSiraNo
     */
    protected $IlkEvrakSiraNo = null;

    /**
     * @var string $OdemeTipi
     */
    protected $OdemeTipi = null;

    /**
     * @var string $BagliFaturaSeriNo
     */
    protected $BagliFaturaSeriNo = null;

    /**
     * @var string $BagliFaturaSiraNo
     */
    protected $BagliFaturaSiraNo = null;

    /**
     * @var string $KOTahsilat
     */
    protected $KOTahsilat = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getFaturaBilgisi()
    {
      return $this->FaturaBilgisi;
    }

    /**
     * @param string $FaturaBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setFaturaBilgisi($FaturaBilgisi)
    {
      $this->FaturaBilgisi = $FaturaBilgisi;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTEFSiraNo($TEFSiraNo)
    {
      $this->TEFSiraNo = $TEFSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFTarih()
    {
      return $this->TEFTarih;
    }

    /**
     * @param string $TEFTarih
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTEFTarih($TEFTarih)
    {
      $this->TEFTarih = $TEFTarih;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciCariKodu()
    {
      return $this->AliciCariKodu;
    }

    /**
     * @param string $AliciCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setAliciCariKodu($AliciCariKodu)
    {
      $this->AliciCariKodu = $AliciCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciCariUnvan()
    {
      return $this->AliciCariUnvan;
    }

    /**
     * @param string $AliciCariUnvan
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setAliciCariUnvan($AliciCariUnvan)
    {
      $this->AliciCariUnvan = $AliciCariUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getTahsilatTutari()
    {
      return $this->TahsilatTutari;
    }

    /**
     * @param string $TahsilatTutari
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTahsilatTutari($TahsilatTutari)
    {
      $this->TahsilatTutari = $TahsilatTutari;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaBedeli()
    {
      return $this->FaturaBedeli;
    }

    /**
     * @param string $FaturaBedeli
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setFaturaBedeli($FaturaBedeli)
    {
      $this->FaturaBedeli = $FaturaBedeli;
      return $this;
    }

    /**
     * @return string
     */
    public function getTaksitSayisi()
    {
      return $this->TaksitSayisi;
    }

    /**
     * @param string $TaksitSayisi
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTaksitSayisi($TaksitSayisi)
    {
      $this->TaksitSayisi = $TaksitSayisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTaksitNo()
    {
      return $this->TaksitNo;
    }

    /**
     * @param string $TaksitNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTaksitNo($TaksitNo)
    {
      $this->TaksitNo = $TaksitNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getVadeTarihi()
    {
      return $this->VadeTarihi;
    }

    /**
     * @param string $VadeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setVadeTarihi($VadeTarihi)
    {
      $this->VadeTarihi = $VadeTarihi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTaksitTutari()
    {
      return $this->TaksitTutari;
    }

    /**
     * @param string $TaksitTutari
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTaksitTutari($TaksitTutari)
    {
      $this->TaksitTutari = $TaksitTutari;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoKesintiBedeli()
    {
      return $this->KargoKesintiBedeli;
    }

    /**
     * @param string $KargoKesintiBedeli
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setKargoKesintiBedeli($KargoKesintiBedeli)
    {
      $this->KargoKesintiBedeli = $KargoKesintiBedeli;
      return $this;
    }

    /**
     * @return string
     */
    public function getKesilecekTutar()
    {
      return $this->KesilecekTutar;
    }

    /**
     * @param string $KesilecekTutar
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setKesilecekTutar($KesilecekTutar)
    {
      $this->KesilecekTutar = $KesilecekTutar;
      return $this;
    }

    /**
     * @return string
     */
    public function getGecmiseYonelikAlacak()
    {
      return $this->GecmiseYonelikAlacak;
    }

    /**
     * @param string $GecmiseYonelikAlacak
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setGecmiseYonelikAlacak($GecmiseYonelikAlacak)
    {
      $this->GecmiseYonelikAlacak = $GecmiseYonelikAlacak;
      return $this;
    }

    /**
     * @return string
     */
    public function getOdenecekTutar()
    {
      return $this->OdenecekTutar;
    }

    /**
     * @param string $OdenecekTutar
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setOdenecekTutar($OdenecekTutar)
    {
      $this->OdenecekTutar = $OdenecekTutar;
      return $this;
    }

    /**
     * @return string
     */
    public function getOdemeTarihi()
    {
      return $this->OdemeTarihi;
    }

    /**
     * @param string $OdemeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setOdemeTarihi($OdemeTarihi)
    {
      $this->OdemeTarihi = $OdemeTarihi;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFMusteriEvrakSeriNo()
    {
      return $this->TEFMusteriEvrakSeriNo;
    }

    /**
     * @param string $TEFMusteriEvrakSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTEFMusteriEvrakSeriNo($TEFMusteriEvrakSeriNo)
    {
      $this->TEFMusteriEvrakSeriNo = $TEFMusteriEvrakSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFMusteriEvrakSiraNo()
    {
      return $this->TEFMusteriEvrakSiraNo;
    }

    /**
     * @param string $TEFMusteriEvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setTEFMusteriEvrakSiraNo($TEFMusteriEvrakSiraNo)
    {
      $this->TEFMusteriEvrakSiraNo = $TEFMusteriEvrakSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlkEvrakSeriNo()
    {
      return $this->IlkEvrakSeriNo;
    }

    /**
     * @param string $IlkEvrakSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setIlkEvrakSeriNo($IlkEvrakSeriNo)
    {
      $this->IlkEvrakSeriNo = $IlkEvrakSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlkEvrakSiraNo()
    {
      return $this->IlkEvrakSiraNo;
    }

    /**
     * @param string $IlkEvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setIlkEvrakSiraNo($IlkEvrakSiraNo)
    {
      $this->IlkEvrakSiraNo = $IlkEvrakSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getOdemeTipi()
    {
      return $this->OdemeTipi;
    }

    /**
     * @param string $OdemeTipi
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setOdemeTipi($OdemeTipi)
    {
      $this->OdemeTipi = $OdemeTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getBagliFaturaSeriNo()
    {
      return $this->BagliFaturaSeriNo;
    }

    /**
     * @param string $BagliFaturaSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setBagliFaturaSeriNo($BagliFaturaSeriNo)
    {
      $this->BagliFaturaSeriNo = $BagliFaturaSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getBagliFaturaSiraNo()
    {
      return $this->BagliFaturaSiraNo;
    }

    /**
     * @param string $BagliFaturaSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setBagliFaturaSiraNo($BagliFaturaSiraNo)
    {
      $this->BagliFaturaSiraNo = $BagliFaturaSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getKOTahsilat()
    {
      return $this->KOTahsilat;
    }

    /**
     * @param string $KOTahsilat
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleriDetay
     */
    public function setKOTahsilat($KOTahsilat)
    {
      $this->KOTahsilat = $KOTahsilat;
      return $this;
    }

}
