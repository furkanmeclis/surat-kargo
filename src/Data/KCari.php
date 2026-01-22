<?php

namespace FurkanMeclis\SuratKargo\Data;

class KCari extends Entity
{

    /**
     * @var string $Unvan
     */
    protected $Unvan = null;

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $FaturaUnvan
     */
    protected $FaturaUnvan = null;

    /**
     * @var string $FaturaAdresSatir1
     */
    protected $FaturaAdresSatir1 = null;

    /**
     * @var string $FaturaAdresSatir2
     */
    protected $FaturaAdresSatir2 = null;

    /**
     * @var KAdresPointer $Adresi
     */
    protected $Adresi = null;

    /**
     * @var CariHesapTuru $Turu
     */
    protected $Turu = null;

    /**
     * @var CariHesapTipi $HesapTipi
     */
    protected $HesapTipi = null;

    /**
     * @var CariOzellik $Ozellik1
     */
    protected $Ozellik1 = null;

    /**
     * @var boolean $IsUstCari
     */
    protected $IsUstCari = null;

    /**
     * @var KCariPointer $UstCari
     */
    protected $UstCari = null;

    /**
     * @var KCariPointer $TeslimEdenYetkili
     */
    protected $TeslimEdenYetkili = null;

    /**
     * @var KCariPointer $TeslimAlanYetkili
     */
    protected $TeslimAlanYetkili = null;

    /**
     * @var string $VergiDaire
     */
    protected $VergiDaire = null;

    /**
     * @var string $VergiNo
     */
    protected $VergiNo = null;

    /**
     * @var string $YetkiliKisi
     */
    protected $YetkiliKisi = null;

    /**
     * @var CariHesapDurum $Durumu
     */
    protected $Durumu = null;

    /**
     * @var int $SP_CariObjId
     */
    protected $SP_CariObjId = null;

    /**
     * @var int $SP_MuhasebeKoduObjId
     */
    protected $SP_MuhasebeKoduObjId = null;

    /**
     * @var int $SP_CariMuhasebeHesapSablonuObjId
     */
    protected $SP_CariMuhasebeHesapSablonuObjId = null;

    /**
     * @var string $CepTel
     */
    protected $CepTel = null;

    /**
     * @var string $EkargoCeptel
     */
    protected $EkargoCeptel = null;

    /**
     * @var string $IsTel
     */
    protected $IsTel = null;

    /**
     * @var string $EvTel
     */
    protected $EvTel = null;

    /**
     * @var string $EkargoSmsTel
     */
    protected $EkargoSmsTel = null;

    /**
     * @var string $KrediKartiNo
     */
    protected $KrediKartiNo = null;

    /**
     * @var string $KrediKartiCVV
     */
    protected $KrediKartiCVV = null;

    /**
     * @var string $KrediKartiBanka
     */
    protected $KrediKartiBanka = null;

    /**
     * @var string $KrediKartiSKTar
     */
    protected $KrediKartiSKTar = null;

    /**
     * @var string $KrediKartiSahibi
     */
    protected $KrediKartiSahibi = null;

    /**
     * @var string $KrediKartiTip
     */
    protected $KrediKartiTip = null;

    /**
     * @var string $WebUserName
     */
    protected $WebUserName = null;

    /**
     * @var string $WebPassword
     */
    protected $WebPassword = null;

    /**
     * @var string $EkargoWebPassword
     */
    protected $EkargoWebPassword = null;

    /**
     * @var boolean $WebPasswordReset
     */
    protected $WebPasswordReset = null;

    /**
     * @var string $GGPassword
     */
    protected $GGPassword = null;

    /**
     * @var boolean $isTCCitizen
     */
    protected $isTCCitizen = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var KCariOzellik $Ozellik2
     */
    protected $Ozellik2 = null;

    /**
     * @var int $SP_OdemePlani
     */
    protected $SP_OdemePlani = null;

    /**
     * @var int $OdemeGun
     */
    protected $OdemeGun = null;

    /**
     * @var int $OdemeTip
     */
    protected $OdemeTip = null;

    /**
     * @var string $EmailTeslimat
     */
    protected $EmailTeslimat = null;

    /**
     * @var KSubePointer $DagitimSubesi
     */
    protected $DagitimSubesi = null;

    /**
     * @var PazarlamaciDurumu $PazarlamaciDurumu
     */
    protected $PazarlamaciDurumu = null;

    /**
     * @var KLookupTablePointer $Sektor
     */
    protected $Sektor = null;

    /**
     * @var KLookupTablePointer $SegmentKodu
     */
    protected $SegmentKodu = null;

    /**
     * @var KPersonelPointer $Zimmetli
     */
    protected $Zimmetli = null;

    /**
     * @var string $SiparisEkraniKullanilsin
     */
    protected $SiparisEkraniKullanilsin = null;

    /**
     * @var boolean $IsWebSatisiVar
     */
    protected $IsWebSatisiVar = null;

    /**
     * @var boolean $IsGitGel
     */
    protected $IsGitGel = null;

    /**
     * @var boolean $IsIadeOnayVerilsin
     */
    protected $IsIadeOnayVerilsin = null;

    /**
     * @var KCariPointer $Rapor_UstCari
     */
    protected $Rapor_UstCari = null;

    /**
     * @var boolean $IsKapidanTahsilat
     */
    protected $IsKapidanTahsilat = null;

    /**
     * @var int $TeslimatSubeObjId
     */
    protected $TeslimatSubeObjId = null;

    /**
     * @var string $WebServisSifre
     */
    protected $WebServisSifre = null;

    /**
     * @var int $GelenWebCariObjId
     */
    protected $GelenWebCariObjId = null;

    /**
     * @var boolean $IsCariSozlesmeRaporu
     */
    protected $IsCariSozlesmeRaporu = null;

    /**
     * @var KVergiDairesiPointer $VergiDairesi
     */
    protected $VergiDairesi = null;

    /**
     * @var string $EvrakKaydetmekIcinYetkiliSubeler
     */
    protected $EvrakKaydetmekIcinYetkiliSubeler = null;

    /**
     * @var boolean $EKargoSmsleGirisOlsunYeni
     */
    protected $EKargoSmsleGirisOlsunYeni = null;

    /**
     * @var boolean $IlceKontroluOlmasin
     */
    protected $IlceKontroluOlmasin = null;

    /**
     * @var string $Uyruk
     */
    protected $Uyruk = null;

    /**
     * @var boolean $IsPazaryeriMusterisi
     */
    protected $IsPazaryeriMusterisi = null;

    /**
     * @var string $YetkiliKisiAdi
     */
    protected $YetkiliKisiAdi = null;

    /**
     * @var string $YetkiliKisiSoyadi
     */
    protected $YetkiliKisiSoyadi = null;

    /**
     * @var string $YetkiliKisiTcNo
     */
    protected $YetkiliKisiTcNo = null;

    /**
     * @var boolean $Yabancimi
     */
    protected $Yabancimi = null;

    /**
     * @var KIslemPeriodu $HesapKapamaDonemi
     */
    protected $HesapKapamaDonemi = null;

    /**
     * @var KGunler $HesapKapamaGunu
     */
    protected $HesapKapamaGunu = null;

    /**
     * @var int $HesapBlokToleransGunSayisi
     */
    protected $HesapBlokToleransGunSayisi = null;

    /**
     * @var float $HesapKapamaBakiye
     */
    protected $HesapKapamaBakiye = null;

    /**
     * @var float $HesapKapamaMinOdemeTutar
     */
    protected $HesapKapamaMinOdemeTutar = null;

    /**
     * @var float $UAEvrakLimiti
     */
    protected $UAEvrakLimiti = null;

    /**
     * @var float $UAAliciCariHesapKapamaLimiti
     */
    protected $UAAliciCariHesapKapamaLimiti = null;

    /**
     * @var float $UAGonderenCariLimiti
     */
    protected $UAGonderenCariLimiti = null;

    /**
     * @var float $UAGonderiKarsiBakiyeToplami
     */
    protected $UAGonderiKarsiBakiyeToplami = null;

    /**
     * @var boolean $IsBlocked
     */
    protected $IsBlocked = null;

    /**
     * @var ArrayOfKCariMail $CariMailleri
     */
    protected $CariMailleri = null;

    /**
     * @var ArrayOfLong $AltSektor
     */
    protected $AltSektor = null;

    /**
     * @var boolean $IsCariKilitli
     */
    protected $IsCariKilitli = null;

    /**
     * @var string $SmsUnvani
     */
    protected $SmsUnvani = null;

    /**
     * @var boolean $IsTicariZimmet
     */
    protected $IsTicariZimmet = null;

    /**
     * @var boolean $IsCepTelZorunlu
     */
    protected $IsCepTelZorunlu = null;

    /**
     * @var int $DogumYili
     */
    protected $DogumYili = null;

    /**
     * @var string $MusteriNo
     */
    protected $MusteriNo = null;

    /**
     * @var string $BayiNo
     */
    protected $BayiNo = null;

    /**
     * @var EFaturaCariHesabi $EFaturaCariHesabi
     */
    protected $EFaturaCariHesabi = null;

    /**
     * @var string $PostaKodu
     */
    protected $PostaKodu = null;

    /**
     * @var base64Binary $Resim
     */
    protected $Resim = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param CariHesapTuru $Turu
     * @param CariHesapTipi $HesapTipi
     * @param CariOzellik $Ozellik1
     * @param boolean $IsUstCari
     * @param CariHesapDurum $Durumu
     * @param int $SP_CariObjId
     * @param int $SP_MuhasebeKoduObjId
     * @param int $SP_CariMuhasebeHesapSablonuObjId
     * @param boolean $WebPasswordReset
     * @param boolean $isTCCitizen
     * @param KCariOzellik $Ozellik2
     * @param int $SP_OdemePlani
     * @param int $OdemeGun
     * @param int $OdemeTip
     * @param PazarlamaciDurumu $PazarlamaciDurumu
     * @param boolean $IsWebSatisiVar
     * @param boolean $IsGitGel
     * @param boolean $IsIadeOnayVerilsin
     * @param boolean $IsKapidanTahsilat
     * @param int $TeslimatSubeObjId
     * @param int $GelenWebCariObjId
     * @param boolean $IsCariSozlesmeRaporu
     * @param boolean $EKargoSmsleGirisOlsunYeni
     * @param boolean $IlceKontroluOlmasin
     * @param boolean $IsPazaryeriMusterisi
     * @param boolean $Yabancimi
     * @param KIslemPeriodu $HesapKapamaDonemi
     * @param KGunler $HesapKapamaGunu
     * @param int $HesapBlokToleransGunSayisi
     * @param float $HesapKapamaBakiye
     * @param float $HesapKapamaMinOdemeTutar
     * @param float $UAEvrakLimiti
     * @param float $UAAliciCariHesapKapamaLimiti
     * @param float $UAGonderenCariLimiti
     * @param float $UAGonderiKarsiBakiyeToplami
     * @param boolean $IsBlocked
     * @param boolean $IsCariKilitli
     * @param boolean $IsTicariZimmet
     * @param boolean $IsCepTelZorunlu
     * @param int $DogumYili
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Turu, $HesapTipi, $Ozellik1, $IsUstCari, $Durumu, $SP_CariObjId, $SP_MuhasebeKoduObjId, $SP_CariMuhasebeHesapSablonuObjId, $WebPasswordReset, $isTCCitizen, $Ozellik2, $SP_OdemePlani, $OdemeGun, $OdemeTip, $PazarlamaciDurumu, $IsWebSatisiVar, $IsGitGel, $IsIadeOnayVerilsin, $IsKapidanTahsilat, $TeslimatSubeObjId, $GelenWebCariObjId, $IsCariSozlesmeRaporu, $EKargoSmsleGirisOlsunYeni, $IlceKontroluOlmasin, $IsPazaryeriMusterisi, $Yabancimi, $HesapKapamaDonemi, $HesapKapamaGunu, $HesapBlokToleransGunSayisi, $HesapKapamaBakiye, $HesapKapamaMinOdemeTutar, $UAEvrakLimiti, $UAAliciCariHesapKapamaLimiti, $UAGonderenCariLimiti, $UAGonderiKarsiBakiyeToplami, $IsBlocked, $IsCariKilitli, $IsTicariZimmet, $IsCepTelZorunlu, $DogumYili)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Turu = $Turu;
      $this->HesapTipi = $HesapTipi;
      $this->Ozellik1 = $Ozellik1;
      $this->IsUstCari = $IsUstCari;
      $this->Durumu = $Durumu;
      $this->SP_CariObjId = $SP_CariObjId;
      $this->SP_MuhasebeKoduObjId = $SP_MuhasebeKoduObjId;
      $this->SP_CariMuhasebeHesapSablonuObjId = $SP_CariMuhasebeHesapSablonuObjId;
      $this->WebPasswordReset = $WebPasswordReset;
      $this->isTCCitizen = $isTCCitizen;
      $this->Ozellik2 = $Ozellik2;
      $this->SP_OdemePlani = $SP_OdemePlani;
      $this->OdemeGun = $OdemeGun;
      $this->OdemeTip = $OdemeTip;
      $this->PazarlamaciDurumu = $PazarlamaciDurumu;
      $this->IsWebSatisiVar = $IsWebSatisiVar;
      $this->IsGitGel = $IsGitGel;
      $this->IsIadeOnayVerilsin = $IsIadeOnayVerilsin;
      $this->IsKapidanTahsilat = $IsKapidanTahsilat;
      $this->TeslimatSubeObjId = $TeslimatSubeObjId;
      $this->GelenWebCariObjId = $GelenWebCariObjId;
      $this->IsCariSozlesmeRaporu = $IsCariSozlesmeRaporu;
      $this->EKargoSmsleGirisOlsunYeni = $EKargoSmsleGirisOlsunYeni;
      $this->IlceKontroluOlmasin = $IlceKontroluOlmasin;
      $this->IsPazaryeriMusterisi = $IsPazaryeriMusterisi;
      $this->Yabancimi = $Yabancimi;
      $this->HesapKapamaDonemi = $HesapKapamaDonemi;
      $this->HesapKapamaGunu = $HesapKapamaGunu;
      $this->HesapBlokToleransGunSayisi = $HesapBlokToleransGunSayisi;
      $this->HesapKapamaBakiye = $HesapKapamaBakiye;
      $this->HesapKapamaMinOdemeTutar = $HesapKapamaMinOdemeTutar;
      $this->UAEvrakLimiti = $UAEvrakLimiti;
      $this->UAAliciCariHesapKapamaLimiti = $UAAliciCariHesapKapamaLimiti;
      $this->UAGonderenCariLimiti = $UAGonderenCariLimiti;
      $this->UAGonderiKarsiBakiyeToplami = $UAGonderiKarsiBakiyeToplami;
      $this->IsBlocked = $IsBlocked;
      $this->IsCariKilitli = $IsCariKilitli;
      $this->IsTicariZimmet = $IsTicariZimmet;
      $this->IsCepTelZorunlu = $IsCepTelZorunlu;
      $this->DogumYili = $DogumYili;
    }

    /**
     * @return string
     */
    public function getUnvan()
    {
      return $this->Unvan;
    }

    /**
     * @param string $Unvan
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUnvan($Unvan)
    {
      $this->Unvan = $Unvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaUnvan()
    {
      return $this->FaturaUnvan;
    }

    /**
     * @param string $FaturaUnvan
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setFaturaUnvan($FaturaUnvan)
    {
      $this->FaturaUnvan = $FaturaUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaAdresSatir1()
    {
      return $this->FaturaAdresSatir1;
    }

    /**
     * @param string $FaturaAdresSatir1
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setFaturaAdresSatir1($FaturaAdresSatir1)
    {
      $this->FaturaAdresSatir1 = $FaturaAdresSatir1;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaAdresSatir2()
    {
      return $this->FaturaAdresSatir2;
    }

    /**
     * @param string $FaturaAdresSatir2
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setFaturaAdresSatir2($FaturaAdresSatir2)
    {
      $this->FaturaAdresSatir2 = $FaturaAdresSatir2;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setAdresi($Adresi)
    {
      $this->Adresi = $Adresi;
      return $this;
    }

    /**
     * @return CariHesapTuru
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param CariHesapTuru $Turu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return CariHesapTipi
     */
    public function getHesapTipi()
    {
      return $this->HesapTipi;
    }

    /**
     * @param CariHesapTipi $HesapTipi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setHesapTipi($HesapTipi)
    {
      $this->HesapTipi = $HesapTipi;
      return $this;
    }

    /**
     * @return CariOzellik
     */
    public function getOzellik1()
    {
      return $this->Ozellik1;
    }

    /**
     * @param CariOzellik $Ozellik1
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setOzellik1($Ozellik1)
    {
      $this->Ozellik1 = $Ozellik1;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUstCari()
    {
      return $this->IsUstCari;
    }

    /**
     * @param boolean $IsUstCari
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsUstCari($IsUstCari)
    {
      $this->IsUstCari = $IsUstCari;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getUstCari()
    {
      return $this->UstCari;
    }

    /**
     * @param KCariPointer $UstCari
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUstCari($UstCari)
    {
      $this->UstCari = $UstCari;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTeslimEdenYetkili()
    {
      return $this->TeslimEdenYetkili;
    }

    /**
     * @param KCariPointer $TeslimEdenYetkili
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setTeslimEdenYetkili($TeslimEdenYetkili)
    {
      $this->TeslimEdenYetkili = $TeslimEdenYetkili;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTeslimAlanYetkili()
    {
      return $this->TeslimAlanYetkili;
    }

    /**
     * @param KCariPointer $TeslimAlanYetkili
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setTeslimAlanYetkili($TeslimAlanYetkili)
    {
      $this->TeslimAlanYetkili = $TeslimAlanYetkili;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiDaire()
    {
      return $this->VergiDaire;
    }

    /**
     * @param string $VergiDaire
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setVergiDaire($VergiDaire)
    {
      $this->VergiDaire = $VergiDaire;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiNo()
    {
      return $this->VergiNo;
    }

    /**
     * @param string $VergiNo
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setVergiNo($VergiNo)
    {
      $this->VergiNo = $VergiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getYetkiliKisi()
    {
      return $this->YetkiliKisi;
    }

    /**
     * @param string $YetkiliKisi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setYetkiliKisi($YetkiliKisi)
    {
      $this->YetkiliKisi = $YetkiliKisi;
      return $this;
    }

    /**
     * @return CariHesapDurum
     */
    public function getDurumu()
    {
      return $this->Durumu;
    }

    /**
     * @param CariHesapDurum $Durumu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setDurumu($Durumu)
    {
      $this->Durumu = $Durumu;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_CariObjId()
    {
      return $this->SP_CariObjId;
    }

    /**
     * @param int $SP_CariObjId
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSP_CariObjId($SP_CariObjId)
    {
      $this->SP_CariObjId = $SP_CariObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_MuhasebeKoduObjId()
    {
      return $this->SP_MuhasebeKoduObjId;
    }

    /**
     * @param int $SP_MuhasebeKoduObjId
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSP_MuhasebeKoduObjId($SP_MuhasebeKoduObjId)
    {
      $this->SP_MuhasebeKoduObjId = $SP_MuhasebeKoduObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_CariMuhasebeHesapSablonuObjId()
    {
      return $this->SP_CariMuhasebeHesapSablonuObjId;
    }

    /**
     * @param int $SP_CariMuhasebeHesapSablonuObjId
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSP_CariMuhasebeHesapSablonuObjId($SP_CariMuhasebeHesapSablonuObjId)
    {
      $this->SP_CariMuhasebeHesapSablonuObjId = $SP_CariMuhasebeHesapSablonuObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getCepTel()
    {
      return $this->CepTel;
    }

    /**
     * @param string $CepTel
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setCepTel($CepTel)
    {
      $this->CepTel = $CepTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getEkargoCeptel()
    {
      return $this->EkargoCeptel;
    }

    /**
     * @param string $EkargoCeptel
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEkargoCeptel($EkargoCeptel)
    {
      $this->EkargoCeptel = $EkargoCeptel;
      return $this;
    }

    /**
     * @return string
     */
    public function getIsTel()
    {
      return $this->IsTel;
    }

    /**
     * @param string $IsTel
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsTel($IsTel)
    {
      $this->IsTel = $IsTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvTel()
    {
      return $this->EvTel;
    }

    /**
     * @param string $EvTel
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEvTel($EvTel)
    {
      $this->EvTel = $EvTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getEkargoSmsTel()
    {
      return $this->EkargoSmsTel;
    }

    /**
     * @param string $EkargoSmsTel
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEkargoSmsTel($EkargoSmsTel)
    {
      $this->EkargoSmsTel = $EkargoSmsTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getKrediKartiNo()
    {
      return $this->KrediKartiNo;
    }

    /**
     * @param string $KrediKartiNo
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKrediKartiNo($KrediKartiNo)
    {
      $this->KrediKartiNo = $KrediKartiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getKrediKartiCVV()
    {
      return $this->KrediKartiCVV;
    }

    /**
     * @param string $KrediKartiCVV
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKrediKartiCVV($KrediKartiCVV)
    {
      $this->KrediKartiCVV = $KrediKartiCVV;
      return $this;
    }

    /**
     * @return string
     */
    public function getKrediKartiBanka()
    {
      return $this->KrediKartiBanka;
    }

    /**
     * @param string $KrediKartiBanka
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKrediKartiBanka($KrediKartiBanka)
    {
      $this->KrediKartiBanka = $KrediKartiBanka;
      return $this;
    }

    /**
     * @return string
     */
    public function getKrediKartiSKTar()
    {
      return $this->KrediKartiSKTar;
    }

    /**
     * @param string $KrediKartiSKTar
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKrediKartiSKTar($KrediKartiSKTar)
    {
      $this->KrediKartiSKTar = $KrediKartiSKTar;
      return $this;
    }

    /**
     * @return string
     */
    public function getKrediKartiSahibi()
    {
      return $this->KrediKartiSahibi;
    }

    /**
     * @param string $KrediKartiSahibi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKrediKartiSahibi($KrediKartiSahibi)
    {
      $this->KrediKartiSahibi = $KrediKartiSahibi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKrediKartiTip()
    {
      return $this->KrediKartiTip;
    }

    /**
     * @param string $KrediKartiTip
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setKrediKartiTip($KrediKartiTip)
    {
      $this->KrediKartiTip = $KrediKartiTip;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebUserName()
    {
      return $this->WebUserName;
    }

    /**
     * @param string $WebUserName
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setWebUserName($WebUserName)
    {
      $this->WebUserName = $WebUserName;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebPassword()
    {
      return $this->WebPassword;
    }

    /**
     * @param string $WebPassword
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return string
     */
    public function getEkargoWebPassword()
    {
      return $this->EkargoWebPassword;
    }

    /**
     * @param string $EkargoWebPassword
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEkargoWebPassword($EkargoWebPassword)
    {
      $this->EkargoWebPassword = $EkargoWebPassword;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getWebPasswordReset()
    {
      return $this->WebPasswordReset;
    }

    /**
     * @param boolean $WebPasswordReset
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setWebPasswordReset($WebPasswordReset)
    {
      $this->WebPasswordReset = $WebPasswordReset;
      return $this;
    }

    /**
     * @return string
     */
    public function getGGPassword()
    {
      return $this->GGPassword;
    }

    /**
     * @param string $GGPassword
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setGGPassword($GGPassword)
    {
      $this->GGPassword = $GGPassword;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTCCitizen()
    {
      return $this->isTCCitizen;
    }

    /**
     * @param boolean $isTCCitizen
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsTCCitizen($isTCCitizen)
    {
      $this->isTCCitizen = $isTCCitizen;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSube()
    {
      return $this->Sube;
    }

    /**
     * @param KSubePointer $Sube
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return KCariOzellik
     */
    public function getOzellik2()
    {
      return $this->Ozellik2;
    }

    /**
     * @param KCariOzellik $Ozellik2
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setOzellik2($Ozellik2)
    {
      $this->Ozellik2 = $Ozellik2;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_OdemePlani()
    {
      return $this->SP_OdemePlani;
    }

    /**
     * @param int $SP_OdemePlani
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSP_OdemePlani($SP_OdemePlani)
    {
      $this->SP_OdemePlani = $SP_OdemePlani;
      return $this;
    }

    /**
     * @return int
     */
    public function getOdemeGun()
    {
      return $this->OdemeGun;
    }

    /**
     * @param int $OdemeGun
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setOdemeGun($OdemeGun)
    {
      $this->OdemeGun = $OdemeGun;
      return $this;
    }

    /**
     * @return int
     */
    public function getOdemeTip()
    {
      return $this->OdemeTip;
    }

    /**
     * @param int $OdemeTip
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setOdemeTip($OdemeTip)
    {
      $this->OdemeTip = $OdemeTip;
      return $this;
    }

    /**
     * @return string
     */
    public function getEmailTeslimat()
    {
      return $this->EmailTeslimat;
    }

    /**
     * @param string $EmailTeslimat
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEmailTeslimat($EmailTeslimat)
    {
      $this->EmailTeslimat = $EmailTeslimat;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getDagitimSubesi()
    {
      return $this->DagitimSubesi;
    }

    /**
     * @param KSubePointer $DagitimSubesi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setDagitimSubesi($DagitimSubesi)
    {
      $this->DagitimSubesi = $DagitimSubesi;
      return $this;
    }

    /**
     * @return PazarlamaciDurumu
     */
    public function getPazarlamaciDurumu()
    {
      return $this->PazarlamaciDurumu;
    }

    /**
     * @param PazarlamaciDurumu $PazarlamaciDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setPazarlamaciDurumu($PazarlamaciDurumu)
    {
      $this->PazarlamaciDurumu = $PazarlamaciDurumu;
      return $this;
    }

    /**
     * @return KLookupTablePointer
     */
    public function getSektor()
    {
      return $this->Sektor;
    }

    /**
     * @param KLookupTablePointer $Sektor
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSektor($Sektor)
    {
      $this->Sektor = $Sektor;
      return $this;
    }

    /**
     * @return KLookupTablePointer
     */
    public function getSegmentKodu()
    {
      return $this->SegmentKodu;
    }

    /**
     * @param KLookupTablePointer $SegmentKodu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSegmentKodu($SegmentKodu)
    {
      $this->SegmentKodu = $SegmentKodu;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getZimmetli()
    {
      return $this->Zimmetli;
    }

    /**
     * @param KPersonelPointer $Zimmetli
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setZimmetli($Zimmetli)
    {
      $this->Zimmetli = $Zimmetli;
      return $this;
    }

    /**
     * @return string
     */
    public function getSiparisEkraniKullanilsin()
    {
      return $this->SiparisEkraniKullanilsin;
    }

    /**
     * @param string $SiparisEkraniKullanilsin
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSiparisEkraniKullanilsin($SiparisEkraniKullanilsin)
    {
      $this->SiparisEkraniKullanilsin = $SiparisEkraniKullanilsin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsWebSatisiVar()
    {
      return $this->IsWebSatisiVar;
    }

    /**
     * @param boolean $IsWebSatisiVar
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsWebSatisiVar($IsWebSatisiVar)
    {
      $this->IsWebSatisiVar = $IsWebSatisiVar;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsGitGel()
    {
      return $this->IsGitGel;
    }

    /**
     * @param boolean $IsGitGel
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsGitGel($IsGitGel)
    {
      $this->IsGitGel = $IsGitGel;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsIadeOnayVerilsin()
    {
      return $this->IsIadeOnayVerilsin;
    }

    /**
     * @param boolean $IsIadeOnayVerilsin
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsIadeOnayVerilsin($IsIadeOnayVerilsin)
    {
      $this->IsIadeOnayVerilsin = $IsIadeOnayVerilsin;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getRapor_UstCari()
    {
      return $this->Rapor_UstCari;
    }

    /**
     * @param KCariPointer $Rapor_UstCari
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setRapor_UstCari($Rapor_UstCari)
    {
      $this->Rapor_UstCari = $Rapor_UstCari;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKapidanTahsilat()
    {
      return $this->IsKapidanTahsilat;
    }

    /**
     * @param boolean $IsKapidanTahsilat
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsKapidanTahsilat($IsKapidanTahsilat)
    {
      $this->IsKapidanTahsilat = $IsKapidanTahsilat;
      return $this;
    }

    /**
     * @return int
     */
    public function getTeslimatSubeObjId()
    {
      return $this->TeslimatSubeObjId;
    }

    /**
     * @param int $TeslimatSubeObjId
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setTeslimatSubeObjId($TeslimatSubeObjId)
    {
      $this->TeslimatSubeObjId = $TeslimatSubeObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebServisSifre()
    {
      return $this->WebServisSifre;
    }

    /**
     * @param string $WebServisSifre
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setWebServisSifre($WebServisSifre)
    {
      $this->WebServisSifre = $WebServisSifre;
      return $this;
    }

    /**
     * @return int
     */
    public function getGelenWebCariObjId()
    {
      return $this->GelenWebCariObjId;
    }

    /**
     * @param int $GelenWebCariObjId
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setGelenWebCariObjId($GelenWebCariObjId)
    {
      $this->GelenWebCariObjId = $GelenWebCariObjId;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsCariSozlesmeRaporu()
    {
      return $this->IsCariSozlesmeRaporu;
    }

    /**
     * @param boolean $IsCariSozlesmeRaporu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsCariSozlesmeRaporu($IsCariSozlesmeRaporu)
    {
      $this->IsCariSozlesmeRaporu = $IsCariSozlesmeRaporu;
      return $this;
    }

    /**
     * @return KVergiDairesiPointer
     */
    public function getVergiDairesi()
    {
      return $this->VergiDairesi;
    }

    /**
     * @param KVergiDairesiPointer $VergiDairesi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setVergiDairesi($VergiDairesi)
    {
      $this->VergiDairesi = $VergiDairesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKaydetmekIcinYetkiliSubeler()
    {
      return $this->EvrakKaydetmekIcinYetkiliSubeler;
    }

    /**
     * @param string $EvrakKaydetmekIcinYetkiliSubeler
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEvrakKaydetmekIcinYetkiliSubeler($EvrakKaydetmekIcinYetkiliSubeler)
    {
      $this->EvrakKaydetmekIcinYetkiliSubeler = $EvrakKaydetmekIcinYetkiliSubeler;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEKargoSmsleGirisOlsunYeni()
    {
      return $this->EKargoSmsleGirisOlsunYeni;
    }

    /**
     * @param boolean $EKargoSmsleGirisOlsunYeni
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEKargoSmsleGirisOlsunYeni($EKargoSmsleGirisOlsunYeni)
    {
      $this->EKargoSmsleGirisOlsunYeni = $EKargoSmsleGirisOlsunYeni;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIlceKontroluOlmasin()
    {
      return $this->IlceKontroluOlmasin;
    }

    /**
     * @param boolean $IlceKontroluOlmasin
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIlceKontroluOlmasin($IlceKontroluOlmasin)
    {
      $this->IlceKontroluOlmasin = $IlceKontroluOlmasin;
      return $this;
    }

    /**
     * @return string
     */
    public function getUyruk()
    {
      return $this->Uyruk;
    }

    /**
     * @param string $Uyruk
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUyruk($Uyruk)
    {
      $this->Uyruk = $Uyruk;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsPazaryeriMusterisi()
    {
      return $this->IsPazaryeriMusterisi;
    }

    /**
     * @param boolean $IsPazaryeriMusterisi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsPazaryeriMusterisi($IsPazaryeriMusterisi)
    {
      $this->IsPazaryeriMusterisi = $IsPazaryeriMusterisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getYetkiliKisiAdi()
    {
      return $this->YetkiliKisiAdi;
    }

    /**
     * @param string $YetkiliKisiAdi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setYetkiliKisiAdi($YetkiliKisiAdi)
    {
      $this->YetkiliKisiAdi = $YetkiliKisiAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getYetkiliKisiSoyadi()
    {
      return $this->YetkiliKisiSoyadi;
    }

    /**
     * @param string $YetkiliKisiSoyadi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setYetkiliKisiSoyadi($YetkiliKisiSoyadi)
    {
      $this->YetkiliKisiSoyadi = $YetkiliKisiSoyadi;
      return $this;
    }

    /**
     * @return string
     */
    public function getYetkiliKisiTcNo()
    {
      return $this->YetkiliKisiTcNo;
    }

    /**
     * @param string $YetkiliKisiTcNo
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setYetkiliKisiTcNo($YetkiliKisiTcNo)
    {
      $this->YetkiliKisiTcNo = $YetkiliKisiTcNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getYabancimi()
    {
      return $this->Yabancimi;
    }

    /**
     * @param boolean $Yabancimi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setYabancimi($Yabancimi)
    {
      $this->Yabancimi = $Yabancimi;
      return $this;
    }

    /**
     * @return KIslemPeriodu
     */
    public function getHesapKapamaDonemi()
    {
      return $this->HesapKapamaDonemi;
    }

    /**
     * @param KIslemPeriodu $HesapKapamaDonemi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setHesapKapamaDonemi($HesapKapamaDonemi)
    {
      $this->HesapKapamaDonemi = $HesapKapamaDonemi;
      return $this;
    }

    /**
     * @return KGunler
     */
    public function getHesapKapamaGunu()
    {
      return $this->HesapKapamaGunu;
    }

    /**
     * @param KGunler $HesapKapamaGunu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setHesapKapamaGunu($HesapKapamaGunu)
    {
      $this->HesapKapamaGunu = $HesapKapamaGunu;
      return $this;
    }

    /**
     * @return int
     */
    public function getHesapBlokToleransGunSayisi()
    {
      return $this->HesapBlokToleransGunSayisi;
    }

    /**
     * @param int $HesapBlokToleransGunSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setHesapBlokToleransGunSayisi($HesapBlokToleransGunSayisi)
    {
      $this->HesapBlokToleransGunSayisi = $HesapBlokToleransGunSayisi;
      return $this;
    }

    /**
     * @return float
     */
    public function getHesapKapamaBakiye()
    {
      return $this->HesapKapamaBakiye;
    }

    /**
     * @param float $HesapKapamaBakiye
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setHesapKapamaBakiye($HesapKapamaBakiye)
    {
      $this->HesapKapamaBakiye = $HesapKapamaBakiye;
      return $this;
    }

    /**
     * @return float
     */
    public function getHesapKapamaMinOdemeTutar()
    {
      return $this->HesapKapamaMinOdemeTutar;
    }

    /**
     * @param float $HesapKapamaMinOdemeTutar
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setHesapKapamaMinOdemeTutar($HesapKapamaMinOdemeTutar)
    {
      $this->HesapKapamaMinOdemeTutar = $HesapKapamaMinOdemeTutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getUAEvrakLimiti()
    {
      return $this->UAEvrakLimiti;
    }

    /**
     * @param float $UAEvrakLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUAEvrakLimiti($UAEvrakLimiti)
    {
      $this->UAEvrakLimiti = $UAEvrakLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getUAAliciCariHesapKapamaLimiti()
    {
      return $this->UAAliciCariHesapKapamaLimiti;
    }

    /**
     * @param float $UAAliciCariHesapKapamaLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUAAliciCariHesapKapamaLimiti($UAAliciCariHesapKapamaLimiti)
    {
      $this->UAAliciCariHesapKapamaLimiti = $UAAliciCariHesapKapamaLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getUAGonderenCariLimiti()
    {
      return $this->UAGonderenCariLimiti;
    }

    /**
     * @param float $UAGonderenCariLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUAGonderenCariLimiti($UAGonderenCariLimiti)
    {
      $this->UAGonderenCariLimiti = $UAGonderenCariLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getUAGonderiKarsiBakiyeToplami()
    {
      return $this->UAGonderiKarsiBakiyeToplami;
    }

    /**
     * @param float $UAGonderiKarsiBakiyeToplami
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setUAGonderiKarsiBakiyeToplami($UAGonderiKarsiBakiyeToplami)
    {
      $this->UAGonderiKarsiBakiyeToplami = $UAGonderiKarsiBakiyeToplami;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsBlocked()
    {
      return $this->IsBlocked;
    }

    /**
     * @param boolean $IsBlocked
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsBlocked($IsBlocked)
    {
      $this->IsBlocked = $IsBlocked;
      return $this;
    }

    /**
     * @return ArrayOfKCariMail
     */
    public function getCariMailleri()
    {
      return $this->CariMailleri;
    }

    /**
     * @param ArrayOfKCariMail $CariMailleri
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setCariMailleri($CariMailleri)
    {
      $this->CariMailleri = $CariMailleri;
      return $this;
    }

    /**
     * @return ArrayOfLong
     */
    public function getAltSektor()
    {
      return $this->AltSektor;
    }

    /**
     * @param ArrayOfLong $AltSektor
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setAltSektor($AltSektor)
    {
      $this->AltSektor = $AltSektor;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsCariKilitli()
    {
      return $this->IsCariKilitli;
    }

    /**
     * @param boolean $IsCariKilitli
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsCariKilitli($IsCariKilitli)
    {
      $this->IsCariKilitli = $IsCariKilitli;
      return $this;
    }

    /**
     * @return string
     */
    public function getSmsUnvani()
    {
      return $this->SmsUnvani;
    }

    /**
     * @param string $SmsUnvani
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setSmsUnvani($SmsUnvani)
    {
      $this->SmsUnvani = $SmsUnvani;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTicariZimmet()
    {
      return $this->IsTicariZimmet;
    }

    /**
     * @param boolean $IsTicariZimmet
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsTicariZimmet($IsTicariZimmet)
    {
      $this->IsTicariZimmet = $IsTicariZimmet;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsCepTelZorunlu()
    {
      return $this->IsCepTelZorunlu;
    }

    /**
     * @param boolean $IsCepTelZorunlu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setIsCepTelZorunlu($IsCepTelZorunlu)
    {
      $this->IsCepTelZorunlu = $IsCepTelZorunlu;
      return $this;
    }

    /**
     * @return int
     */
    public function getDogumYili()
    {
      return $this->DogumYili;
    }

    /**
     * @param int $DogumYili
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setDogumYili($DogumYili)
    {
      $this->DogumYili = $DogumYili;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriNo()
    {
      return $this->MusteriNo;
    }

    /**
     * @param string $MusteriNo
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setMusteriNo($MusteriNo)
    {
      $this->MusteriNo = $MusteriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getBayiNo()
    {
      return $this->BayiNo;
    }

    /**
     * @param string $BayiNo
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setBayiNo($BayiNo)
    {
      $this->BayiNo = $BayiNo;
      return $this;
    }

    /**
     * @return EFaturaCariHesabi
     */
    public function getEFaturaCariHesabi()
    {
      return $this->EFaturaCariHesabi;
    }

    /**
     * @param EFaturaCariHesabi $EFaturaCariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setEFaturaCariHesabi($EFaturaCariHesabi)
    {
      $this->EFaturaCariHesabi = $EFaturaCariHesabi;
      return $this;
    }

    /**
     * @return string
     */
    public function getPostaKodu()
    {
      return $this->PostaKodu;
    }

    /**
     * @param string $PostaKodu
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setPostaKodu($PostaKodu)
    {
      $this->PostaKodu = $PostaKodu;
      return $this;
    }

    /**
     * @return base64Binary
     */
    public function getResim()
    {
      return $this->Resim;
    }

    /**
     * @param base64Binary $Resim
     * @return \FurkanMeclis\SuratKargo\Data\KCari
     */
    public function setResim($Resim)
    {
      $this->Resim = $Resim;
      return $this;
    }

}
