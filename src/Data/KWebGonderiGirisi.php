<?php

namespace FurkanMeclis\SuratKargo\Data;

class KWebGonderiGirisi extends Entity
{

    /**
     * @var string $KargoAdetText
     */
    protected $KargoAdetText = null;

    /**
     * @var string $DesiText
     */
    protected $DesiText = null;

    /**
     * @var string $KgText
     */
    protected $KgText = null;

    /**
     * @var boolean $IptalDurum
     */
    protected $IptalDurum = null;

    /**
     * @var \DateTime $OkutmaZamani
     */
    protected $OkutmaZamani = null;

    /**
     * @var string $KapidanOdemeTutarText
     */
    protected $KapidanOdemeTutarText = null;

    /**
     * @var boolean $IsLojistikEntegrasyon
     */
    protected $IsLojistikEntegrasyon = null;

    /**
     * @var int $EntegrasyonId
     */
    protected $EntegrasyonId = null;

    /**
     * @var KWebGonderiGirisiHesaplamaTuru $EntegrasyonHesaplamaTuru
     */
    protected $EntegrasyonHesaplamaTuru = null;

    /**
     * @var string $OrtakBarkotTakipNo
     */
    protected $OrtakBarkotTakipNo = null;

    /**
     * @var KCari $GonderenCari
     */
    protected $GonderenCari = null;

    /**
     * @var KWebCari $WebCari
     */
    protected $WebCari = null;

    /**
     * @var KWebCari $WebSaticiCari
     */
    protected $WebSaticiCari = null;

    /**
     * @var KWebKargoBirim $KargoTuru
     */
    protected $KargoTuru = null;

    /**
     * @var KWebKargoOdemeTipi $OdemeTipi
     */
    protected $OdemeTipi = null;

    /**
     * @var string $KargoIcerigi
     */
    protected $KargoIcerigi = null;

    /**
     * @var string $EkHizmetler
     */
    protected $EkHizmetler = null;

    /**
     * @var string $ReferansNo
     */
    protected $ReferansNo = null;

    /**
     * @var string $IrsaliyeNumarasiSeriNo
     */
    protected $IrsaliyeNumarasiSeriNo = null;

    /**
     * @var string $IrsaliyeNumarasiSiraNo
     */
    protected $IrsaliyeNumarasiSiraNo = null;

    /**
     * @var int $KargoAdet
     */
    protected $KargoAdet = null;

    /**
     * @var KTesellum $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var KFatura $Fatura
     */
    protected $Fatura = null;

    /**
     * @var string $OzelKargoTakipNo
     */
    protected $OzelKargoTakipNo = null;

    /**
     * @var KWebGonderenDepartman $GonderenDepartman
     */
    protected $GonderenDepartman = null;

    /**
     * @var KWebKullanici $Kullanici
     */
    protected $Kullanici = null;

    /**
     * @var boolean $IsKapidanOdeme
     */
    protected $IsKapidanOdeme = null;

    /**
     * @var string $AtanacakPersonel
     */
    protected $AtanacakPersonel = null;

    /**
     * @var boolean $BarkodOlusturulmusmu
     */
    protected $BarkodOlusturulmusmu = null;

    /**
     * @var KWebGonderiGirisiKaynak $Kaynak
     */
    protected $Kaynak = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $TeslimSubeKodu
     */
    protected $TeslimSubeKodu = null;

    /**
     * @var string $EntegrasyonSozlesme
     */
    protected $EntegrasyonSozlesme = null;

    /**
     * @var float $EvrakSiraNo
     */
    protected $EvrakSiraNo = null;

    /**
     * @var KTahsilatSecenegi $KapidanOdemeTahsilatTipi
     */
    protected $KapidanOdemeTahsilatTipi = null;

    /**
     * @var float $KapidanOdemeTutar
     */
    protected $KapidanOdemeTutar = null;

    /**
     * @var KWebGonderiDurumu $GonderiDurumu
     */
    protected $GonderiDurumu = null;

    /**
     * @var float $Desi
     */
    protected $Desi = null;

    /**
     * @var float $Kg
     */
    protected $Kg = null;

    /**
     * @var float $ToplamDesi
     */
    protected $ToplamDesi = null;

    /**
     * @var float $ToplamKg
     */
    protected $ToplamKg = null;

    /**
     * @var string $SahisBirim
     */
    protected $SahisBirim = null;

    /**
     * @var KWebGonderininGelisSekli $GonderininGelisSekli
     */
    protected $GonderininGelisSekli = null;

    /**
     * @var string $SevkAdresiAdi
     */
    protected $SevkAdresiAdi = null;

    /**
     * @var KTeslimSekli $TeslimSekli
     */
    protected $TeslimSekli = null;

    /**
     * @var string $GonCepTel
     */
    protected $GonCepTel = null;

    /**
     * @var string $GonEmail
     */
    protected $GonEmail = null;

    /**
     * @var string $GonEvTel
     */
    protected $GonEvTel = null;

    /**
     * @var string $GonIsTel
     */
    protected $GonIsTel = null;

    /**
     * @var string $GonVergiDaire
     */
    protected $GonVergiDaire = null;

    /**
     * @var string $GonVergiNo
     */
    protected $GonVergiNo = null;

    /**
     * @var KAracTuru $TasimaSekli
     */
    protected $TasimaSekli = null;

    /**
     * @var boolean $IsCokluEvrakSatiri
     */
    protected $IsCokluEvrakSatiri = null;

    /**
     * @var KPersonel $ZimmetlenenPersonel
     */
    protected $ZimmetlenenPersonel = null;

    /**
     * @var \DateTime $ZimmetSaati
     */
    protected $ZimmetSaati = null;

    /**
     * @var int $BilgiTipi
     */
    protected $BilgiTipi = null;

    /**
     * @var string $OrtakBarkotDesi
     */
    protected $OrtakBarkotDesi = null;

    /**
     * @var string $OrtakBarkotKg
     */
    protected $OrtakBarkotKg = null;

    /**
     * @var string $WhoPays
     */
    protected $WhoPays = null;

    /**
     * @var string $EntegrasyonMusteri
     */
    protected $EntegrasyonMusteri = null;

    /**
     * @var boolean $IsDesiKgUpdate
     */
    protected $IsDesiKgUpdate = null;

    /**
     * @var int $isBildirildimi
     */
    protected $isBildirildimi = null;

    /**
     * @var GonderiSekli $GonderiSekli
     */
    protected $GonderiSekli = null;

    /**
     * @var boolean $Iademi
     */
    protected $Iademi = null;

    /**
     * @var string $KonsolidasyonTakipNumarasi
     */
    protected $KonsolidasyonTakipNumarasi = null;

    /**
     * @var string $PaletId
     */
    protected $PaletId = null;

    /**
     * @var EvrakSonrasiDesiUpdateStatu $EvrakSonrasiDesiKgUpdate
     */
    protected $EvrakSonrasiDesiKgUpdate = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $IptalDurum
     * @param \DateTime $OkutmaZamani
     * @param boolean $IsLojistikEntegrasyon
     * @param int $EntegrasyonId
     * @param KWebGonderiGirisiHesaplamaTuru $EntegrasyonHesaplamaTuru
     * @param KWebKargoBirim $KargoTuru
     * @param KWebKargoOdemeTipi $OdemeTipi
     * @param int $KargoAdet
     * @param boolean $IsKapidanOdeme
     * @param boolean $BarkodOlusturulmusmu
     * @param KWebGonderiGirisiKaynak $Kaynak
     * @param float $EvrakSiraNo
     * @param KTahsilatSecenegi $KapidanOdemeTahsilatTipi
     * @param float $KapidanOdemeTutar
     * @param KWebGonderiDurumu $GonderiDurumu
     * @param float $Desi
     * @param float $Kg
     * @param float $ToplamDesi
     * @param float $ToplamKg
     * @param KWebGonderininGelisSekli $GonderininGelisSekli
     * @param KTeslimSekli $TeslimSekli
     * @param KAracTuru $TasimaSekli
     * @param boolean $IsCokluEvrakSatiri
     * @param \DateTime $ZimmetSaati
     * @param int $BilgiTipi
     * @param boolean $IsDesiKgUpdate
     * @param int $isBildirildimi
     * @param GonderiSekli $GonderiSekli
     * @param boolean $Iademi
     * @param EvrakSonrasiDesiUpdateStatu $EvrakSonrasiDesiKgUpdate
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $IptalDurum, \DateTime $OkutmaZamani, $IsLojistikEntegrasyon, $EntegrasyonId, $EntegrasyonHesaplamaTuru, $KargoTuru, $OdemeTipi, $KargoAdet, $IsKapidanOdeme, $BarkodOlusturulmusmu, $Kaynak, $EvrakSiraNo, $KapidanOdemeTahsilatTipi, $KapidanOdemeTutar, $GonderiDurumu, $Desi, $Kg, $ToplamDesi, $ToplamKg, $GonderininGelisSekli, $TeslimSekli, $TasimaSekli, $IsCokluEvrakSatiri, \DateTime $ZimmetSaati, $BilgiTipi, $IsDesiKgUpdate, $isBildirildimi, $GonderiSekli, $Iademi, $EvrakSonrasiDesiKgUpdate)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->IptalDurum = $IptalDurum;
      $this->OkutmaZamani = $OkutmaZamani->format(\DateTime::ATOM);
      $this->IsLojistikEntegrasyon = $IsLojistikEntegrasyon;
      $this->EntegrasyonId = $EntegrasyonId;
      $this->EntegrasyonHesaplamaTuru = $EntegrasyonHesaplamaTuru;
      $this->KargoTuru = $KargoTuru;
      $this->OdemeTipi = $OdemeTipi;
      $this->KargoAdet = $KargoAdet;
      $this->IsKapidanOdeme = $IsKapidanOdeme;
      $this->BarkodOlusturulmusmu = $BarkodOlusturulmusmu;
      $this->Kaynak = $Kaynak;
      $this->EvrakSiraNo = $EvrakSiraNo;
      $this->KapidanOdemeTahsilatTipi = $KapidanOdemeTahsilatTipi;
      $this->KapidanOdemeTutar = $KapidanOdemeTutar;
      $this->GonderiDurumu = $GonderiDurumu;
      $this->Desi = $Desi;
      $this->Kg = $Kg;
      $this->ToplamDesi = $ToplamDesi;
      $this->ToplamKg = $ToplamKg;
      $this->GonderininGelisSekli = $GonderininGelisSekli;
      $this->TeslimSekli = $TeslimSekli;
      $this->TasimaSekli = $TasimaSekli;
      $this->IsCokluEvrakSatiri = $IsCokluEvrakSatiri;
      $this->ZimmetSaati = $ZimmetSaati->format(\DateTime::ATOM);
      $this->BilgiTipi = $BilgiTipi;
      $this->IsDesiKgUpdate = $IsDesiKgUpdate;
      $this->isBildirildimi = $isBildirildimi;
      $this->GonderiSekli = $GonderiSekli;
      $this->Iademi = $Iademi;
      $this->EvrakSonrasiDesiKgUpdate = $EvrakSonrasiDesiKgUpdate;
    }

    /**
     * @return string
     */
    public function getKargoAdetText()
    {
      return $this->KargoAdetText;
    }

    /**
     * @param string $KargoAdetText
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKargoAdetText($KargoAdetText)
    {
      $this->KargoAdetText = $KargoAdetText;
      return $this;
    }

    /**
     * @return string
     */
    public function getDesiText()
    {
      return $this->DesiText;
    }

    /**
     * @param string $DesiText
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setDesiText($DesiText)
    {
      $this->DesiText = $DesiText;
      return $this;
    }

    /**
     * @return string
     */
    public function getKgText()
    {
      return $this->KgText;
    }

    /**
     * @param string $KgText
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKgText($KgText)
    {
      $this->KgText = $KgText;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIptalDurum()
    {
      return $this->IptalDurum;
    }

    /**
     * @param boolean $IptalDurum
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIptalDurum($IptalDurum)
    {
      $this->IptalDurum = $IptalDurum;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOkutmaZamani()
    {
      if ($this->OkutmaZamani == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OkutmaZamani);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OkutmaZamani
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setOkutmaZamani(\DateTime $OkutmaZamani)
    {
      $this->OkutmaZamani = $OkutmaZamani->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getKapidanOdemeTutarText()
    {
      return $this->KapidanOdemeTutarText;
    }

    /**
     * @param string $KapidanOdemeTutarText
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKapidanOdemeTutarText($KapidanOdemeTutarText)
    {
      $this->KapidanOdemeTutarText = $KapidanOdemeTutarText;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsLojistikEntegrasyon()
    {
      return $this->IsLojistikEntegrasyon;
    }

    /**
     * @param boolean $IsLojistikEntegrasyon
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIsLojistikEntegrasyon($IsLojistikEntegrasyon)
    {
      $this->IsLojistikEntegrasyon = $IsLojistikEntegrasyon;
      return $this;
    }

    /**
     * @return int
     */
    public function getEntegrasyonId()
    {
      return $this->EntegrasyonId;
    }

    /**
     * @param int $EntegrasyonId
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEntegrasyonId($EntegrasyonId)
    {
      $this->EntegrasyonId = $EntegrasyonId;
      return $this;
    }

    /**
     * @return KWebGonderiGirisiHesaplamaTuru
     */
    public function getEntegrasyonHesaplamaTuru()
    {
      return $this->EntegrasyonHesaplamaTuru;
    }

    /**
     * @param KWebGonderiGirisiHesaplamaTuru $EntegrasyonHesaplamaTuru
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEntegrasyonHesaplamaTuru($EntegrasyonHesaplamaTuru)
    {
      $this->EntegrasyonHesaplamaTuru = $EntegrasyonHesaplamaTuru;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrtakBarkotTakipNo()
    {
      return $this->OrtakBarkotTakipNo;
    }

    /**
     * @param string $OrtakBarkotTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setOrtakBarkotTakipNo($OrtakBarkotTakipNo)
    {
      $this->OrtakBarkotTakipNo = $OrtakBarkotTakipNo;
      return $this;
    }

    /**
     * @return KCari
     */
    public function getGonderenCari()
    {
      return $this->GonderenCari;
    }

    /**
     * @param KCari $GonderenCari
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonderenCari($GonderenCari)
    {
      $this->GonderenCari = $GonderenCari;
      return $this;
    }

    /**
     * @return KWebCari
     */
    public function getWebCari()
    {
      return $this->WebCari;
    }

    /**
     * @param KWebCari $WebCari
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setWebCari($WebCari)
    {
      $this->WebCari = $WebCari;
      return $this;
    }

    /**
     * @return KWebCari
     */
    public function getWebSaticiCari()
    {
      return $this->WebSaticiCari;
    }

    /**
     * @param KWebCari $WebSaticiCari
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setWebSaticiCari($WebSaticiCari)
    {
      $this->WebSaticiCari = $WebSaticiCari;
      return $this;
    }

    /**
     * @return KWebKargoBirim
     */
    public function getKargoTuru()
    {
      return $this->KargoTuru;
    }

    /**
     * @param KWebKargoBirim $KargoTuru
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKargoTuru($KargoTuru)
    {
      $this->KargoTuru = $KargoTuru;
      return $this;
    }

    /**
     * @return KWebKargoOdemeTipi
     */
    public function getOdemeTipi()
    {
      return $this->OdemeTipi;
    }

    /**
     * @param KWebKargoOdemeTipi $OdemeTipi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setOdemeTipi($OdemeTipi)
    {
      $this->OdemeTipi = $OdemeTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoIcerigi()
    {
      return $this->KargoIcerigi;
    }

    /**
     * @param string $KargoIcerigi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKargoIcerigi($KargoIcerigi)
    {
      $this->KargoIcerigi = $KargoIcerigi;
      return $this;
    }

    /**
     * @return string
     */
    public function getEkHizmetler()
    {
      return $this->EkHizmetler;
    }

    /**
     * @param string $EkHizmetler
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEkHizmetler($EkHizmetler)
    {
      $this->EkHizmetler = $EkHizmetler;
      return $this;
    }

    /**
     * @return string
     */
    public function getReferansNo()
    {
      return $this->ReferansNo;
    }

    /**
     * @param string $ReferansNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setReferansNo($ReferansNo)
    {
      $this->ReferansNo = $ReferansNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getIrsaliyeNumarasiSeriNo()
    {
      return $this->IrsaliyeNumarasiSeriNo;
    }

    /**
     * @param string $IrsaliyeNumarasiSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIrsaliyeNumarasiSeriNo($IrsaliyeNumarasiSeriNo)
    {
      $this->IrsaliyeNumarasiSeriNo = $IrsaliyeNumarasiSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getIrsaliyeNumarasiSiraNo()
    {
      return $this->IrsaliyeNumarasiSiraNo;
    }

    /**
     * @param string $IrsaliyeNumarasiSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIrsaliyeNumarasiSiraNo($IrsaliyeNumarasiSiraNo)
    {
      $this->IrsaliyeNumarasiSiraNo = $IrsaliyeNumarasiSiraNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getKargoAdet()
    {
      return $this->KargoAdet;
    }

    /**
     * @param int $KargoAdet
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKargoAdet($KargoAdet)
    {
      $this->KargoAdet = $KargoAdet;
      return $this;
    }

    /**
     * @return KTesellum
     */
    public function getTesellum()
    {
      return $this->Tesellum;
    }

    /**
     * @param KTesellum $Tesellum
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return KFatura
     */
    public function getFatura()
    {
      return $this->Fatura;
    }

    /**
     * @param KFatura $Fatura
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setFatura($Fatura)
    {
      $this->Fatura = $Fatura;
      return $this;
    }

    /**
     * @return string
     */
    public function getOzelKargoTakipNo()
    {
      return $this->OzelKargoTakipNo;
    }

    /**
     * @param string $OzelKargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setOzelKargoTakipNo($OzelKargoTakipNo)
    {
      $this->OzelKargoTakipNo = $OzelKargoTakipNo;
      return $this;
    }

    /**
     * @return KWebGonderenDepartman
     */
    public function getGonderenDepartman()
    {
      return $this->GonderenDepartman;
    }

    /**
     * @param KWebGonderenDepartman $GonderenDepartman
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonderenDepartman($GonderenDepartman)
    {
      $this->GonderenDepartman = $GonderenDepartman;
      return $this;
    }

    /**
     * @return KWebKullanici
     */
    public function getKullanici()
    {
      return $this->Kullanici;
    }

    /**
     * @param KWebKullanici $Kullanici
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKullanici($Kullanici)
    {
      $this->Kullanici = $Kullanici;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKapidanOdeme()
    {
      return $this->IsKapidanOdeme;
    }

    /**
     * @param boolean $IsKapidanOdeme
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIsKapidanOdeme($IsKapidanOdeme)
    {
      $this->IsKapidanOdeme = $IsKapidanOdeme;
      return $this;
    }

    /**
     * @return string
     */
    public function getAtanacakPersonel()
    {
      return $this->AtanacakPersonel;
    }

    /**
     * @param string $AtanacakPersonel
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setAtanacakPersonel($AtanacakPersonel)
    {
      $this->AtanacakPersonel = $AtanacakPersonel;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getBarkodOlusturulmusmu()
    {
      return $this->BarkodOlusturulmusmu;
    }

    /**
     * @param boolean $BarkodOlusturulmusmu
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setBarkodOlusturulmusmu($BarkodOlusturulmusmu)
    {
      $this->BarkodOlusturulmusmu = $BarkodOlusturulmusmu;
      return $this;
    }

    /**
     * @return KWebGonderiGirisiKaynak
     */
    public function getKaynak()
    {
      return $this->Kaynak;
    }

    /**
     * @param KWebGonderiGirisiKaynak $Kaynak
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKaynak($Kaynak)
    {
      $this->Kaynak = $Kaynak;
      return $this;
    }

    /**
     * @return string
     */
    public function getBarkod()
    {
      return $this->Barkod;
    }

    /**
     * @param string $Barkod
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimSubeKodu()
    {
      return $this->TeslimSubeKodu;
    }

    /**
     * @param string $TeslimSubeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setTeslimSubeKodu($TeslimSubeKodu)
    {
      $this->TeslimSubeKodu = $TeslimSubeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonSozlesme()
    {
      return $this->EntegrasyonSozlesme;
    }

    /**
     * @param string $EntegrasyonSozlesme
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEntegrasyonSozlesme($EntegrasyonSozlesme)
    {
      $this->EntegrasyonSozlesme = $EntegrasyonSozlesme;
      return $this;
    }

    /**
     * @return float
     */
    public function getEvrakSiraNo()
    {
      return $this->EvrakSiraNo;
    }

    /**
     * @param float $EvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEvrakSiraNo($EvrakSiraNo)
    {
      $this->EvrakSiraNo = $EvrakSiraNo;
      return $this;
    }

    /**
     * @return KTahsilatSecenegi
     */
    public function getKapidanOdemeTahsilatTipi()
    {
      return $this->KapidanOdemeTahsilatTipi;
    }

    /**
     * @param KTahsilatSecenegi $KapidanOdemeTahsilatTipi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKapidanOdemeTahsilatTipi($KapidanOdemeTahsilatTipi)
    {
      $this->KapidanOdemeTahsilatTipi = $KapidanOdemeTahsilatTipi;
      return $this;
    }

    /**
     * @return float
     */
    public function getKapidanOdemeTutar()
    {
      return $this->KapidanOdemeTutar;
    }

    /**
     * @param float $KapidanOdemeTutar
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKapidanOdemeTutar($KapidanOdemeTutar)
    {
      $this->KapidanOdemeTutar = $KapidanOdemeTutar;
      return $this;
    }

    /**
     * @return KWebGonderiDurumu
     */
    public function getGonderiDurumu()
    {
      return $this->GonderiDurumu;
    }

    /**
     * @param KWebGonderiDurumu $GonderiDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonderiDurumu($GonderiDurumu)
    {
      $this->GonderiDurumu = $GonderiDurumu;
      return $this;
    }

    /**
     * @return float
     */
    public function getDesi()
    {
      return $this->Desi;
    }

    /**
     * @param float $Desi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setDesi($Desi)
    {
      $this->Desi = $Desi;
      return $this;
    }

    /**
     * @return float
     */
    public function getKg()
    {
      return $this->Kg;
    }

    /**
     * @param float $Kg
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKg($Kg)
    {
      $this->Kg = $Kg;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamDesi()
    {
      return $this->ToplamDesi;
    }

    /**
     * @param float $ToplamDesi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setToplamDesi($ToplamDesi)
    {
      $this->ToplamDesi = $ToplamDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamKg()
    {
      return $this->ToplamKg;
    }

    /**
     * @param float $ToplamKg
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setToplamKg($ToplamKg)
    {
      $this->ToplamKg = $ToplamKg;
      return $this;
    }

    /**
     * @return string
     */
    public function getSahisBirim()
    {
      return $this->SahisBirim;
    }

    /**
     * @param string $SahisBirim
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setSahisBirim($SahisBirim)
    {
      $this->SahisBirim = $SahisBirim;
      return $this;
    }

    /**
     * @return KWebGonderininGelisSekli
     */
    public function getGonderininGelisSekli()
    {
      return $this->GonderininGelisSekli;
    }

    /**
     * @param KWebGonderininGelisSekli $GonderininGelisSekli
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonderininGelisSekli($GonderininGelisSekli)
    {
      $this->GonderininGelisSekli = $GonderininGelisSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getSevkAdresiAdi()
    {
      return $this->SevkAdresiAdi;
    }

    /**
     * @param string $SevkAdresiAdi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setSevkAdresiAdi($SevkAdresiAdi)
    {
      $this->SevkAdresiAdi = $SevkAdresiAdi;
      return $this;
    }

    /**
     * @return KTeslimSekli
     */
    public function getTeslimSekli()
    {
      return $this->TeslimSekli;
    }

    /**
     * @param KTeslimSekli $TeslimSekli
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setTeslimSekli($TeslimSekli)
    {
      $this->TeslimSekli = $TeslimSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonCepTel()
    {
      return $this->GonCepTel;
    }

    /**
     * @param string $GonCepTel
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonCepTel($GonCepTel)
    {
      $this->GonCepTel = $GonCepTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonEmail()
    {
      return $this->GonEmail;
    }

    /**
     * @param string $GonEmail
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonEmail($GonEmail)
    {
      $this->GonEmail = $GonEmail;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonEvTel()
    {
      return $this->GonEvTel;
    }

    /**
     * @param string $GonEvTel
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonEvTel($GonEvTel)
    {
      $this->GonEvTel = $GonEvTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonIsTel()
    {
      return $this->GonIsTel;
    }

    /**
     * @param string $GonIsTel
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonIsTel($GonIsTel)
    {
      $this->GonIsTel = $GonIsTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonVergiDaire()
    {
      return $this->GonVergiDaire;
    }

    /**
     * @param string $GonVergiDaire
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonVergiDaire($GonVergiDaire)
    {
      $this->GonVergiDaire = $GonVergiDaire;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonVergiNo()
    {
      return $this->GonVergiNo;
    }

    /**
     * @param string $GonVergiNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonVergiNo($GonVergiNo)
    {
      $this->GonVergiNo = $GonVergiNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setTasimaSekli($TasimaSekli)
    {
      $this->TasimaSekli = $TasimaSekli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsCokluEvrakSatiri()
    {
      return $this->IsCokluEvrakSatiri;
    }

    /**
     * @param boolean $IsCokluEvrakSatiri
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIsCokluEvrakSatiri($IsCokluEvrakSatiri)
    {
      $this->IsCokluEvrakSatiri = $IsCokluEvrakSatiri;
      return $this;
    }

    /**
     * @return KPersonel
     */
    public function getZimmetlenenPersonel()
    {
      return $this->ZimmetlenenPersonel;
    }

    /**
     * @param KPersonel $ZimmetlenenPersonel
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setZimmetlenenPersonel($ZimmetlenenPersonel)
    {
      $this->ZimmetlenenPersonel = $ZimmetlenenPersonel;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getZimmetSaati()
    {
      if ($this->ZimmetSaati == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->ZimmetSaati);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $ZimmetSaati
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setZimmetSaati(\DateTime $ZimmetSaati)
    {
      $this->ZimmetSaati = $ZimmetSaati->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getBilgiTipi()
    {
      return $this->BilgiTipi;
    }

    /**
     * @param int $BilgiTipi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setBilgiTipi($BilgiTipi)
    {
      $this->BilgiTipi = $BilgiTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrtakBarkotDesi()
    {
      return $this->OrtakBarkotDesi;
    }

    /**
     * @param string $OrtakBarkotDesi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setOrtakBarkotDesi($OrtakBarkotDesi)
    {
      $this->OrtakBarkotDesi = $OrtakBarkotDesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrtakBarkotKg()
    {
      return $this->OrtakBarkotKg;
    }

    /**
     * @param string $OrtakBarkotKg
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setOrtakBarkotKg($OrtakBarkotKg)
    {
      $this->OrtakBarkotKg = $OrtakBarkotKg;
      return $this;
    }

    /**
     * @return string
     */
    public function getWhoPays()
    {
      return $this->WhoPays;
    }

    /**
     * @param string $WhoPays
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setWhoPays($WhoPays)
    {
      $this->WhoPays = $WhoPays;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonMusteri()
    {
      return $this->EntegrasyonMusteri;
    }

    /**
     * @param string $EntegrasyonMusteri
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEntegrasyonMusteri($EntegrasyonMusteri)
    {
      $this->EntegrasyonMusteri = $EntegrasyonMusteri;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsDesiKgUpdate()
    {
      return $this->IsDesiKgUpdate;
    }

    /**
     * @param boolean $IsDesiKgUpdate
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIsDesiKgUpdate($IsDesiKgUpdate)
    {
      $this->IsDesiKgUpdate = $IsDesiKgUpdate;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsBildirildimi()
    {
      return $this->isBildirildimi;
    }

    /**
     * @param int $isBildirildimi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIsBildirildimi($isBildirildimi)
    {
      $this->isBildirildimi = $isBildirildimi;
      return $this;
    }

    /**
     * @return GonderiSekli
     */
    public function getGonderiSekli()
    {
      return $this->GonderiSekli;
    }

    /**
     * @param GonderiSekli $GonderiSekli
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setGonderiSekli($GonderiSekli)
    {
      $this->GonderiSekli = $GonderiSekli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIademi()
    {
      return $this->Iademi;
    }

    /**
     * @param boolean $Iademi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setIademi($Iademi)
    {
      $this->Iademi = $Iademi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKonsolidasyonTakipNumarasi()
    {
      return $this->KonsolidasyonTakipNumarasi;
    }

    /**
     * @param string $KonsolidasyonTakipNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setKonsolidasyonTakipNumarasi($KonsolidasyonTakipNumarasi)
    {
      $this->KonsolidasyonTakipNumarasi = $KonsolidasyonTakipNumarasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getPaletId()
    {
      return $this->PaletId;
    }

    /**
     * @param string $PaletId
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setPaletId($PaletId)
    {
      $this->PaletId = $PaletId;
      return $this;
    }

    /**
     * @return EvrakSonrasiDesiUpdateStatu
     */
    public function getEvrakSonrasiDesiKgUpdate()
    {
      return $this->EvrakSonrasiDesiKgUpdate;
    }

    /**
     * @param EvrakSonrasiDesiUpdateStatu $EvrakSonrasiDesiKgUpdate
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisi
     */
    public function setEvrakSonrasiDesiKgUpdate($EvrakSonrasiDesiKgUpdate)
    {
      $this->EvrakSonrasiDesiKgUpdate = $EvrakSonrasiDesiKgUpdate;
      return $this;
    }

}
