<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSozlesme extends Entity
{

    /**
     * @var KHizmetPointer $Hizmeti
     */
    protected $Hizmeti = null;

    /**
     * @var KCariPointer $Carisi
     */
    protected $Carisi = null;

    /**
     * @var \DateTime $TeklifTar
     */
    protected $TeklifTar = null;

    /**
     * @var \DateTime $TeklifGecerliTar
     */
    protected $TeklifGecerliTar = null;

    /**
     * @var \DateTime $SozlesmeTar
     */
    protected $SozlesmeTar = null;

    /**
     * @var \DateTime $SozlesmeGecerliTar
     */
    protected $SozlesmeGecerliTar = null;

    /**
     * @var KSozlesmeDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var SozlesmeTip $Tipi
     */
    protected $Tipi = null;

    /**
     * @var float $CiroTahmin
     */
    protected $CiroTahmin = null;

    /**
     * @var float $Tutar
     */
    protected $Tutar = null;

    /**
     * @var float $DesiTahmin
     */
    protected $DesiTahmin = null;

    /**
     * @var float $OdemeSuresi
     */
    protected $OdemeSuresi = null;

    /**
     * @var float $IndirimOran
     */
    protected $IndirimOran = null;

    /**
     * @var float $ArtisOran
     */
    protected $ArtisOran = null;

    /**
     * @var float $KiadeOran
     */
    protected $KiadeOran = null;

    /**
     * @var KSozlesmePointer $Revizyonu
     */
    protected $Revizyonu = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var KSozlesmePointer $SozlesmeRef
     */
    protected $SozlesmeRef = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $RedNeden
     */
    protected $RedNeden = null;

    /**
     * @var KProjePointer $Proje
     */
    protected $Proje = null;

    /**
     * @var int $SP_OdemePlani
     */
    protected $SP_OdemePlani = null;

    /**
     * @var SozlesmeKullanilacakBelge $BelgeTip
     */
    protected $BelgeTip = null;

    /**
     * @var KSubePointer $TahsilatSube
     */
    protected $TahsilatSube = null;

    /**
     * @var KSubePointer $TesellumFaturalayacakSube
     */
    protected $TesellumFaturalayacakSube = null;

    /**
     * @var KCariPointer $OdemeCari
     */
    protected $OdemeCari = null;

    /**
     * @var DovizTuruPointer $IslemDoviz
     */
    protected $IslemDoviz = null;

    /**
     * @var float $KDVOran
     */
    protected $KDVOran = null;

    /**
     * @var float $YFLUAEvrakLimiti
     */
    protected $YFLUAEvrakLimiti = null;

    /**
     * @var float $YFLUAAliciCariLimiti
     */
    protected $YFLUAAliciCariLimiti = null;

    /**
     * @var float $YFLUAGonderenCariLimiti
     */
    protected $YFLUAGonderenCariLimiti = null;

    /**
     * @var boolean $IsUADaKullan
     */
    protected $IsUADaKullan = null;

    /**
     * @var boolean $IsUAvrakKabulEdiliyor
     */
    protected $IsUAvrakKabulEdiliyor = null;

    /**
     * @var KIslemPeriodu $TesellumFaturalamaDonemi
     */
    protected $TesellumFaturalamaDonemi = null;

    /**
     * @var float $Limit
     */
    protected $Limit = null;

    /**
     * @var KOdemePlani $OdemePlani
     */
    protected $OdemePlani = null;

    /**
     * @var KGunler $HaftaGun
     */
    protected $HaftaGun = null;

    /**
     * @var int $Aygun
     */
    protected $Aygun = null;

    /**
     * @var KOdemeTipi $OdemeTipi
     */
    protected $OdemeTipi = null;

    /**
     * @var int $CekVadesi
     */
    protected $CekVadesi = null;

    /**
     * @var float $CariBakiye
     */
    protected $CariBakiye = null;

    /**
     * @var \DateTime $LimitAsimTarihi
     */
    protected $LimitAsimTarihi = null;

    /**
     * @var int $MinimumOdemeTutarYuzdesi
     */
    protected $MinimumOdemeTutarYuzdesi = null;

    /**
     * @var float $MinumumOdemeTutari
     */
    protected $MinumumOdemeTutari = null;

    /**
     * @var IzinVerenBirim $RiskLimitiIzinVerenBirim
     */
    protected $RiskLimitiIzinVerenBirim = null;

    /**
     * @var IzinVerenBirim $OdemePlaniIzinVerenBirim
     */
    protected $OdemePlaniIzinVerenBirim = null;

    /**
     * @var int $EkOdemeGunu
     */
    protected $EkOdemeGunu = null;

    /**
     * @var int $EkLimitGunu
     */
    protected $EkLimitGunu = null;

    /**
     * @var \DateTime $IlkOdemeTarihi
     */
    protected $IlkOdemeTarihi = null;

    /**
     * @var \DateTime $SonOdemeTarihi
     */
    protected $SonOdemeTarihi = null;

    /**
     * @var \DateTime $ErtelenenLimitTarihi
     */
    protected $ErtelenenLimitTarihi = null;

    /**
     * @var \DateTime $ErtelenenOdemeTarihi
     */
    protected $ErtelenenOdemeTarihi = null;

    /**
     * @var boolean $IsOnOnay
     */
    protected $IsOnOnay = null;

    /**
     * @var \DateTime $SozlesmeGecerliBasTar
     */
    protected $SozlesmeGecerliBasTar = null;

    /**
     * @var float $TahsilatUcreti
     */
    protected $TahsilatUcreti = null;

    /**
     * @var int $KolibasiIndirimBasAdet
     */
    protected $KolibasiIndirimBasAdet = null;

    /**
     * @var float $KolibasiIndirimOrani
     */
    protected $KolibasiIndirimOrani = null;

    /**
     * @var float $KOLimit
     */
    protected $KOLimit = null;

    /**
     * @var float $KOBarajTutari
     */
    protected $KOBarajTutari = null;

    /**
     * @var float $KOBarajUstuOran
     */
    protected $KOBarajUstuOran = null;

    /**
     * @var KSozlesmeFiyatHesaplamaKriteri $FiyatHesaplamaKriteri
     */
    protected $FiyatHesaplamaKriteri = null;

    /**
     * @var int $KOPosCozumGunSayisi
     */
    protected $KOPosCozumGunSayisi = null;

    /**
     * @var int $NakitHesabaGecisGunSayisi
     */
    protected $NakitHesabaGecisGunSayisi = null;

    /**
     * @var SozlesmeArtisOrani $SozlesmeArtisOraniDurumu
     */
    protected $SozlesmeArtisOraniDurumu = null;

    /**
     * @var ArrayOfKSozlesmeBolge $SozlesmeBolgeleri
     */
    protected $SozlesmeBolgeleri = null;

    /**
     * @var boolean $TesellumTutariGorunmesin
     */
    protected $TesellumTutariGorunmesin = null;

    /**
     * @var float $ErkenOdemeYuzdesi
     */
    protected $ErkenOdemeYuzdesi = null;

    /**
     * @var KOAHEkHizmetDurumu $KOAHEkHizmetDurumu
     */
    protected $KOAHEkHizmetDurumu = null;

    /**
     * @var boolean $IsGittiGidiyorCarisi
     */
    protected $IsGittiGidiyorCarisi = null;

    /**
     * @var CariFisiPointer $CekirdekCarisi
     */
    protected $CekirdekCarisi = null;

    /**
     * @var float $GittiGidiyorVirmanTutari
     */
    protected $GittiGidiyorVirmanTutari = null;

    /**
     * @var SozlesmeKaynagi $SozlesmeKaynagi
     */
    protected $SozlesmeKaynagi = null;

    /**
     * @var int $OdemeGunu
     */
    protected $OdemeGunu = null;

    /**
     * @var boolean $IsTurkiyeGeneliGecerliOlsun
     */
    protected $IsTurkiyeGeneliGecerliOlsun = null;

    /**
     * @var KYurtDisiFirmaTanimlamaPointer $Firma
     */
    protected $Firma = null;

    /**
     * @var KCariMailPointer $SozlesmeMailleri
     */
    protected $SozlesmeMailleri = null;

    /**
     * @var boolean $IsEphHesaplansin
     */
    protected $IsEphHesaplansin = null;

    /**
     * @var boolean $UcretsizSmsKullansin
     */
    protected $UcretsizSmsKullansin = null;

    /**
     * @var boolean $Onaymi
     */
    protected $Onaymi = null;

    /**
     * @var boolean $KutuHizmetiKullanilmasin
     */
    protected $KutuHizmetiKullanilmasin = null;

    /**
     * @var boolean $FaturalayacakSubeDegismesin
     */
    protected $FaturalayacakSubeDegismesin = null;

    /**
     * @var boolean $SmsGonderme
     */
    protected $SmsGonderme = null;

    /**
     * @var string $SozlesmeEvraklari
     */
    protected $SozlesmeEvraklari = null;

    /**
     * @var ArrayOfKEkHizmet $SozlesmeyeDahilOlanGitGelEkHizmetleri
     */
    protected $SozlesmeyeDahilOlanGitGelEkHizmetleri = null;

    /**
     * @var boolean $HizmetKDVsiKullan
     */
    protected $HizmetKDVsiKullan = null;

    /**
     * @var int $TahsilatVadesi
     */
    protected $TahsilatVadesi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $TeklifTar
     * @param \DateTime $TeklifGecerliTar
     * @param \DateTime $SozlesmeTar
     * @param \DateTime $SozlesmeGecerliTar
     * @param KSozlesmeDurum $Durum
     * @param SozlesmeTip $Tipi
     * @param float $CiroTahmin
     * @param float $Tutar
     * @param float $DesiTahmin
     * @param float $OdemeSuresi
     * @param float $IndirimOran
     * @param float $ArtisOran
     * @param float $KiadeOran
     * @param int $SP_OdemePlani
     * @param SozlesmeKullanilacakBelge $BelgeTip
     * @param float $KDVOran
     * @param float $YFLUAEvrakLimiti
     * @param float $YFLUAAliciCariLimiti
     * @param float $YFLUAGonderenCariLimiti
     * @param boolean $IsUADaKullan
     * @param boolean $IsUAvrakKabulEdiliyor
     * @param KIslemPeriodu $TesellumFaturalamaDonemi
     * @param float $Limit
     * @param KOdemePlani $OdemePlani
     * @param KGunler $HaftaGun
     * @param int $Aygun
     * @param KOdemeTipi $OdemeTipi
     * @param int $CekVadesi
     * @param float $CariBakiye
     * @param \DateTime $LimitAsimTarihi
     * @param int $MinimumOdemeTutarYuzdesi
     * @param float $MinumumOdemeTutari
     * @param IzinVerenBirim $RiskLimitiIzinVerenBirim
     * @param IzinVerenBirim $OdemePlaniIzinVerenBirim
     * @param int $EkOdemeGunu
     * @param int $EkLimitGunu
     * @param \DateTime $IlkOdemeTarihi
     * @param \DateTime $SonOdemeTarihi
     * @param \DateTime $ErtelenenLimitTarihi
     * @param \DateTime $ErtelenenOdemeTarihi
     * @param boolean $IsOnOnay
     * @param \DateTime $SozlesmeGecerliBasTar
     * @param float $TahsilatUcreti
     * @param int $KolibasiIndirimBasAdet
     * @param float $KolibasiIndirimOrani
     * @param float $KOLimit
     * @param float $KOBarajTutari
     * @param float $KOBarajUstuOran
     * @param KSozlesmeFiyatHesaplamaKriteri $FiyatHesaplamaKriteri
     * @param int $KOPosCozumGunSayisi
     * @param int $NakitHesabaGecisGunSayisi
     * @param SozlesmeArtisOrani $SozlesmeArtisOraniDurumu
     * @param boolean $TesellumTutariGorunmesin
     * @param float $ErkenOdemeYuzdesi
     * @param KOAHEkHizmetDurumu $KOAHEkHizmetDurumu
     * @param boolean $IsGittiGidiyorCarisi
     * @param float $GittiGidiyorVirmanTutari
     * @param SozlesmeKaynagi $SozlesmeKaynagi
     * @param int $OdemeGunu
     * @param boolean $IsTurkiyeGeneliGecerliOlsun
     * @param boolean $IsEphHesaplansin
     * @param boolean $UcretsizSmsKullansin
     * @param boolean $Onaymi
     * @param boolean $KutuHizmetiKullanilmasin
     * @param boolean $FaturalayacakSubeDegismesin
     * @param boolean $SmsGonderme
     * @param boolean $HizmetKDVsiKullan
     * @param int $TahsilatVadesi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $TeklifTar, \DateTime $TeklifGecerliTar, \DateTime $SozlesmeTar, \DateTime $SozlesmeGecerliTar, $Durum, $Tipi, $CiroTahmin, $Tutar, $DesiTahmin, $OdemeSuresi, $IndirimOran, $ArtisOran, $KiadeOran, $SP_OdemePlani, $BelgeTip, $KDVOran, $YFLUAEvrakLimiti, $YFLUAAliciCariLimiti, $YFLUAGonderenCariLimiti, $IsUADaKullan, $IsUAvrakKabulEdiliyor, $TesellumFaturalamaDonemi, $Limit, $OdemePlani, $HaftaGun, $Aygun, $OdemeTipi, $CekVadesi, $CariBakiye, \DateTime $LimitAsimTarihi, $MinimumOdemeTutarYuzdesi, $MinumumOdemeTutari, $RiskLimitiIzinVerenBirim, $OdemePlaniIzinVerenBirim, $EkOdemeGunu, $EkLimitGunu, \DateTime $IlkOdemeTarihi, \DateTime $SonOdemeTarihi, \DateTime $ErtelenenLimitTarihi, \DateTime $ErtelenenOdemeTarihi, $IsOnOnay, \DateTime $SozlesmeGecerliBasTar, $TahsilatUcreti, $KolibasiIndirimBasAdet, $KolibasiIndirimOrani, $KOLimit, $KOBarajTutari, $KOBarajUstuOran, $FiyatHesaplamaKriteri, $KOPosCozumGunSayisi, $NakitHesabaGecisGunSayisi, $SozlesmeArtisOraniDurumu, $TesellumTutariGorunmesin, $ErkenOdemeYuzdesi, $KOAHEkHizmetDurumu, $IsGittiGidiyorCarisi, $GittiGidiyorVirmanTutari, $SozlesmeKaynagi, $OdemeGunu, $IsTurkiyeGeneliGecerliOlsun, $IsEphHesaplansin, $UcretsizSmsKullansin, $Onaymi, $KutuHizmetiKullanilmasin, $FaturalayacakSubeDegismesin, $SmsGonderme, $HizmetKDVsiKullan, $TahsilatVadesi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TeklifTar = $TeklifTar->format(\DateTime::ATOM);
      $this->TeklifGecerliTar = $TeklifGecerliTar->format(\DateTime::ATOM);
      $this->SozlesmeTar = $SozlesmeTar->format(\DateTime::ATOM);
      $this->SozlesmeGecerliTar = $SozlesmeGecerliTar->format(\DateTime::ATOM);
      $this->Durum = $Durum;
      $this->Tipi = $Tipi;
      $this->CiroTahmin = $CiroTahmin;
      $this->Tutar = $Tutar;
      $this->DesiTahmin = $DesiTahmin;
      $this->OdemeSuresi = $OdemeSuresi;
      $this->IndirimOran = $IndirimOran;
      $this->ArtisOran = $ArtisOran;
      $this->KiadeOran = $KiadeOran;
      $this->SP_OdemePlani = $SP_OdemePlani;
      $this->BelgeTip = $BelgeTip;
      $this->KDVOran = $KDVOran;
      $this->YFLUAEvrakLimiti = $YFLUAEvrakLimiti;
      $this->YFLUAAliciCariLimiti = $YFLUAAliciCariLimiti;
      $this->YFLUAGonderenCariLimiti = $YFLUAGonderenCariLimiti;
      $this->IsUADaKullan = $IsUADaKullan;
      $this->IsUAvrakKabulEdiliyor = $IsUAvrakKabulEdiliyor;
      $this->TesellumFaturalamaDonemi = $TesellumFaturalamaDonemi;
      $this->Limit = $Limit;
      $this->OdemePlani = $OdemePlani;
      $this->HaftaGun = $HaftaGun;
      $this->Aygun = $Aygun;
      $this->OdemeTipi = $OdemeTipi;
      $this->CekVadesi = $CekVadesi;
      $this->CariBakiye = $CariBakiye;
      $this->LimitAsimTarihi = $LimitAsimTarihi->format(\DateTime::ATOM);
      $this->MinimumOdemeTutarYuzdesi = $MinimumOdemeTutarYuzdesi;
      $this->MinumumOdemeTutari = $MinumumOdemeTutari;
      $this->RiskLimitiIzinVerenBirim = $RiskLimitiIzinVerenBirim;
      $this->OdemePlaniIzinVerenBirim = $OdemePlaniIzinVerenBirim;
      $this->EkOdemeGunu = $EkOdemeGunu;
      $this->EkLimitGunu = $EkLimitGunu;
      $this->IlkOdemeTarihi = $IlkOdemeTarihi->format(\DateTime::ATOM);
      $this->SonOdemeTarihi = $SonOdemeTarihi->format(\DateTime::ATOM);
      $this->ErtelenenLimitTarihi = $ErtelenenLimitTarihi->format(\DateTime::ATOM);
      $this->ErtelenenOdemeTarihi = $ErtelenenOdemeTarihi->format(\DateTime::ATOM);
      $this->IsOnOnay = $IsOnOnay;
      $this->SozlesmeGecerliBasTar = $SozlesmeGecerliBasTar->format(\DateTime::ATOM);
      $this->TahsilatUcreti = $TahsilatUcreti;
      $this->KolibasiIndirimBasAdet = $KolibasiIndirimBasAdet;
      $this->KolibasiIndirimOrani = $KolibasiIndirimOrani;
      $this->KOLimit = $KOLimit;
      $this->KOBarajTutari = $KOBarajTutari;
      $this->KOBarajUstuOran = $KOBarajUstuOran;
      $this->FiyatHesaplamaKriteri = $FiyatHesaplamaKriteri;
      $this->KOPosCozumGunSayisi = $KOPosCozumGunSayisi;
      $this->NakitHesabaGecisGunSayisi = $NakitHesabaGecisGunSayisi;
      $this->SozlesmeArtisOraniDurumu = $SozlesmeArtisOraniDurumu;
      $this->TesellumTutariGorunmesin = $TesellumTutariGorunmesin;
      $this->ErkenOdemeYuzdesi = $ErkenOdemeYuzdesi;
      $this->KOAHEkHizmetDurumu = $KOAHEkHizmetDurumu;
      $this->IsGittiGidiyorCarisi = $IsGittiGidiyorCarisi;
      $this->GittiGidiyorVirmanTutari = $GittiGidiyorVirmanTutari;
      $this->SozlesmeKaynagi = $SozlesmeKaynagi;
      $this->OdemeGunu = $OdemeGunu;
      $this->IsTurkiyeGeneliGecerliOlsun = $IsTurkiyeGeneliGecerliOlsun;
      $this->IsEphHesaplansin = $IsEphHesaplansin;
      $this->UcretsizSmsKullansin = $UcretsizSmsKullansin;
      $this->Onaymi = $Onaymi;
      $this->KutuHizmetiKullanilmasin = $KutuHizmetiKullanilmasin;
      $this->FaturalayacakSubeDegismesin = $FaturalayacakSubeDegismesin;
      $this->SmsGonderme = $SmsGonderme;
      $this->HizmetKDVsiKullan = $HizmetKDVsiKullan;
      $this->TahsilatVadesi = $TahsilatVadesi;
    }

    /**
     * @return KHizmetPointer
     */
    public function getHizmeti()
    {
      return $this->Hizmeti;
    }

    /**
     * @param KHizmetPointer $Hizmeti
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setHizmeti($Hizmeti)
    {
      $this->Hizmeti = $Hizmeti;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setCarisi($Carisi)
    {
      $this->Carisi = $Carisi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTeklifTar()
    {
      if ($this->TeklifTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TeklifTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TeklifTar
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTeklifTar(\DateTime $TeklifTar)
    {
      $this->TeklifTar = $TeklifTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTeklifGecerliTar()
    {
      if ($this->TeklifGecerliTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TeklifGecerliTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TeklifGecerliTar
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTeklifGecerliTar(\DateTime $TeklifGecerliTar)
    {
      $this->TeklifGecerliTar = $TeklifGecerliTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSozlesmeTar()
    {
      if ($this->SozlesmeTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SozlesmeTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SozlesmeTar
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeTar(\DateTime $SozlesmeTar)
    {
      $this->SozlesmeTar = $SozlesmeTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSozlesmeGecerliTar()
    {
      if ($this->SozlesmeGecerliTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SozlesmeGecerliTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SozlesmeGecerliTar
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeGecerliTar(\DateTime $SozlesmeGecerliTar)
    {
      $this->SozlesmeGecerliTar = $SozlesmeGecerliTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KSozlesmeDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KSozlesmeDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return SozlesmeTip
     */
    public function getTipi()
    {
      return $this->Tipi;
    }

    /**
     * @param SozlesmeTip $Tipi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTipi($Tipi)
    {
      $this->Tipi = $Tipi;
      return $this;
    }

    /**
     * @return float
     */
    public function getCiroTahmin()
    {
      return $this->CiroTahmin;
    }

    /**
     * @param float $CiroTahmin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setCiroTahmin($CiroTahmin)
    {
      $this->CiroTahmin = $CiroTahmin;
      return $this;
    }

    /**
     * @return float
     */
    public function getTutar()
    {
      return $this->Tutar;
    }

    /**
     * @param float $Tutar
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTutar($Tutar)
    {
      $this->Tutar = $Tutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getDesiTahmin()
    {
      return $this->DesiTahmin;
    }

    /**
     * @param float $DesiTahmin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setDesiTahmin($DesiTahmin)
    {
      $this->DesiTahmin = $DesiTahmin;
      return $this;
    }

    /**
     * @return float
     */
    public function getOdemeSuresi()
    {
      return $this->OdemeSuresi;
    }

    /**
     * @param float $OdemeSuresi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOdemeSuresi($OdemeSuresi)
    {
      $this->OdemeSuresi = $OdemeSuresi;
      return $this;
    }

    /**
     * @return float
     */
    public function getIndirimOran()
    {
      return $this->IndirimOran;
    }

    /**
     * @param float $IndirimOran
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIndirimOran($IndirimOran)
    {
      $this->IndirimOran = $IndirimOran;
      return $this;
    }

    /**
     * @return float
     */
    public function getArtisOran()
    {
      return $this->ArtisOran;
    }

    /**
     * @param float $ArtisOran
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setArtisOran($ArtisOran)
    {
      $this->ArtisOran = $ArtisOran;
      return $this;
    }

    /**
     * @return float
     */
    public function getKiadeOran()
    {
      return $this->KiadeOran;
    }

    /**
     * @param float $KiadeOran
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKiadeOran($KiadeOran)
    {
      $this->KiadeOran = $KiadeOran;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getRevizyonu()
    {
      return $this->Revizyonu;
    }

    /**
     * @param KSozlesmePointer $Revizyonu
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setRevizyonu($Revizyonu)
    {
      $this->Revizyonu = $Revizyonu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getSozlesmeRef()
    {
      return $this->SozlesmeRef;
    }

    /**
     * @param KSozlesmePointer $SozlesmeRef
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeRef($SozlesmeRef)
    {
      $this->SozlesmeRef = $SozlesmeRef;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getRedNeden()
    {
      return $this->RedNeden;
    }

    /**
     * @param string $RedNeden
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setRedNeden($RedNeden)
    {
      $this->RedNeden = $RedNeden;
      return $this;
    }

    /**
     * @return KProjePointer
     */
    public function getProje()
    {
      return $this->Proje;
    }

    /**
     * @param KProjePointer $Proje
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setProje($Proje)
    {
      $this->Proje = $Proje;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSP_OdemePlani($SP_OdemePlani)
    {
      $this->SP_OdemePlani = $SP_OdemePlani;
      return $this;
    }

    /**
     * @return SozlesmeKullanilacakBelge
     */
    public function getBelgeTip()
    {
      return $this->BelgeTip;
    }

    /**
     * @param SozlesmeKullanilacakBelge $BelgeTip
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setBelgeTip($BelgeTip)
    {
      $this->BelgeTip = $BelgeTip;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTahsilatSube()
    {
      return $this->TahsilatSube;
    }

    /**
     * @param KSubePointer $TahsilatSube
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTahsilatSube($TahsilatSube)
    {
      $this->TahsilatSube = $TahsilatSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTesellumFaturalayacakSube()
    {
      return $this->TesellumFaturalayacakSube;
    }

    /**
     * @param KSubePointer $TesellumFaturalayacakSube
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTesellumFaturalayacakSube($TesellumFaturalayacakSube)
    {
      $this->TesellumFaturalayacakSube = $TesellumFaturalayacakSube;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getOdemeCari()
    {
      return $this->OdemeCari;
    }

    /**
     * @param KCariPointer $OdemeCari
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOdemeCari($OdemeCari)
    {
      $this->OdemeCari = $OdemeCari;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getIslemDoviz()
    {
      return $this->IslemDoviz;
    }

    /**
     * @param DovizTuruPointer $IslemDoviz
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIslemDoviz($IslemDoviz)
    {
      $this->IslemDoviz = $IslemDoviz;
      return $this;
    }

    /**
     * @return float
     */
    public function getKDVOran()
    {
      return $this->KDVOran;
    }

    /**
     * @param float $KDVOran
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKDVOran($KDVOran)
    {
      $this->KDVOran = $KDVOran;
      return $this;
    }

    /**
     * @return float
     */
    public function getYFLUAEvrakLimiti()
    {
      return $this->YFLUAEvrakLimiti;
    }

    /**
     * @param float $YFLUAEvrakLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setYFLUAEvrakLimiti($YFLUAEvrakLimiti)
    {
      $this->YFLUAEvrakLimiti = $YFLUAEvrakLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getYFLUAAliciCariLimiti()
    {
      return $this->YFLUAAliciCariLimiti;
    }

    /**
     * @param float $YFLUAAliciCariLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setYFLUAAliciCariLimiti($YFLUAAliciCariLimiti)
    {
      $this->YFLUAAliciCariLimiti = $YFLUAAliciCariLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getYFLUAGonderenCariLimiti()
    {
      return $this->YFLUAGonderenCariLimiti;
    }

    /**
     * @param float $YFLUAGonderenCariLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setYFLUAGonderenCariLimiti($YFLUAGonderenCariLimiti)
    {
      $this->YFLUAGonderenCariLimiti = $YFLUAGonderenCariLimiti;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUADaKullan()
    {
      return $this->IsUADaKullan;
    }

    /**
     * @param boolean $IsUADaKullan
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIsUADaKullan($IsUADaKullan)
    {
      $this->IsUADaKullan = $IsUADaKullan;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUAvrakKabulEdiliyor()
    {
      return $this->IsUAvrakKabulEdiliyor;
    }

    /**
     * @param boolean $IsUAvrakKabulEdiliyor
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIsUAvrakKabulEdiliyor($IsUAvrakKabulEdiliyor)
    {
      $this->IsUAvrakKabulEdiliyor = $IsUAvrakKabulEdiliyor;
      return $this;
    }

    /**
     * @return KIslemPeriodu
     */
    public function getTesellumFaturalamaDonemi()
    {
      return $this->TesellumFaturalamaDonemi;
    }

    /**
     * @param KIslemPeriodu $TesellumFaturalamaDonemi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTesellumFaturalamaDonemi($TesellumFaturalamaDonemi)
    {
      $this->TesellumFaturalamaDonemi = $TesellumFaturalamaDonemi;
      return $this;
    }

    /**
     * @return float
     */
    public function getLimit()
    {
      return $this->Limit;
    }

    /**
     * @param float $Limit
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setLimit($Limit)
    {
      $this->Limit = $Limit;
      return $this;
    }

    /**
     * @return KOdemePlani
     */
    public function getOdemePlani()
    {
      return $this->OdemePlani;
    }

    /**
     * @param KOdemePlani $OdemePlani
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOdemePlani($OdemePlani)
    {
      $this->OdemePlani = $OdemePlani;
      return $this;
    }

    /**
     * @return KGunler
     */
    public function getHaftaGun()
    {
      return $this->HaftaGun;
    }

    /**
     * @param KGunler $HaftaGun
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setHaftaGun($HaftaGun)
    {
      $this->HaftaGun = $HaftaGun;
      return $this;
    }

    /**
     * @return int
     */
    public function getAygun()
    {
      return $this->Aygun;
    }

    /**
     * @param int $Aygun
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setAygun($Aygun)
    {
      $this->Aygun = $Aygun;
      return $this;
    }

    /**
     * @return KOdemeTipi
     */
    public function getOdemeTipi()
    {
      return $this->OdemeTipi;
    }

    /**
     * @param KOdemeTipi $OdemeTipi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOdemeTipi($OdemeTipi)
    {
      $this->OdemeTipi = $OdemeTipi;
      return $this;
    }

    /**
     * @return int
     */
    public function getCekVadesi()
    {
      return $this->CekVadesi;
    }

    /**
     * @param int $CekVadesi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setCekVadesi($CekVadesi)
    {
      $this->CekVadesi = $CekVadesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getCariBakiye()
    {
      return $this->CariBakiye;
    }

    /**
     * @param float $CariBakiye
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setCariBakiye($CariBakiye)
    {
      $this->CariBakiye = $CariBakiye;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getLimitAsimTarihi()
    {
      if ($this->LimitAsimTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->LimitAsimTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $LimitAsimTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setLimitAsimTarihi(\DateTime $LimitAsimTarihi)
    {
      $this->LimitAsimTarihi = $LimitAsimTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getMinimumOdemeTutarYuzdesi()
    {
      return $this->MinimumOdemeTutarYuzdesi;
    }

    /**
     * @param int $MinimumOdemeTutarYuzdesi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setMinimumOdemeTutarYuzdesi($MinimumOdemeTutarYuzdesi)
    {
      $this->MinimumOdemeTutarYuzdesi = $MinimumOdemeTutarYuzdesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getMinumumOdemeTutari()
    {
      return $this->MinumumOdemeTutari;
    }

    /**
     * @param float $MinumumOdemeTutari
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setMinumumOdemeTutari($MinumumOdemeTutari)
    {
      $this->MinumumOdemeTutari = $MinumumOdemeTutari;
      return $this;
    }

    /**
     * @return IzinVerenBirim
     */
    public function getRiskLimitiIzinVerenBirim()
    {
      return $this->RiskLimitiIzinVerenBirim;
    }

    /**
     * @param IzinVerenBirim $RiskLimitiIzinVerenBirim
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setRiskLimitiIzinVerenBirim($RiskLimitiIzinVerenBirim)
    {
      $this->RiskLimitiIzinVerenBirim = $RiskLimitiIzinVerenBirim;
      return $this;
    }

    /**
     * @return IzinVerenBirim
     */
    public function getOdemePlaniIzinVerenBirim()
    {
      return $this->OdemePlaniIzinVerenBirim;
    }

    /**
     * @param IzinVerenBirim $OdemePlaniIzinVerenBirim
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOdemePlaniIzinVerenBirim($OdemePlaniIzinVerenBirim)
    {
      $this->OdemePlaniIzinVerenBirim = $OdemePlaniIzinVerenBirim;
      return $this;
    }

    /**
     * @return int
     */
    public function getEkOdemeGunu()
    {
      return $this->EkOdemeGunu;
    }

    /**
     * @param int $EkOdemeGunu
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setEkOdemeGunu($EkOdemeGunu)
    {
      $this->EkOdemeGunu = $EkOdemeGunu;
      return $this;
    }

    /**
     * @return int
     */
    public function getEkLimitGunu()
    {
      return $this->EkLimitGunu;
    }

    /**
     * @param int $EkLimitGunu
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setEkLimitGunu($EkLimitGunu)
    {
      $this->EkLimitGunu = $EkLimitGunu;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getIlkOdemeTarihi()
    {
      if ($this->IlkOdemeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->IlkOdemeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $IlkOdemeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIlkOdemeTarihi(\DateTime $IlkOdemeTarihi)
    {
      $this->IlkOdemeTarihi = $IlkOdemeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSonOdemeTarihi()
    {
      if ($this->SonOdemeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SonOdemeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SonOdemeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSonOdemeTarihi(\DateTime $SonOdemeTarihi)
    {
      $this->SonOdemeTarihi = $SonOdemeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getErtelenenLimitTarihi()
    {
      if ($this->ErtelenenLimitTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->ErtelenenLimitTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $ErtelenenLimitTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setErtelenenLimitTarihi(\DateTime $ErtelenenLimitTarihi)
    {
      $this->ErtelenenLimitTarihi = $ErtelenenLimitTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getErtelenenOdemeTarihi()
    {
      if ($this->ErtelenenOdemeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->ErtelenenOdemeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $ErtelenenOdemeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setErtelenenOdemeTarihi(\DateTime $ErtelenenOdemeTarihi)
    {
      $this->ErtelenenOdemeTarihi = $ErtelenenOdemeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsOnOnay()
    {
      return $this->IsOnOnay;
    }

    /**
     * @param boolean $IsOnOnay
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIsOnOnay($IsOnOnay)
    {
      $this->IsOnOnay = $IsOnOnay;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSozlesmeGecerliBasTar()
    {
      if ($this->SozlesmeGecerliBasTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SozlesmeGecerliBasTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SozlesmeGecerliBasTar
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeGecerliBasTar(\DateTime $SozlesmeGecerliBasTar)
    {
      $this->SozlesmeGecerliBasTar = $SozlesmeGecerliBasTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getTahsilatUcreti()
    {
      return $this->TahsilatUcreti;
    }

    /**
     * @param float $TahsilatUcreti
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTahsilatUcreti($TahsilatUcreti)
    {
      $this->TahsilatUcreti = $TahsilatUcreti;
      return $this;
    }

    /**
     * @return int
     */
    public function getKolibasiIndirimBasAdet()
    {
      return $this->KolibasiIndirimBasAdet;
    }

    /**
     * @param int $KolibasiIndirimBasAdet
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKolibasiIndirimBasAdet($KolibasiIndirimBasAdet)
    {
      $this->KolibasiIndirimBasAdet = $KolibasiIndirimBasAdet;
      return $this;
    }

    /**
     * @return float
     */
    public function getKolibasiIndirimOrani()
    {
      return $this->KolibasiIndirimOrani;
    }

    /**
     * @param float $KolibasiIndirimOrani
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKolibasiIndirimOrani($KolibasiIndirimOrani)
    {
      $this->KolibasiIndirimOrani = $KolibasiIndirimOrani;
      return $this;
    }

    /**
     * @return float
     */
    public function getKOLimit()
    {
      return $this->KOLimit;
    }

    /**
     * @param float $KOLimit
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKOLimit($KOLimit)
    {
      $this->KOLimit = $KOLimit;
      return $this;
    }

    /**
     * @return float
     */
    public function getKOBarajTutari()
    {
      return $this->KOBarajTutari;
    }

    /**
     * @param float $KOBarajTutari
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKOBarajTutari($KOBarajTutari)
    {
      $this->KOBarajTutari = $KOBarajTutari;
      return $this;
    }

    /**
     * @return float
     */
    public function getKOBarajUstuOran()
    {
      return $this->KOBarajUstuOran;
    }

    /**
     * @param float $KOBarajUstuOran
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKOBarajUstuOran($KOBarajUstuOran)
    {
      $this->KOBarajUstuOran = $KOBarajUstuOran;
      return $this;
    }

    /**
     * @return KSozlesmeFiyatHesaplamaKriteri
     */
    public function getFiyatHesaplamaKriteri()
    {
      return $this->FiyatHesaplamaKriteri;
    }

    /**
     * @param KSozlesmeFiyatHesaplamaKriteri $FiyatHesaplamaKriteri
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setFiyatHesaplamaKriteri($FiyatHesaplamaKriteri)
    {
      $this->FiyatHesaplamaKriteri = $FiyatHesaplamaKriteri;
      return $this;
    }

    /**
     * @return int
     */
    public function getKOPosCozumGunSayisi()
    {
      return $this->KOPosCozumGunSayisi;
    }

    /**
     * @param int $KOPosCozumGunSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKOPosCozumGunSayisi($KOPosCozumGunSayisi)
    {
      $this->KOPosCozumGunSayisi = $KOPosCozumGunSayisi;
      return $this;
    }

    /**
     * @return int
     */
    public function getNakitHesabaGecisGunSayisi()
    {
      return $this->NakitHesabaGecisGunSayisi;
    }

    /**
     * @param int $NakitHesabaGecisGunSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setNakitHesabaGecisGunSayisi($NakitHesabaGecisGunSayisi)
    {
      $this->NakitHesabaGecisGunSayisi = $NakitHesabaGecisGunSayisi;
      return $this;
    }

    /**
     * @return SozlesmeArtisOrani
     */
    public function getSozlesmeArtisOraniDurumu()
    {
      return $this->SozlesmeArtisOraniDurumu;
    }

    /**
     * @param SozlesmeArtisOrani $SozlesmeArtisOraniDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeArtisOraniDurumu($SozlesmeArtisOraniDurumu)
    {
      $this->SozlesmeArtisOraniDurumu = $SozlesmeArtisOraniDurumu;
      return $this;
    }

    /**
     * @return ArrayOfKSozlesmeBolge
     */
    public function getSozlesmeBolgeleri()
    {
      return $this->SozlesmeBolgeleri;
    }

    /**
     * @param ArrayOfKSozlesmeBolge $SozlesmeBolgeleri
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeBolgeleri($SozlesmeBolgeleri)
    {
      $this->SozlesmeBolgeleri = $SozlesmeBolgeleri;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTesellumTutariGorunmesin()
    {
      return $this->TesellumTutariGorunmesin;
    }

    /**
     * @param boolean $TesellumTutariGorunmesin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTesellumTutariGorunmesin($TesellumTutariGorunmesin)
    {
      $this->TesellumTutariGorunmesin = $TesellumTutariGorunmesin;
      return $this;
    }

    /**
     * @return float
     */
    public function getErkenOdemeYuzdesi()
    {
      return $this->ErkenOdemeYuzdesi;
    }

    /**
     * @param float $ErkenOdemeYuzdesi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setErkenOdemeYuzdesi($ErkenOdemeYuzdesi)
    {
      $this->ErkenOdemeYuzdesi = $ErkenOdemeYuzdesi;
      return $this;
    }

    /**
     * @return KOAHEkHizmetDurumu
     */
    public function getKOAHEkHizmetDurumu()
    {
      return $this->KOAHEkHizmetDurumu;
    }

    /**
     * @param KOAHEkHizmetDurumu $KOAHEkHizmetDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKOAHEkHizmetDurumu($KOAHEkHizmetDurumu)
    {
      $this->KOAHEkHizmetDurumu = $KOAHEkHizmetDurumu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsGittiGidiyorCarisi()
    {
      return $this->IsGittiGidiyorCarisi;
    }

    /**
     * @param boolean $IsGittiGidiyorCarisi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIsGittiGidiyorCarisi($IsGittiGidiyorCarisi)
    {
      $this->IsGittiGidiyorCarisi = $IsGittiGidiyorCarisi;
      return $this;
    }

    /**
     * @return CariFisiPointer
     */
    public function getCekirdekCarisi()
    {
      return $this->CekirdekCarisi;
    }

    /**
     * @param CariFisiPointer $CekirdekCarisi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setCekirdekCarisi($CekirdekCarisi)
    {
      $this->CekirdekCarisi = $CekirdekCarisi;
      return $this;
    }

    /**
     * @return float
     */
    public function getGittiGidiyorVirmanTutari()
    {
      return $this->GittiGidiyorVirmanTutari;
    }

    /**
     * @param float $GittiGidiyorVirmanTutari
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setGittiGidiyorVirmanTutari($GittiGidiyorVirmanTutari)
    {
      $this->GittiGidiyorVirmanTutari = $GittiGidiyorVirmanTutari;
      return $this;
    }

    /**
     * @return SozlesmeKaynagi
     */
    public function getSozlesmeKaynagi()
    {
      return $this->SozlesmeKaynagi;
    }

    /**
     * @param SozlesmeKaynagi $SozlesmeKaynagi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeKaynagi($SozlesmeKaynagi)
    {
      $this->SozlesmeKaynagi = $SozlesmeKaynagi;
      return $this;
    }

    /**
     * @return int
     */
    public function getOdemeGunu()
    {
      return $this->OdemeGunu;
    }

    /**
     * @param int $OdemeGunu
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOdemeGunu($OdemeGunu)
    {
      $this->OdemeGunu = $OdemeGunu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTurkiyeGeneliGecerliOlsun()
    {
      return $this->IsTurkiyeGeneliGecerliOlsun;
    }

    /**
     * @param boolean $IsTurkiyeGeneliGecerliOlsun
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIsTurkiyeGeneliGecerliOlsun($IsTurkiyeGeneliGecerliOlsun)
    {
      $this->IsTurkiyeGeneliGecerliOlsun = $IsTurkiyeGeneliGecerliOlsun;
      return $this;
    }

    /**
     * @return KYurtDisiFirmaTanimlamaPointer
     */
    public function getFirma()
    {
      return $this->Firma;
    }

    /**
     * @param KYurtDisiFirmaTanimlamaPointer $Firma
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setFirma($Firma)
    {
      $this->Firma = $Firma;
      return $this;
    }

    /**
     * @return KCariMailPointer
     */
    public function getSozlesmeMailleri()
    {
      return $this->SozlesmeMailleri;
    }

    /**
     * @param KCariMailPointer $SozlesmeMailleri
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeMailleri($SozlesmeMailleri)
    {
      $this->SozlesmeMailleri = $SozlesmeMailleri;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsEphHesaplansin()
    {
      return $this->IsEphHesaplansin;
    }

    /**
     * @param boolean $IsEphHesaplansin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setIsEphHesaplansin($IsEphHesaplansin)
    {
      $this->IsEphHesaplansin = $IsEphHesaplansin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getUcretsizSmsKullansin()
    {
      return $this->UcretsizSmsKullansin;
    }

    /**
     * @param boolean $UcretsizSmsKullansin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setUcretsizSmsKullansin($UcretsizSmsKullansin)
    {
      $this->UcretsizSmsKullansin = $UcretsizSmsKullansin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getOnaymi()
    {
      return $this->Onaymi;
    }

    /**
     * @param boolean $Onaymi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setOnaymi($Onaymi)
    {
      $this->Onaymi = $Onaymi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKutuHizmetiKullanilmasin()
    {
      return $this->KutuHizmetiKullanilmasin;
    }

    /**
     * @param boolean $KutuHizmetiKullanilmasin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setKutuHizmetiKullanilmasin($KutuHizmetiKullanilmasin)
    {
      $this->KutuHizmetiKullanilmasin = $KutuHizmetiKullanilmasin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getFaturalayacakSubeDegismesin()
    {
      return $this->FaturalayacakSubeDegismesin;
    }

    /**
     * @param boolean $FaturalayacakSubeDegismesin
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setFaturalayacakSubeDegismesin($FaturalayacakSubeDegismesin)
    {
      $this->FaturalayacakSubeDegismesin = $FaturalayacakSubeDegismesin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSmsGonderme()
    {
      return $this->SmsGonderme;
    }

    /**
     * @param boolean $SmsGonderme
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSmsGonderme($SmsGonderme)
    {
      $this->SmsGonderme = $SmsGonderme;
      return $this;
    }

    /**
     * @return string
     */
    public function getSozlesmeEvraklari()
    {
      return $this->SozlesmeEvraklari;
    }

    /**
     * @param string $SozlesmeEvraklari
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeEvraklari($SozlesmeEvraklari)
    {
      $this->SozlesmeEvraklari = $SozlesmeEvraklari;
      return $this;
    }

    /**
     * @return ArrayOfKEkHizmet
     */
    public function getSozlesmeyeDahilOlanGitGelEkHizmetleri()
    {
      return $this->SozlesmeyeDahilOlanGitGelEkHizmetleri;
    }

    /**
     * @param ArrayOfKEkHizmet $SozlesmeyeDahilOlanGitGelEkHizmetleri
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setSozlesmeyeDahilOlanGitGelEkHizmetleri($SozlesmeyeDahilOlanGitGelEkHizmetleri)
    {
      $this->SozlesmeyeDahilOlanGitGelEkHizmetleri = $SozlesmeyeDahilOlanGitGelEkHizmetleri;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getHizmetKDVsiKullan()
    {
      return $this->HizmetKDVsiKullan;
    }

    /**
     * @param boolean $HizmetKDVsiKullan
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setHizmetKDVsiKullan($HizmetKDVsiKullan)
    {
      $this->HizmetKDVsiKullan = $HizmetKDVsiKullan;
      return $this;
    }

    /**
     * @return int
     */
    public function getTahsilatVadesi()
    {
      return $this->TahsilatVadesi;
    }

    /**
     * @param int $TahsilatVadesi
     * @return \FurkanMeclis\SuratKargo\Data\KSozlesme
     */
    public function setTahsilatVadesi($TahsilatVadesi)
    {
      $this->TahsilatVadesi = $TahsilatVadesi;
      return $this;
    }

}
