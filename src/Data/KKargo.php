<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKargo extends Entity
{

    /**
     * @var KFaturaPointer $Fatura
     */
    protected $Fatura = null;

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @var string $KapNo
     */
    protected $KapNo = null;

    /**
     * @var KReferansTur $EvrakTur
     */
    protected $EvrakTur = null;

    /**
     * @var KEvrakTurleri $TesFatTuru
     */
    protected $TesFatTuru = null;

    /**
     * @var KCariPointer $GonderenCarisi
     */
    protected $GonderenCarisi = null;

    /**
     * @var KAdresPointer $GonderenAdresi
     */
    protected $GonderenAdresi = null;

    /**
     * @var KCariPointer $AliciCarisi
     */
    protected $AliciCarisi = null;

    /**
     * @var KAdresPointer $AliciAdresi
     */
    protected $AliciAdresi = null;

    /**
     * @var KCariPointer $TeslimEden
     */
    protected $TeslimEden = null;

    /**
     * @var KCariPointer $TeslimAlan
     */
    protected $TeslimAlan = null;

    /**
     * @var string $TeslimatAdres
     */
    protected $TeslimatAdres = null;

    /**
     * @var float $Adet
     */
    protected $Adet = null;

    /**
     * @var KBirimPointer $Birimi
     */
    protected $Birimi = null;

    /**
     * @var float $En
     */
    protected $En = null;

    /**
     * @var float $Boy
     */
    protected $Boy = null;

    /**
     * @var float $Yukseklik
     */
    protected $Yukseklik = null;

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
     * @var string $MusFatSeriNo
     */
    protected $MusFatSeriNo = null;

    /**
     * @var string $MusFatSiraNo
     */
    protected $MusFatSiraNo = null;

    /**
     * @var KargoEvrakTeslimKod $MusFatTeslimKod
     */
    protected $MusFatTeslimKod = null;

    /**
     * @var KKargoPointer $BagliKargo
     */
    protected $BagliKargo = null;

    /**
     * @var KKargoHareketPointer $SonHareket
     */
    protected $SonHareket = null;

    /**
     * @var KargoDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var KTeslimatGirisTur $TeslimatGirisTur
     */
    protected $TeslimatGirisTur = null;

    /**
     * @var KTeslimatDurum $TeslimatDurum
     */
    protected $TeslimatDurum = null;

    /**
     * @var KSubePointer $GonderenSube
     */
    protected $GonderenSube = null;

    /**
     * @var KSubePointer $AliciSube
     */
    protected $AliciSube = null;

    /**
     * @var KSubePointer $SonAktarma
     */
    protected $SonAktarma = null;

    /**
     * @var boolean $IsSonAktarmadanGecti
     */
    protected $IsSonAktarmadanGecti = null;

    /**
     * @var KSubePointer $IlkAktarma
     */
    protected $IlkAktarma = null;

    /**
     * @var boolean $IsIlkAktarmadanGecti
     */
    protected $IsIlkAktarmadanGecti = null;

    /**
     * @var KSubePointer $SerbestVaris
     */
    protected $SerbestVaris = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $ParcaSiraSayi
     */
    protected $ParcaSiraSayi = null;

    /**
     * @var int $Araci_ObjId
     */
    protected $Araci_ObjId = null;

    /**
     * @var KSubePointer $VarisSube
     */
    protected $VarisSube = null;

    /**
     * @var KargoHareketTip $KSH_HareketTip
     */
    protected $KSH_HareketTip = null;

    /**
     * @var \DateTime $KSH_HareketTar
     */
    protected $KSH_HareketTar = null;

    /**
     * @var KAracSeferAyakPointer $KSH_AracSeferAyak
     */
    protected $KSH_AracSeferAyak = null;

    /**
     * @var KSubePointer $KSH_Sube
     */
    protected $KSH_Sube = null;

    /**
     * @var KAracKaraPointer $KSH_Arac
     */
    protected $KSH_Arac = null;

    /**
     * @var KAracSeferPointer $KSH_AracSefer
     */
    protected $KSH_AracSefer = null;

    /**
     * @var string $EvrakSeriNo
     */
    protected $EvrakSeriNo = null;

    /**
     * @var float $EvrakSiraNo
     */
    protected $EvrakSiraNo = null;

    /**
     * @var KIptalDurumu $EvrakIptalDurumu
     */
    protected $EvrakIptalDurumu = null;

    /**
     * @var KSozlesmePointer $Sozlesme
     */
    protected $Sozlesme = null;

    /**
     * @var KKargoTeslimatPointer $Teslimat
     */
    protected $Teslimat = null;

    /**
     * @var KSubePointer $KT_Sube
     */
    protected $KT_Sube = null;

    /**
     * @var KPersonelPointer $KT_Eleman
     */
    protected $KT_Eleman = null;

    /**
     * @var string $KT_Adi
     */
    protected $KT_Adi = null;

    /**
     * @var string $KT_BabaAdi
     */
    protected $KT_BabaAdi = null;

    /**
     * @var string $KT_DogumYeri
     */
    protected $KT_DogumYeri = null;

    /**
     * @var \DateTime $TEFPlanlananTeslimTarihi
     */
    protected $TEFPlanlananTeslimTarihi = null;

    /**
     * @var \DateTime $KT_DogumTar
     */
    protected $KT_DogumTar = null;

    /**
     * @var string $KT_NufusKayitYer
     */
    protected $KT_NufusKayitYer = null;

    /**
     * @var string $KT_KimlikNo
     */
    protected $KT_KimlikNo = null;

    /**
     * @var KimlikTip $KT_KmlkTip
     */
    protected $KT_KmlkTip = null;

    /**
     * @var string $GonderenUnvan
     */
    protected $GonderenUnvan = null;

    /**
     * @var string $GonderenKodu
     */
    protected $GonderenKodu = null;

    /**
     * @var string $AliciUnvan
     */
    protected $AliciUnvan = null;

    /**
     * @var string $AliciKodu
     */
    protected $AliciKodu = null;

    /**
     * @var int $BarkodKopyaNo
     */
    protected $BarkodKopyaNo = null;

    /**
     * @var KSubePointer $IlkGondericiSube
     */
    protected $IlkGondericiSube = null;

    /**
     * @var KSubePointer $IlkVarisSube
     */
    protected $IlkVarisSube = null;

    /**
     * @var KSubePointer $SorumluSube
     */
    protected $SorumluSube = null;

    /**
     * @var KSubePointer $SonIndirenSube
     */
    protected $SonIndirenSube = null;

    /**
     * @var \DateTime $KSH_IndirilmeTar
     */
    protected $KSH_IndirilmeTar = null;

    /**
     * @var int $IsTeslimatGirilebilir
     */
    protected $IsTeslimatGirilebilir = null;

    /**
     * @var int $IsDevirGirilebilir
     */
    protected $IsDevirGirilebilir = null;

    /**
     * @var boolean $IsMobilDagitim
     */
    protected $IsMobilDagitim = null;

    /**
     * @var boolean $IsUcak
     */
    protected $IsUcak = null;

    /**
     * @var boolean $IsHasarIade
     */
    protected $IsHasarIade = null;

    /**
     * @var int $SonIslemNo
     */
    protected $SonIslemNo = null;

    /**
     * @var int $SonRotaNo
     */
    protected $SonRotaNo = null;

    /**
     * @var float $TEFKdvDahilTutar
     */
    protected $TEFKdvDahilTutar = null;

    /**
     * @var float $OtoEn
     */
    protected $OtoEn = null;

    /**
     * @var float $OtoBoy
     */
    protected $OtoBoy = null;

    /**
     * @var float $OtoYukseklik
     */
    protected $OtoYukseklik = null;

    /**
     * @var float $OtoAgirlik
     */
    protected $OtoAgirlik = null;

    /**
     * @var float $OtoDesi
     */
    protected $OtoDesi = null;

    /**
     * @var boolean $IsOtoOlcum
     */
    protected $IsOtoOlcum = null;

    /**
     * @var KEKTuru $IsKeklendi
     */
    protected $IsKeklendi = null;

    /**
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var KPersonelPointer $Kurye
     */
    protected $Kurye = null;

    /**
     * @var boolean $IsIlkAktarmadanGondereciSubeyeGitti
     */
    protected $IsIlkAktarmadanGondereciSubeyeGitti = null;

    /**
     * @var boolean $IsVarisSubedenSonAktarmayaGitti
     */
    protected $IsVarisSubedenSonAktarmayaGitti = null;

    /**
     * @var boolean $IsOzelIzinli
     */
    protected $IsOzelIzinli = null;

    /**
     * @var boolean $IsKataTeslimat
     */
    protected $IsKataTeslimat = null;

    /**
     * @var boolean $IsKapidanTahsilat
     */
    protected $IsKapidanTahsilat = null;

    /**
     * @var boolean $BarkodYazdirildimi
     */
    protected $BarkodYazdirildimi = null;

    /**
     * @var KSubePointer $KekOlcumuYapanAktarma
     */
    protected $KekOlcumuYapanAktarma = null;

    /**
     * @var \DateTime $KekOlcumuTarihi
     */
    protected $KekOlcumuTarihi = null;

    /**
     * @var boolean $ElTerAliciTcOkutmaTipi
     */
    protected $ElTerAliciTcOkutmaTipi = null;

    /**
     * @var string $IadeSubeTel
     */
    protected $IadeSubeTel = null;

    /**
     * @var int $Pudomu
     */
    protected $Pudomu = null;

    /**
     * @var GonderiSekli $GonderiSekli
     */
    protected $GonderiSekli = null;

    /**
     * @var ManifestoTipi $ManifestoTip
     */
    protected $ManifestoTip = null;

    /**
     * @var \DateTime $OperasyonTarihi
     */
    protected $OperasyonTarihi = null;

    /**
     * @var string $GonderenSmsUnvani
     */
    protected $GonderenSmsUnvani = null;

    /**
     * @var boolean $IsGeriCekme
     */
    protected $IsGeriCekme = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KReferansTur $EvrakTur
     * @param KEvrakTurleri $TesFatTuru
     * @param float $Adet
     * @param float $En
     * @param float $Boy
     * @param float $Yukseklik
     * @param float $Desi
     * @param float $Kg
     * @param float $ToplamDesi
     * @param float $ToplamKg
     * @param KargoEvrakTeslimKod $MusFatTeslimKod
     * @param KargoDurum $Durum
     * @param KTeslimatGirisTur $TeslimatGirisTur
     * @param KTeslimatDurum $TeslimatDurum
     * @param boolean $IsSonAktarmadanGecti
     * @param boolean $IsIlkAktarmadanGecti
     * @param int $Araci_ObjId
     * @param KargoHareketTip $KSH_HareketTip
     * @param \DateTime $KSH_HareketTar
     * @param float $EvrakSiraNo
     * @param KIptalDurumu $EvrakIptalDurumu
     * @param \DateTime $TEFPlanlananTeslimTarihi
     * @param \DateTime $KT_DogumTar
     * @param KimlikTip $KT_KmlkTip
     * @param int $BarkodKopyaNo
     * @param \DateTime $KSH_IndirilmeTar
     * @param int $IsTeslimatGirilebilir
     * @param int $IsDevirGirilebilir
     * @param boolean $IsMobilDagitim
     * @param boolean $IsUcak
     * @param boolean $IsHasarIade
     * @param int $SonIslemNo
     * @param int $SonRotaNo
     * @param float $TEFKdvDahilTutar
     * @param float $OtoEn
     * @param float $OtoBoy
     * @param float $OtoYukseklik
     * @param float $OtoAgirlik
     * @param float $OtoDesi
     * @param boolean $IsOtoOlcum
     * @param KEKTuru $IsKeklendi
     * @param boolean $IsIlkAktarmadanGondereciSubeyeGitti
     * @param boolean $IsVarisSubedenSonAktarmayaGitti
     * @param boolean $IsOzelIzinli
     * @param boolean $IsKataTeslimat
     * @param boolean $IsKapidanTahsilat
     * @param boolean $BarkodYazdirildimi
     * @param \DateTime $KekOlcumuTarihi
     * @param boolean $ElTerAliciTcOkutmaTipi
     * @param int $Pudomu
     * @param GonderiSekli $GonderiSekli
     * @param ManifestoTipi $ManifestoTip
     * @param \DateTime $OperasyonTarihi
     * @param boolean $IsGeriCekme
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $EvrakTur, $TesFatTuru, $Adet, $En, $Boy, $Yukseklik, $Desi, $Kg, $ToplamDesi, $ToplamKg, $MusFatTeslimKod, $Durum, $TeslimatGirisTur, $TeslimatDurum, $IsSonAktarmadanGecti, $IsIlkAktarmadanGecti, $Araci_ObjId, $KSH_HareketTip, \DateTime $KSH_HareketTar, $EvrakSiraNo, $EvrakIptalDurumu, \DateTime $TEFPlanlananTeslimTarihi, \DateTime $KT_DogumTar, $KT_KmlkTip, $BarkodKopyaNo, \DateTime $KSH_IndirilmeTar, $IsTeslimatGirilebilir, $IsDevirGirilebilir, $IsMobilDagitim, $IsUcak, $IsHasarIade, $SonIslemNo, $SonRotaNo, $TEFKdvDahilTutar, $OtoEn, $OtoBoy, $OtoYukseklik, $OtoAgirlik, $OtoDesi, $IsOtoOlcum, $IsKeklendi, $IsIlkAktarmadanGondereciSubeyeGitti, $IsVarisSubedenSonAktarmayaGitti, $IsOzelIzinli, $IsKataTeslimat, $IsKapidanTahsilat, $BarkodYazdirildimi, \DateTime $KekOlcumuTarihi, $ElTerAliciTcOkutmaTipi, $Pudomu, $GonderiSekli, $ManifestoTip, \DateTime $OperasyonTarihi, $IsGeriCekme)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->EvrakTur = $EvrakTur;
      $this->TesFatTuru = $TesFatTuru;
      $this->Adet = $Adet;
      $this->En = $En;
      $this->Boy = $Boy;
      $this->Yukseklik = $Yukseklik;
      $this->Desi = $Desi;
      $this->Kg = $Kg;
      $this->ToplamDesi = $ToplamDesi;
      $this->ToplamKg = $ToplamKg;
      $this->MusFatTeslimKod = $MusFatTeslimKod;
      $this->Durum = $Durum;
      $this->TeslimatGirisTur = $TeslimatGirisTur;
      $this->TeslimatDurum = $TeslimatDurum;
      $this->IsSonAktarmadanGecti = $IsSonAktarmadanGecti;
      $this->IsIlkAktarmadanGecti = $IsIlkAktarmadanGecti;
      $this->Araci_ObjId = $Araci_ObjId;
      $this->KSH_HareketTip = $KSH_HareketTip;
      $this->KSH_HareketTar = $KSH_HareketTar->format(\DateTime::ATOM);
      $this->EvrakSiraNo = $EvrakSiraNo;
      $this->EvrakIptalDurumu = $EvrakIptalDurumu;
      $this->TEFPlanlananTeslimTarihi = $TEFPlanlananTeslimTarihi->format(\DateTime::ATOM);
      $this->KT_DogumTar = $KT_DogumTar->format(\DateTime::ATOM);
      $this->KT_KmlkTip = $KT_KmlkTip;
      $this->BarkodKopyaNo = $BarkodKopyaNo;
      $this->KSH_IndirilmeTar = $KSH_IndirilmeTar->format(\DateTime::ATOM);
      $this->IsTeslimatGirilebilir = $IsTeslimatGirilebilir;
      $this->IsDevirGirilebilir = $IsDevirGirilebilir;
      $this->IsMobilDagitim = $IsMobilDagitim;
      $this->IsUcak = $IsUcak;
      $this->IsHasarIade = $IsHasarIade;
      $this->SonIslemNo = $SonIslemNo;
      $this->SonRotaNo = $SonRotaNo;
      $this->TEFKdvDahilTutar = $TEFKdvDahilTutar;
      $this->OtoEn = $OtoEn;
      $this->OtoBoy = $OtoBoy;
      $this->OtoYukseklik = $OtoYukseklik;
      $this->OtoAgirlik = $OtoAgirlik;
      $this->OtoDesi = $OtoDesi;
      $this->IsOtoOlcum = $IsOtoOlcum;
      $this->IsKeklendi = $IsKeklendi;
      $this->IsIlkAktarmadanGondereciSubeyeGitti = $IsIlkAktarmadanGondereciSubeyeGitti;
      $this->IsVarisSubedenSonAktarmayaGitti = $IsVarisSubedenSonAktarmayaGitti;
      $this->IsOzelIzinli = $IsOzelIzinli;
      $this->IsKataTeslimat = $IsKataTeslimat;
      $this->IsKapidanTahsilat = $IsKapidanTahsilat;
      $this->BarkodYazdirildimi = $BarkodYazdirildimi;
      $this->KekOlcumuTarihi = $KekOlcumuTarihi->format(\DateTime::ATOM);
      $this->ElTerAliciTcOkutmaTipi = $ElTerAliciTcOkutmaTipi;
      $this->Pudomu = $Pudomu;
      $this->GonderiSekli = $GonderiSekli;
      $this->ManifestoTip = $ManifestoTip;
      $this->OperasyonTarihi = $OperasyonTarihi->format(\DateTime::ATOM);
      $this->IsGeriCekme = $IsGeriCekme;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getKapNo()
    {
      return $this->KapNo;
    }

    /**
     * @param string $KapNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKapNo($KapNo)
    {
      $this->KapNo = $KapNo;
      return $this;
    }

    /**
     * @return KReferansTur
     */
    public function getEvrakTur()
    {
      return $this->EvrakTur;
    }

    /**
     * @param KReferansTur $EvrakTur
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setEvrakTur($EvrakTur)
    {
      $this->EvrakTur = $EvrakTur;
      return $this;
    }

    /**
     * @return KEvrakTurleri
     */
    public function getTesFatTuru()
    {
      return $this->TesFatTuru;
    }

    /**
     * @param KEvrakTurleri $TesFatTuru
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTesFatTuru($TesFatTuru)
    {
      $this->TesFatTuru = $TesFatTuru;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getGonderenCarisi()
    {
      return $this->GonderenCarisi;
    }

    /**
     * @param KCariPointer $GonderenCarisi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderenCarisi($GonderenCarisi)
    {
      $this->GonderenCarisi = $GonderenCarisi;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getGonderenAdresi()
    {
      return $this->GonderenAdresi;
    }

    /**
     * @param KAdresPointer $GonderenAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderenAdresi($GonderenAdresi)
    {
      $this->GonderenAdresi = $GonderenAdresi;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getAliciCarisi()
    {
      return $this->AliciCarisi;
    }

    /**
     * @param KCariPointer $AliciCarisi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAliciCarisi($AliciCarisi)
    {
      $this->AliciCarisi = $AliciCarisi;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getAliciAdresi()
    {
      return $this->AliciAdresi;
    }

    /**
     * @param KAdresPointer $AliciAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAliciAdresi($AliciAdresi)
    {
      $this->AliciAdresi = $AliciAdresi;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTeslimEden()
    {
      return $this->TeslimEden;
    }

    /**
     * @param KCariPointer $TeslimEden
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTeslimEden($TeslimEden)
    {
      $this->TeslimEden = $TeslimEden;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTeslimAlan()
    {
      return $this->TeslimAlan;
    }

    /**
     * @param KCariPointer $TeslimAlan
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTeslimAlan($TeslimAlan)
    {
      $this->TeslimAlan = $TeslimAlan;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimatAdres()
    {
      return $this->TeslimatAdres;
    }

    /**
     * @param string $TeslimatAdres
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTeslimatAdres($TeslimatAdres)
    {
      $this->TeslimatAdres = $TeslimatAdres;
      return $this;
    }

    /**
     * @return float
     */
    public function getAdet()
    {
      return $this->Adet;
    }

    /**
     * @param float $Adet
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAdet($Adet)
    {
      $this->Adet = $Adet;
      return $this;
    }

    /**
     * @return KBirimPointer
     */
    public function getBirimi()
    {
      return $this->Birimi;
    }

    /**
     * @param KBirimPointer $Birimi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setBirimi($Birimi)
    {
      $this->Birimi = $Birimi;
      return $this;
    }

    /**
     * @return float
     */
    public function getEn()
    {
      return $this->En;
    }

    /**
     * @param float $En
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setEn($En)
    {
      $this->En = $En;
      return $this;
    }

    /**
     * @return float
     */
    public function getBoy()
    {
      return $this->Boy;
    }

    /**
     * @param float $Boy
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setBoy($Boy)
    {
      $this->Boy = $Boy;
      return $this;
    }

    /**
     * @return float
     */
    public function getYukseklik()
    {
      return $this->Yukseklik;
    }

    /**
     * @param float $Yukseklik
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setYukseklik($Yukseklik)
    {
      $this->Yukseklik = $Yukseklik;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setToplamKg($ToplamKg)
    {
      $this->ToplamKg = $ToplamKg;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusFatSeriNo()
    {
      return $this->MusFatSeriNo;
    }

    /**
     * @param string $MusFatSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setMusFatSeriNo($MusFatSeriNo)
    {
      $this->MusFatSeriNo = $MusFatSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusFatSiraNo()
    {
      return $this->MusFatSiraNo;
    }

    /**
     * @param string $MusFatSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setMusFatSiraNo($MusFatSiraNo)
    {
      $this->MusFatSiraNo = $MusFatSiraNo;
      return $this;
    }

    /**
     * @return KargoEvrakTeslimKod
     */
    public function getMusFatTeslimKod()
    {
      return $this->MusFatTeslimKod;
    }

    /**
     * @param KargoEvrakTeslimKod $MusFatTeslimKod
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setMusFatTeslimKod($MusFatTeslimKod)
    {
      $this->MusFatTeslimKod = $MusFatTeslimKod;
      return $this;
    }

    /**
     * @return KKargoPointer
     */
    public function getBagliKargo()
    {
      return $this->BagliKargo;
    }

    /**
     * @param KKargoPointer $BagliKargo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setBagliKargo($BagliKargo)
    {
      $this->BagliKargo = $BagliKargo;
      return $this;
    }

    /**
     * @return KKargoHareketPointer
     */
    public function getSonHareket()
    {
      return $this->SonHareket;
    }

    /**
     * @param KKargoHareketPointer $SonHareket
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSonHareket($SonHareket)
    {
      $this->SonHareket = $SonHareket;
      return $this;
    }

    /**
     * @return KargoDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KargoDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return KTeslimatGirisTur
     */
    public function getTeslimatGirisTur()
    {
      return $this->TeslimatGirisTur;
    }

    /**
     * @param KTeslimatGirisTur $TeslimatGirisTur
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTeslimatGirisTur($TeslimatGirisTur)
    {
      $this->TeslimatGirisTur = $TeslimatGirisTur;
      return $this;
    }

    /**
     * @return KTeslimatDurum
     */
    public function getTeslimatDurum()
    {
      return $this->TeslimatDurum;
    }

    /**
     * @param KTeslimatDurum $TeslimatDurum
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTeslimatDurum($TeslimatDurum)
    {
      $this->TeslimatDurum = $TeslimatDurum;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getGonderenSube()
    {
      return $this->GonderenSube;
    }

    /**
     * @param KSubePointer $GonderenSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderenSube($GonderenSube)
    {
      $this->GonderenSube = $GonderenSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getAliciSube()
    {
      return $this->AliciSube;
    }

    /**
     * @param KSubePointer $AliciSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAliciSube($AliciSube)
    {
      $this->AliciSube = $AliciSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSonAktarma()
    {
      return $this->SonAktarma;
    }

    /**
     * @param KSubePointer $SonAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSonAktarma($SonAktarma)
    {
      $this->SonAktarma = $SonAktarma;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSonAktarmadanGecti()
    {
      return $this->IsSonAktarmadanGecti;
    }

    /**
     * @param boolean $IsSonAktarmadanGecti
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsSonAktarmadanGecti($IsSonAktarmadanGecti)
    {
      $this->IsSonAktarmadanGecti = $IsSonAktarmadanGecti;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getIlkAktarma()
    {
      return $this->IlkAktarma;
    }

    /**
     * @param KSubePointer $IlkAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIlkAktarma($IlkAktarma)
    {
      $this->IlkAktarma = $IlkAktarma;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsIlkAktarmadanGecti()
    {
      return $this->IsIlkAktarmadanGecti;
    }

    /**
     * @param boolean $IsIlkAktarmadanGecti
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsIlkAktarmadanGecti($IsIlkAktarmadanGecti)
    {
      $this->IsIlkAktarmadanGecti = $IsIlkAktarmadanGecti;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSerbestVaris()
    {
      return $this->SerbestVaris;
    }

    /**
     * @param KSubePointer $SerbestVaris
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSerbestVaris($SerbestVaris)
    {
      $this->SerbestVaris = $SerbestVaris;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

    /**
     * @return string
     */
    public function getParcaSiraSayi()
    {
      return $this->ParcaSiraSayi;
    }

    /**
     * @param string $ParcaSiraSayi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setParcaSiraSayi($ParcaSiraSayi)
    {
      $this->ParcaSiraSayi = $ParcaSiraSayi;
      return $this;
    }

    /**
     * @return int
     */
    public function getAraci_ObjId()
    {
      return $this->Araci_ObjId;
    }

    /**
     * @param int $Araci_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAraci_ObjId($Araci_ObjId)
    {
      $this->Araci_ObjId = $Araci_ObjId;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getVarisSube()
    {
      return $this->VarisSube;
    }

    /**
     * @param KSubePointer $VarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setVarisSube($VarisSube)
    {
      $this->VarisSube = $VarisSube;
      return $this;
    }

    /**
     * @return KargoHareketTip
     */
    public function getKSH_HareketTip()
    {
      return $this->KSH_HareketTip;
    }

    /**
     * @param KargoHareketTip $KSH_HareketTip
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_HareketTip($KSH_HareketTip)
    {
      $this->KSH_HareketTip = $KSH_HareketTip;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKSH_HareketTar()
    {
      if ($this->KSH_HareketTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KSH_HareketTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KSH_HareketTar
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_HareketTar(\DateTime $KSH_HareketTar)
    {
      $this->KSH_HareketTar = $KSH_HareketTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KAracSeferAyakPointer
     */
    public function getKSH_AracSeferAyak()
    {
      return $this->KSH_AracSeferAyak;
    }

    /**
     * @param KAracSeferAyakPointer $KSH_AracSeferAyak
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_AracSeferAyak($KSH_AracSeferAyak)
    {
      $this->KSH_AracSeferAyak = $KSH_AracSeferAyak;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getKSH_Sube()
    {
      return $this->KSH_Sube;
    }

    /**
     * @param KSubePointer $KSH_Sube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_Sube($KSH_Sube)
    {
      $this->KSH_Sube = $KSH_Sube;
      return $this;
    }

    /**
     * @return KAracKaraPointer
     */
    public function getKSH_Arac()
    {
      return $this->KSH_Arac;
    }

    /**
     * @param KAracKaraPointer $KSH_Arac
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_Arac($KSH_Arac)
    {
      $this->KSH_Arac = $KSH_Arac;
      return $this;
    }

    /**
     * @return KAracSeferPointer
     */
    public function getKSH_AracSefer()
    {
      return $this->KSH_AracSefer;
    }

    /**
     * @param KAracSeferPointer $KSH_AracSefer
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_AracSefer($KSH_AracSefer)
    {
      $this->KSH_AracSefer = $KSH_AracSefer;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakSeriNo()
    {
      return $this->EvrakSeriNo;
    }

    /**
     * @param string $EvrakSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setEvrakSeriNo($EvrakSeriNo)
    {
      $this->EvrakSeriNo = $EvrakSeriNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setEvrakSiraNo($EvrakSiraNo)
    {
      $this->EvrakSiraNo = $EvrakSiraNo;
      return $this;
    }

    /**
     * @return KIptalDurumu
     */
    public function getEvrakIptalDurumu()
    {
      return $this->EvrakIptalDurumu;
    }

    /**
     * @param KIptalDurumu $EvrakIptalDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setEvrakIptalDurumu($EvrakIptalDurumu)
    {
      $this->EvrakIptalDurumu = $EvrakIptalDurumu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSozlesme($Sozlesme)
    {
      $this->Sozlesme = $Sozlesme;
      return $this;
    }

    /**
     * @return KKargoTeslimatPointer
     */
    public function getTeslimat()
    {
      return $this->Teslimat;
    }

    /**
     * @param KKargoTeslimatPointer $Teslimat
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTeslimat($Teslimat)
    {
      $this->Teslimat = $Teslimat;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getKT_Sube()
    {
      return $this->KT_Sube;
    }

    /**
     * @param KSubePointer $KT_Sube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_Sube($KT_Sube)
    {
      $this->KT_Sube = $KT_Sube;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getKT_Eleman()
    {
      return $this->KT_Eleman;
    }

    /**
     * @param KPersonelPointer $KT_Eleman
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_Eleman($KT_Eleman)
    {
      $this->KT_Eleman = $KT_Eleman;
      return $this;
    }

    /**
     * @return string
     */
    public function getKT_Adi()
    {
      return $this->KT_Adi;
    }

    /**
     * @param string $KT_Adi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_Adi($KT_Adi)
    {
      $this->KT_Adi = $KT_Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKT_BabaAdi()
    {
      return $this->KT_BabaAdi;
    }

    /**
     * @param string $KT_BabaAdi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_BabaAdi($KT_BabaAdi)
    {
      $this->KT_BabaAdi = $KT_BabaAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKT_DogumYeri()
    {
      return $this->KT_DogumYeri;
    }

    /**
     * @param string $KT_DogumYeri
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_DogumYeri($KT_DogumYeri)
    {
      $this->KT_DogumYeri = $KT_DogumYeri;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTEFPlanlananTeslimTarihi()
    {
      if ($this->TEFPlanlananTeslimTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TEFPlanlananTeslimTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TEFPlanlananTeslimTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTEFPlanlananTeslimTarihi(\DateTime $TEFPlanlananTeslimTarihi)
    {
      $this->TEFPlanlananTeslimTarihi = $TEFPlanlananTeslimTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKT_DogumTar()
    {
      if ($this->KT_DogumTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KT_DogumTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KT_DogumTar
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_DogumTar(\DateTime $KT_DogumTar)
    {
      $this->KT_DogumTar = $KT_DogumTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getKT_NufusKayitYer()
    {
      return $this->KT_NufusKayitYer;
    }

    /**
     * @param string $KT_NufusKayitYer
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_NufusKayitYer($KT_NufusKayitYer)
    {
      $this->KT_NufusKayitYer = $KT_NufusKayitYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getKT_KimlikNo()
    {
      return $this->KT_KimlikNo;
    }

    /**
     * @param string $KT_KimlikNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_KimlikNo($KT_KimlikNo)
    {
      $this->KT_KimlikNo = $KT_KimlikNo;
      return $this;
    }

    /**
     * @return KimlikTip
     */
    public function getKT_KmlkTip()
    {
      return $this->KT_KmlkTip;
    }

    /**
     * @param KimlikTip $KT_KmlkTip
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKT_KmlkTip($KT_KmlkTip)
    {
      $this->KT_KmlkTip = $KT_KmlkTip;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderenUnvan($GonderenUnvan)
    {
      $this->GonderenUnvan = $GonderenUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenKodu()
    {
      return $this->GonderenKodu;
    }

    /**
     * @param string $GonderenKodu
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderenKodu($GonderenKodu)
    {
      $this->GonderenKodu = $GonderenKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAliciUnvan($AliciUnvan)
    {
      $this->AliciUnvan = $AliciUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciKodu()
    {
      return $this->AliciKodu;
    }

    /**
     * @param string $AliciKodu
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setAliciKodu($AliciKodu)
    {
      $this->AliciKodu = $AliciKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getBarkodKopyaNo()
    {
      return $this->BarkodKopyaNo;
    }

    /**
     * @param int $BarkodKopyaNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setBarkodKopyaNo($BarkodKopyaNo)
    {
      $this->BarkodKopyaNo = $BarkodKopyaNo;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getIlkGondericiSube()
    {
      return $this->IlkGondericiSube;
    }

    /**
     * @param KSubePointer $IlkGondericiSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIlkGondericiSube($IlkGondericiSube)
    {
      $this->IlkGondericiSube = $IlkGondericiSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getIlkVarisSube()
    {
      return $this->IlkVarisSube;
    }

    /**
     * @param KSubePointer $IlkVarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIlkVarisSube($IlkVarisSube)
    {
      $this->IlkVarisSube = $IlkVarisSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSorumluSube()
    {
      return $this->SorumluSube;
    }

    /**
     * @param KSubePointer $SorumluSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSorumluSube($SorumluSube)
    {
      $this->SorumluSube = $SorumluSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSonIndirenSube()
    {
      return $this->SonIndirenSube;
    }

    /**
     * @param KSubePointer $SonIndirenSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSonIndirenSube($SonIndirenSube)
    {
      $this->SonIndirenSube = $SonIndirenSube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKSH_IndirilmeTar()
    {
      if ($this->KSH_IndirilmeTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KSH_IndirilmeTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KSH_IndirilmeTar
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKSH_IndirilmeTar(\DateTime $KSH_IndirilmeTar)
    {
      $this->KSH_IndirilmeTar = $KSH_IndirilmeTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getIsTeslimatGirilebilir()
    {
      return $this->IsTeslimatGirilebilir;
    }

    /**
     * @param int $IsTeslimatGirilebilir
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsTeslimatGirilebilir($IsTeslimatGirilebilir)
    {
      $this->IsTeslimatGirilebilir = $IsTeslimatGirilebilir;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsDevirGirilebilir()
    {
      return $this->IsDevirGirilebilir;
    }

    /**
     * @param int $IsDevirGirilebilir
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsDevirGirilebilir($IsDevirGirilebilir)
    {
      $this->IsDevirGirilebilir = $IsDevirGirilebilir;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMobilDagitim()
    {
      return $this->IsMobilDagitim;
    }

    /**
     * @param boolean $IsMobilDagitim
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsMobilDagitim($IsMobilDagitim)
    {
      $this->IsMobilDagitim = $IsMobilDagitim;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUcak()
    {
      return $this->IsUcak;
    }

    /**
     * @param boolean $IsUcak
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsUcak($IsUcak)
    {
      $this->IsUcak = $IsUcak;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsHasarIade()
    {
      return $this->IsHasarIade;
    }

    /**
     * @param boolean $IsHasarIade
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsHasarIade($IsHasarIade)
    {
      $this->IsHasarIade = $IsHasarIade;
      return $this;
    }

    /**
     * @return int
     */
    public function getSonIslemNo()
    {
      return $this->SonIslemNo;
    }

    /**
     * @param int $SonIslemNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSonIslemNo($SonIslemNo)
    {
      $this->SonIslemNo = $SonIslemNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getSonRotaNo()
    {
      return $this->SonRotaNo;
    }

    /**
     * @param int $SonRotaNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setSonRotaNo($SonRotaNo)
    {
      $this->SonRotaNo = $SonRotaNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFKdvDahilTutar()
    {
      return $this->TEFKdvDahilTutar;
    }

    /**
     * @param float $TEFKdvDahilTutar
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setTEFKdvDahilTutar($TEFKdvDahilTutar)
    {
      $this->TEFKdvDahilTutar = $TEFKdvDahilTutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getOtoEn()
    {
      return $this->OtoEn;
    }

    /**
     * @param float $OtoEn
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setOtoEn($OtoEn)
    {
      $this->OtoEn = $OtoEn;
      return $this;
    }

    /**
     * @return float
     */
    public function getOtoBoy()
    {
      return $this->OtoBoy;
    }

    /**
     * @param float $OtoBoy
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setOtoBoy($OtoBoy)
    {
      $this->OtoBoy = $OtoBoy;
      return $this;
    }

    /**
     * @return float
     */
    public function getOtoYukseklik()
    {
      return $this->OtoYukseklik;
    }

    /**
     * @param float $OtoYukseklik
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setOtoYukseklik($OtoYukseklik)
    {
      $this->OtoYukseklik = $OtoYukseklik;
      return $this;
    }

    /**
     * @return float
     */
    public function getOtoAgirlik()
    {
      return $this->OtoAgirlik;
    }

    /**
     * @param float $OtoAgirlik
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setOtoAgirlik($OtoAgirlik)
    {
      $this->OtoAgirlik = $OtoAgirlik;
      return $this;
    }

    /**
     * @return float
     */
    public function getOtoDesi()
    {
      return $this->OtoDesi;
    }

    /**
     * @param float $OtoDesi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setOtoDesi($OtoDesi)
    {
      $this->OtoDesi = $OtoDesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsOtoOlcum()
    {
      return $this->IsOtoOlcum;
    }

    /**
     * @param boolean $IsOtoOlcum
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsOtoOlcum($IsOtoOlcum)
    {
      $this->IsOtoOlcum = $IsOtoOlcum;
      return $this;
    }

    /**
     * @return KEKTuru
     */
    public function getIsKeklendi()
    {
      return $this->IsKeklendi;
    }

    /**
     * @param KEKTuru $IsKeklendi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsKeklendi($IsKeklendi)
    {
      $this->IsKeklendi = $IsKeklendi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getKurye()
    {
      return $this->Kurye;
    }

    /**
     * @param KPersonelPointer $Kurye
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKurye($Kurye)
    {
      $this->Kurye = $Kurye;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsIlkAktarmadanGondereciSubeyeGitti()
    {
      return $this->IsIlkAktarmadanGondereciSubeyeGitti;
    }

    /**
     * @param boolean $IsIlkAktarmadanGondereciSubeyeGitti
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsIlkAktarmadanGondereciSubeyeGitti($IsIlkAktarmadanGondereciSubeyeGitti)
    {
      $this->IsIlkAktarmadanGondereciSubeyeGitti = $IsIlkAktarmadanGondereciSubeyeGitti;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsVarisSubedenSonAktarmayaGitti()
    {
      return $this->IsVarisSubedenSonAktarmayaGitti;
    }

    /**
     * @param boolean $IsVarisSubedenSonAktarmayaGitti
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsVarisSubedenSonAktarmayaGitti($IsVarisSubedenSonAktarmayaGitti)
    {
      $this->IsVarisSubedenSonAktarmayaGitti = $IsVarisSubedenSonAktarmayaGitti;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsOzelIzinli()
    {
      return $this->IsOzelIzinli;
    }

    /**
     * @param boolean $IsOzelIzinli
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsOzelIzinli($IsOzelIzinli)
    {
      $this->IsOzelIzinli = $IsOzelIzinli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKataTeslimat()
    {
      return $this->IsKataTeslimat;
    }

    /**
     * @param boolean $IsKataTeslimat
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsKataTeslimat($IsKataTeslimat)
    {
      $this->IsKataTeslimat = $IsKataTeslimat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsKapidanTahsilat($IsKapidanTahsilat)
    {
      $this->IsKapidanTahsilat = $IsKapidanTahsilat;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getBarkodYazdirildimi()
    {
      return $this->BarkodYazdirildimi;
    }

    /**
     * @param boolean $BarkodYazdirildimi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setBarkodYazdirildimi($BarkodYazdirildimi)
    {
      $this->BarkodYazdirildimi = $BarkodYazdirildimi;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getKekOlcumuYapanAktarma()
    {
      return $this->KekOlcumuYapanAktarma;
    }

    /**
     * @param KSubePointer $KekOlcumuYapanAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKekOlcumuYapanAktarma($KekOlcumuYapanAktarma)
    {
      $this->KekOlcumuYapanAktarma = $KekOlcumuYapanAktarma;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKekOlcumuTarihi()
    {
      if ($this->KekOlcumuTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KekOlcumuTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KekOlcumuTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setKekOlcumuTarihi(\DateTime $KekOlcumuTarihi)
    {
      $this->KekOlcumuTarihi = $KekOlcumuTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getElTerAliciTcOkutmaTipi()
    {
      return $this->ElTerAliciTcOkutmaTipi;
    }

    /**
     * @param boolean $ElTerAliciTcOkutmaTipi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setElTerAliciTcOkutmaTipi($ElTerAliciTcOkutmaTipi)
    {
      $this->ElTerAliciTcOkutmaTipi = $ElTerAliciTcOkutmaTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIadeSubeTel()
    {
      return $this->IadeSubeTel;
    }

    /**
     * @param string $IadeSubeTel
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIadeSubeTel($IadeSubeTel)
    {
      $this->IadeSubeTel = $IadeSubeTel;
      return $this;
    }

    /**
     * @return int
     */
    public function getPudomu()
    {
      return $this->Pudomu;
    }

    /**
     * @param int $Pudomu
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setPudomu($Pudomu)
    {
      $this->Pudomu = $Pudomu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderiSekli($GonderiSekli)
    {
      $this->GonderiSekli = $GonderiSekli;
      return $this;
    }

    /**
     * @return ManifestoTipi
     */
    public function getManifestoTip()
    {
      return $this->ManifestoTip;
    }

    /**
     * @param ManifestoTipi $ManifestoTip
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setManifestoTip($ManifestoTip)
    {
      $this->ManifestoTip = $ManifestoTip;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOperasyonTarihi()
    {
      if ($this->OperasyonTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OperasyonTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OperasyonTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setOperasyonTarihi(\DateTime $OperasyonTarihi)
    {
      $this->OperasyonTarihi = $OperasyonTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderenSmsUnvani()
    {
      return $this->GonderenSmsUnvani;
    }

    /**
     * @param string $GonderenSmsUnvani
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setGonderenSmsUnvani($GonderenSmsUnvani)
    {
      $this->GonderenSmsUnvani = $GonderenSmsUnvani;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsGeriCekme()
    {
      return $this->IsGeriCekme;
    }

    /**
     * @param boolean $IsGeriCekme
     * @return \FurkanMeclis\SuratKargo\Data\KKargo
     */
    public function setIsGeriCekme($IsGeriCekme)
    {
      $this->IsGeriCekme = $IsGeriCekme;
      return $this;
    }

}
