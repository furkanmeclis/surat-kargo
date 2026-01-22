<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class TESFAT extends Entity
{

    /**
     * @var string $TEFAciklama
     */
    protected $TEFAciklama = null;

    /**
     * @var string $TEFSeriNo
     */
    protected $TEFSeriNo = null;

    /**
     * @var KEvrakAyarPointer $TEFEvrakAyari
     */
    protected $TEFEvrakAyari = null;

    /**
     * @var float $TEFSiraNo
     */
    protected $TEFSiraNo = null;

    /**
     * @var KSozlesmePointer $TEFSozlesmesi
     */
    protected $TEFSozlesmesi = null;

    /**
     * @var KSozlesmePointer $YFLSozlesmesi
     */
    protected $YFLSozlesmesi = null;

    /**
     * @var KSozlesmePointer $TEFKibrisYurtIciSozlesmesi
     */
    protected $TEFKibrisYurtIciSozlesmesi = null;

    /**
     * @var KSubePointer $TEFGonderenSube
     */
    protected $TEFGonderenSube = null;

    /**
     * @var KCariPointer $TEFGonderenCarisi
     */
    protected $TEFGonderenCarisi = null;

    /**
     * @var KAdresPointer $TEFGonderenAdresi
     */
    protected $TEFGonderenAdresi = null;

    /**
     * @var string $TEFGonderenUnvan
     */
    protected $TEFGonderenUnvan = null;

    /**
     * @var string $TEFGonderenKodu
     */
    protected $TEFGonderenKodu = null;

    /**
     * @var KCariPointer $TEFAliciCarisi
     */
    protected $TEFAliciCarisi = null;

    /**
     * @var KAdresPointer $TEFAliciAdresi
     */
    protected $TEFAliciAdresi = null;

    /**
     * @var string $TEFAliciUnvan
     */
    protected $TEFAliciUnvan = null;

    /**
     * @var string $TEFAliciKodu
     */
    protected $TEFAliciKodu = null;

    /**
     * @var KCariPointer $TEFBorcluCarisi
     */
    protected $TEFBorcluCarisi = null;

    /**
     * @var KAdresPointer $TEFBorcluAdresi
     */
    protected $TEFBorcluAdresi = null;

    /**
     * @var string $TEFBorcluUnvan
     */
    protected $TEFBorcluUnvan = null;

    /**
     * @var KPersonelPointer $KontrolEden
     */
    protected $KontrolEden = null;

    /**
     * @var string $Icerik
     */
    protected $Icerik = null;

    /**
     * @var string $TEFBorcluKodu
     */
    protected $TEFBorcluKodu = null;

    /**
     * @var DovizliTutar $TEFToplamTutar
     */
    protected $TEFToplamTutar = null;

    /**
     * @var DovizliTutar $YFLToplamTutar
     */
    protected $YFLToplamTutar = null;

    /**
     * @var DovizliTutar $TEFKibrisYurtIciToplamTutar
     */
    protected $TEFKibrisYurtIciToplamTutar = null;

    /**
     * @var DovizliTutar $TEFKDVTutar
     */
    protected $TEFKDVTutar = null;

    /**
     * @var DovizliTutar $YFLKDVTutar
     */
    protected $YFLKDVTutar = null;

    /**
     * @var KAraciFirmaHareket $TEFAraciFirmaHareketi
     */
    protected $TEFAraciFirmaHareketi = null;

    /**
     * @var KAraciFirma $TEFAraciFirmaAdi
     */
    protected $TEFAraciFirmaAdi = null;

    /**
     * @var \DateTime $TEFTarih
     */
    protected $TEFTarih = null;

    /**
     * @var \DateTime $TEFPlanlananTeslimTarihi
     */
    protected $TEFPlanlananTeslimTarihi = null;

    /**
     * @var boolean $IsMobilDagitim
     */
    protected $IsMobilDagitim = null;

    /**
     * @var KargoEvrakTeslimKod $TEFTeslimDurumu
     */
    protected $TEFTeslimDurumu = null;

    /**
     * @var KTeslimSekli $TEFTeslimSekli
     */
    protected $TEFTeslimSekli = null;

    /**
     * @var TESFATFiyatTip $TEFFiyatTipi
     */
    protected $TEFFiyatTipi = null;

    /**
     * @var KSubePointer $TEFAliciSube
     */
    protected $TEFAliciSube = null;

    /**
     * @var ArrayOfKSubePointer $TEFAliciSubeVarsaMikroSube
     */
    protected $TEFAliciSubeVarsaMikroSube = null;

    /**
     * @var string $MikroKcaKodu
     */
    protected $MikroKcaKodu = null;

    /**
     * @var string $KuryeDagitimAlani
     */
    protected $KuryeDagitimAlani = null;

    /**
     * @var ArrayOfKFaturaTesellumEkHizmet $TEFEkHizmetler
     */
    protected $TEFEkHizmetler = null;

    /**
     * @var KKargoTeslimatPointer $TEFKargoTeslimat
     */
    protected $TEFKargoTeslimat = null;

    /**
     * @var KDonemPointer $TEFDonemi
     */
    protected $TEFDonemi = null;

    /**
     * @var string $TEFAliciAciklama
     */
    protected $TEFAliciAciklama = null;

    /**
     * @var string $TEFGonderenAciklama
     */
    protected $TEFGonderenAciklama = null;

    /**
     * @var KSubePointer $TEFVarisSubesi
     */
    protected $TEFVarisSubesi = null;

    /**
     * @var boolean $TEFYazdirildiMi
     */
    protected $TEFYazdirildiMi = null;

    /**
     * @var boolean $TEFIptal
     */
    protected $TEFIptal = null;

    /**
     * @var KIptalDurumu $TEFIptalDurumu
     */
    protected $TEFIptalDurumu = null;

    /**
     * @var KEvrakIptalPointer $TEFIptalBilgisi
     */
    protected $TEFIptalBilgisi = null;

    /**
     * @var float $TEFToplamAdet
     */
    protected $TEFToplamAdet = null;

    /**
     * @var float $TEFToplamDesi
     */
    protected $TEFToplamDesi = null;

    /**
     * @var float $TEFToplamKG
     */
    protected $TEFToplamKG = null;

    /**
     * @var KProjePointer $TEFProje
     */
    protected $TEFProje = null;

    /**
     * @var string $TEFMusteriEvrakSeriNo
     */
    protected $TEFMusteriEvrakSeriNo = null;

    /**
     * @var float $TEFMusteriEvrakSiraNo
     */
    protected $TEFMusteriEvrakSiraNo = null;

    /**
     * @var KHizmetPointer $TEFHizmeti
     */
    protected $TEFHizmeti = null;

    /**
     * @var string $TEFKargoTakipNo
     */
    protected $TEFKargoTakipNo = null;

    /**
     * @var DovizTuruPointer $TEFIslemDovizTuru
     */
    protected $TEFIslemDovizTuru = null;

    /**
     * @var KSubePointer $TahsilatSubesi
     */
    protected $TahsilatSubesi = null;

    /**
     * @var KSubePointer $TEFGonderenBolge
     */
    protected $TEFGonderenBolge = null;

    /**
     * @var KSubePointer $TEFAliciBolge
     */
    protected $TEFAliciBolge = null;

    /**
     * @var KSubePointer $TEFTahsilatBolgesi
     */
    protected $TEFTahsilatBolgesi = null;

    /**
     * @var KMaliDurum $TEFMaliDurumu
     */
    protected $TEFMaliDurumu = null;

    /**
     * @var KDesiKgKontrolPointer $KDesiKgKontrol
     */
    protected $KDesiKgKontrol = null;

    /**
     * @var string $TEFKonsimentoNumarasi
     */
    protected $TEFKonsimentoNumarasi = null;

    /**
     * @var float $AraciSirketTutari
     */
    protected $AraciSirketTutari = null;

    /**
     * @var KOdemeSekliSozlesmeIliskisi $TEFOdemeSekliSozlesmeIliskisi
     */
    protected $TEFOdemeSekliSozlesmeIliskisi = null;

    /**
     * @var boolean $Iskutu
     */
    protected $Iskutu = null;

    /**
     * @var KAracTuru $KargoTasinmaSekli
     */
    protected $KargoTasinmaSekli = null;

    /**
     * @var KGonderimSekli $KargoGonderimSekli
     */
    protected $KargoGonderimSekli = null;

    /**
     * @var string $WebSiparisKodu
     */
    protected $WebSiparisKodu = null;

    /**
     * @var GonderiKaynak $P261910Adet
     */
    protected $P261910Adet = null;

    /**
     * @var int $Pudomu
     */
    protected $Pudomu = null;

    /**
     * @var boolean $SonrakiGunSmsGitsin
     */
    protected $SonrakiGunSmsGitsin = null;

    /**
     * @var DovizliTutar $TEFHammaliyeTutar
     */
    protected $TEFHammaliyeTutar = null;

    /**
     * @var KPazarlamaciPointer $Pazarlamaci
     */
    protected $Pazarlamaci = null;

    /**
     * @var DovizliTutar $TahsilatTutar
     */
    protected $TahsilatTutar = null;

    /**
     * @var boolean $TahsilEdildimi
     */
    protected $TahsilEdildimi = null;

    /**
     * @var ArrayOfKTesFatProforma $ProformaSatirlar
     */
    protected $ProformaSatirlar = null;

    /**
     * @var float $KapidanTahsilatTutari
     */
    protected $KapidanTahsilatTutari = null;

    /**
     * @var boolean $IsKapidanTahsilatFaturasi
     */
    protected $IsKapidanTahsilatFaturasi = null;

    /**
     * @var boolean $IsMusteriTahsil
     */
    protected $IsMusteriTahsil = null;

    /**
     * @var KKOCariHareketiPointer $KOCariHareketi
     */
    protected $KOCariHareketi = null;

    /**
     * @var \DateTime $KOPosCozumTarihi
     */
    protected $KOPosCozumTarihi = null;

    /**
     * @var boolean $IsGitGelEvrak
     */
    protected $IsGitGelEvrak = null;

    /**
     * @var boolean $IsGitGelDonusEvrak
     */
    protected $IsGitGelDonusEvrak = null;

    /**
     * @var DovizliTutar $TEFErkenOdemeUcreti
     */
    protected $TEFErkenOdemeUcreti = null;

    /**
     * @var boolean $IsKoPOS
     */
    protected $IsKoPOS = null;

    /**
     * @var boolean $IsPosTaksit
     */
    protected $IsPosTaksit = null;

    /**
     * @var string $MusteriSatisKodu
     */
    protected $MusteriSatisKodu = null;

    /**
     * @var KMusteriEntegrasyon $MusteriEntegrasyonForSender
     */
    protected $MusteriEntegrasyonForSender = null;

    /**
     * @var KMusteriEntegrasyon $MusteriEntegrasyonForReceiver
     */
    protected $MusteriEntegrasyonForReceiver = null;

    /**
     * @var boolean $IsMusteriEntegrasyon
     */
    protected $IsMusteriEntegrasyon = null;

    /**
     * @var int $MusteriEntegrasyonInitGonderenAdresObjId
     */
    protected $MusteriEntegrasyonInitGonderenAdresObjId = null;

    /**
     * @var int $MusteriEntegrasyonInitAliciAdresObjId
     */
    protected $MusteriEntegrasyonInitAliciAdresObjId = null;

    /**
     * @var KGenericMusteriEntegrasyonTanim $MusteriEntegrasyonTanim
     */
    protected $MusteriEntegrasyonTanim = null;

    /**
     * @var MusteriEntegrasyonOdemeSekli $MusteriEntegrasyonOdemeSekli
     */
    protected $MusteriEntegrasyonOdemeSekli = null;

    /**
     * @var KWebGonderiGirisiPointer $SanalSube
     */
    protected $SanalSube = null;

    /**
     * @var N11OdemeSekli $N11OdemeSekli
     */
    protected $N11OdemeSekli = null;

    /**
     * @var boolean $ForTest
     */
    protected $ForTest = null;

    /**
     * @var float $SozlesmeArtisOrani
     */
    protected $SozlesmeArtisOrani = null;

    /**
     * @var float $SozlesmeArtisOranTutari
     */
    protected $SozlesmeArtisOranTutari = null;

    /**
     * @var boolean $IsSelfServiceEvrak
     */
    protected $IsSelfServiceEvrak = null;

    /**
     * @var KTahsilatSecenegi $TEFTahsilatSecenegi
     */
    protected $TEFTahsilatSecenegi = null;

    /**
     * @var ArrayOfKKargo $Kargolar
     */
    protected $Kargolar = null;

    /**
     * @var DovizliTutar $TEFEphTutar
     */
    protected $TEFEphTutar = null;

    /**
     * @var DovizliTutar $YFLEphTutar
     */
    protected $YFLEphTutar = null;

    /**
     * @var DovizliTutar $TEFEphKDVTutar
     */
    protected $TEFEphKDVTutar = null;

    /**
     * @var DovizliTutar $YFLEphKDVTutar
     */
    protected $YFLEphKDVTutar = null;

    /**
     * @var KYurtDisiFirmaTanimlamaPointer $Firma
     */
    protected $Firma = null;

    /**
     * @var boolean $IsYurtdisi
     */
    protected $IsYurtdisi = null;

    /**
     * @var string $GonderenSmsUnvani
     */
    protected $GonderenSmsUnvani = null;

    /**
     * @var WebMusteriEntegrasyon $WebMusteriEntegrasyon
     */
    protected $WebMusteriEntegrasyon = null;

    /**
     * @var boolean $IadeGonderimi
     */
    protected $IadeGonderimi = null;

    /**
     * @var string $KonsolidasyonTakipNumarasi
     */
    protected $KonsolidasyonTakipNumarasi = null;

    /**
     * @var float $TEFEkHizmetToplamTutar
     */
    protected $TEFEkHizmetToplamTutar = null;

    /**
     * @var float $YFLEkHizmetToplamTutar
     */
    protected $YFLEkHizmetToplamTutar = null;

    /**
     * @var GonderiSekli $GonderiSekli
     */
    protected $GonderiSekli = null;

    /**
     * @var string $OzelIzinliKargoSifresi
     */
    protected $OzelIzinliKargoSifresi = null;

    /**
     * @var boolean $IsOzelIzinliKargo
     */
    protected $IsOzelIzinliKargo = null;

    /**
     * @var boolean $IsKataTeslimatKargo
     */
    protected $IsKataTeslimatKargo = null;

    /**
     * @var ArrayOfPaketZimmet $PaketListesi
     */
    protected $PaketListesi = null;

    /**
     * @var ArrayOfKCariSozlesmeAnalizRaporu $CariSozlesmeAnalizRaporu
     */
    protected $CariSozlesmeAnalizRaporu = null;

    /**
     * @var string $TeslimatNumarasi
     */
    protected $TeslimatNumarasi = null;

    /**
     * @var string $TeslimSubeKodu
     */
    protected $TeslimSubeKodu = null;

    /**
     * @var int $ReferansDesi
     */
    protected $ReferansDesi = null;

    /**
     * @var \DateTime $TEFPlanlananPosValorTarihi
     */
    protected $TEFPlanlananPosValorTarihi = null;

    /**
     * @var \DateTime $TEFPlanlananNakitValorTarihi
     */
    protected $TEFPlanlananNakitValorTarihi = null;

    /**
     * @var \DateTime $TEFGercekValorTarihi
     */
    protected $TEFGercekValorTarihi = null;

    /**
     * @var string $TEFMobilDagitimGunleri
     */
    protected $TEFMobilDagitimGunleri = null;

    /**
     * @var float $Matrah
     */
    protected $Matrah = null;

    /**
     * @var float $TEFKDVOrani
     */
    protected $TEFKDVOrani = null;

    /**
     * @var boolean $GetIsKapidanTahsilat
     */
    protected $GetIsKapidanTahsilat = null;

    /**
     * @var boolean $GetIsMusteriTahsil
     */
    protected $GetIsMusteriTahsil = null;

    /**
     * @var GonderenSubeCalismaSekli $GonderenSubeCalismaSekli
     */
    protected $GonderenSubeCalismaSekli = null;

    /**
     * @var int $IsAdreseTeslimDisi
     */
    protected $IsAdreseTeslimDisi = null;

    /**
     * @var float $MatrahiHesapla
     */
    protected $MatrahiHesapla = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $TEFSiraNo
     * @param KAraciFirma $TEFAraciFirmaAdi
     * @param \DateTime $TEFTarih
     * @param \DateTime $TEFPlanlananTeslimTarihi
     * @param boolean $IsMobilDagitim
     * @param KargoEvrakTeslimKod $TEFTeslimDurumu
     * @param KTeslimSekli $TEFTeslimSekli
     * @param TESFATFiyatTip $TEFFiyatTipi
     * @param boolean $TEFYazdirildiMi
     * @param boolean $TEFIptal
     * @param KIptalDurumu $TEFIptalDurumu
     * @param float $TEFToplamAdet
     * @param float $TEFToplamDesi
     * @param float $TEFToplamKG
     * @param float $TEFMusteriEvrakSiraNo
     * @param KMaliDurum $TEFMaliDurumu
     * @param float $AraciSirketTutari
     * @param KOdemeSekliSozlesmeIliskisi $TEFOdemeSekliSozlesmeIliskisi
     * @param boolean $Iskutu
     * @param KAracTuru $KargoTasinmaSekli
     * @param KGonderimSekli $KargoGonderimSekli
     * @param GonderiKaynak $P261910Adet
     * @param int $Pudomu
     * @param boolean $SonrakiGunSmsGitsin
     * @param boolean $TahsilEdildimi
     * @param float $KapidanTahsilatTutari
     * @param boolean $IsKapidanTahsilatFaturasi
     * @param boolean $IsMusteriTahsil
     * @param \DateTime $KOPosCozumTarihi
     * @param boolean $IsGitGelEvrak
     * @param boolean $IsGitGelDonusEvrak
     * @param boolean $IsKoPOS
     * @param boolean $IsPosTaksit
     * @param boolean $IsMusteriEntegrasyon
     * @param int $MusteriEntegrasyonInitGonderenAdresObjId
     * @param int $MusteriEntegrasyonInitAliciAdresObjId
     * @param MusteriEntegrasyonOdemeSekli $MusteriEntegrasyonOdemeSekli
     * @param N11OdemeSekli $N11OdemeSekli
     * @param boolean $ForTest
     * @param float $SozlesmeArtisOrani
     * @param float $SozlesmeArtisOranTutari
     * @param boolean $IsSelfServiceEvrak
     * @param KTahsilatSecenegi $TEFTahsilatSecenegi
     * @param boolean $IsYurtdisi
     * @param WebMusteriEntegrasyon $WebMusteriEntegrasyon
     * @param boolean $IadeGonderimi
     * @param float $TEFEkHizmetToplamTutar
     * @param float $YFLEkHizmetToplamTutar
     * @param GonderiSekli $GonderiSekli
     * @param boolean $IsOzelIzinliKargo
     * @param boolean $IsKataTeslimatKargo
     * @param int $ReferansDesi
     * @param \DateTime $TEFPlanlananPosValorTarihi
     * @param \DateTime $TEFPlanlananNakitValorTarihi
     * @param \DateTime $TEFGercekValorTarihi
     * @param float $Matrah
     * @param float $TEFKDVOrani
     * @param boolean $GetIsKapidanTahsilat
     * @param boolean $GetIsMusteriTahsil
     * @param GonderenSubeCalismaSekli $GonderenSubeCalismaSekli
     * @param int $IsAdreseTeslimDisi
     * @param float $MatrahiHesapla
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TEFSiraNo, $TEFAraciFirmaAdi, \DateTime $TEFTarih, \DateTime $TEFPlanlananTeslimTarihi, $IsMobilDagitim, $TEFTeslimDurumu, $TEFTeslimSekli, $TEFFiyatTipi, $TEFYazdirildiMi, $TEFIptal, $TEFIptalDurumu, $TEFToplamAdet, $TEFToplamDesi, $TEFToplamKG, $TEFMusteriEvrakSiraNo, $TEFMaliDurumu, $AraciSirketTutari, $TEFOdemeSekliSozlesmeIliskisi, $Iskutu, $KargoTasinmaSekli, $KargoGonderimSekli, $P261910Adet, $Pudomu, $SonrakiGunSmsGitsin, $TahsilEdildimi, $KapidanTahsilatTutari, $IsKapidanTahsilatFaturasi, $IsMusteriTahsil, \DateTime $KOPosCozumTarihi, $IsGitGelEvrak, $IsGitGelDonusEvrak, $IsKoPOS, $IsPosTaksit, $IsMusteriEntegrasyon, $MusteriEntegrasyonInitGonderenAdresObjId, $MusteriEntegrasyonInitAliciAdresObjId, $MusteriEntegrasyonOdemeSekli, $N11OdemeSekli, $ForTest, $SozlesmeArtisOrani, $SozlesmeArtisOranTutari, $IsSelfServiceEvrak, $TEFTahsilatSecenegi, $IsYurtdisi, $WebMusteriEntegrasyon, $IadeGonderimi, $TEFEkHizmetToplamTutar, $YFLEkHizmetToplamTutar, $GonderiSekli, $IsOzelIzinliKargo, $IsKataTeslimatKargo, $ReferansDesi, \DateTime $TEFPlanlananPosValorTarihi, \DateTime $TEFPlanlananNakitValorTarihi, \DateTime $TEFGercekValorTarihi, $Matrah, $TEFKDVOrani, $GetIsKapidanTahsilat, $GetIsMusteriTahsil, $GonderenSubeCalismaSekli, $IsAdreseTeslimDisi, $MatrahiHesapla)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TEFSiraNo = $TEFSiraNo;
      $this->TEFAraciFirmaAdi = $TEFAraciFirmaAdi;
      $this->TEFTarih = $TEFTarih->format(\DateTime::ATOM);
      $this->TEFPlanlananTeslimTarihi = $TEFPlanlananTeslimTarihi->format(\DateTime::ATOM);
      $this->IsMobilDagitim = $IsMobilDagitim;
      $this->TEFTeslimDurumu = $TEFTeslimDurumu;
      $this->TEFTeslimSekli = $TEFTeslimSekli;
      $this->TEFFiyatTipi = $TEFFiyatTipi;
      $this->TEFYazdirildiMi = $TEFYazdirildiMi;
      $this->TEFIptal = $TEFIptal;
      $this->TEFIptalDurumu = $TEFIptalDurumu;
      $this->TEFToplamAdet = $TEFToplamAdet;
      $this->TEFToplamDesi = $TEFToplamDesi;
      $this->TEFToplamKG = $TEFToplamKG;
      $this->TEFMusteriEvrakSiraNo = $TEFMusteriEvrakSiraNo;
      $this->TEFMaliDurumu = $TEFMaliDurumu;
      $this->AraciSirketTutari = $AraciSirketTutari;
      $this->TEFOdemeSekliSozlesmeIliskisi = $TEFOdemeSekliSozlesmeIliskisi;
      $this->Iskutu = $Iskutu;
      $this->KargoTasinmaSekli = $KargoTasinmaSekli;
      $this->KargoGonderimSekli = $KargoGonderimSekli;
      $this->P261910Adet = $P261910Adet;
      $this->Pudomu = $Pudomu;
      $this->SonrakiGunSmsGitsin = $SonrakiGunSmsGitsin;
      $this->TahsilEdildimi = $TahsilEdildimi;
      $this->KapidanTahsilatTutari = $KapidanTahsilatTutari;
      $this->IsKapidanTahsilatFaturasi = $IsKapidanTahsilatFaturasi;
      $this->IsMusteriTahsil = $IsMusteriTahsil;
      $this->KOPosCozumTarihi = $KOPosCozumTarihi->format(\DateTime::ATOM);
      $this->IsGitGelEvrak = $IsGitGelEvrak;
      $this->IsGitGelDonusEvrak = $IsGitGelDonusEvrak;
      $this->IsKoPOS = $IsKoPOS;
      $this->IsPosTaksit = $IsPosTaksit;
      $this->IsMusteriEntegrasyon = $IsMusteriEntegrasyon;
      $this->MusteriEntegrasyonInitGonderenAdresObjId = $MusteriEntegrasyonInitGonderenAdresObjId;
      $this->MusteriEntegrasyonInitAliciAdresObjId = $MusteriEntegrasyonInitAliciAdresObjId;
      $this->MusteriEntegrasyonOdemeSekli = $MusteriEntegrasyonOdemeSekli;
      $this->N11OdemeSekli = $N11OdemeSekli;
      $this->ForTest = $ForTest;
      $this->SozlesmeArtisOrani = $SozlesmeArtisOrani;
      $this->SozlesmeArtisOranTutari = $SozlesmeArtisOranTutari;
      $this->IsSelfServiceEvrak = $IsSelfServiceEvrak;
      $this->TEFTahsilatSecenegi = $TEFTahsilatSecenegi;
      $this->IsYurtdisi = $IsYurtdisi;
      $this->WebMusteriEntegrasyon = $WebMusteriEntegrasyon;
      $this->IadeGonderimi = $IadeGonderimi;
      $this->TEFEkHizmetToplamTutar = $TEFEkHizmetToplamTutar;
      $this->YFLEkHizmetToplamTutar = $YFLEkHizmetToplamTutar;
      $this->GonderiSekli = $GonderiSekli;
      $this->IsOzelIzinliKargo = $IsOzelIzinliKargo;
      $this->IsKataTeslimatKargo = $IsKataTeslimatKargo;
      $this->ReferansDesi = $ReferansDesi;
      $this->TEFPlanlananPosValorTarihi = $TEFPlanlananPosValorTarihi->format(\DateTime::ATOM);
      $this->TEFPlanlananNakitValorTarihi = $TEFPlanlananNakitValorTarihi->format(\DateTime::ATOM);
      $this->TEFGercekValorTarihi = $TEFGercekValorTarihi->format(\DateTime::ATOM);
      $this->Matrah = $Matrah;
      $this->TEFKDVOrani = $TEFKDVOrani;
      $this->GetIsKapidanTahsilat = $GetIsKapidanTahsilat;
      $this->GetIsMusteriTahsil = $GetIsMusteriTahsil;
      $this->GonderenSubeCalismaSekli = $GonderenSubeCalismaSekli;
      $this->IsAdreseTeslimDisi = $IsAdreseTeslimDisi;
      $this->MatrahiHesapla = $MatrahiHesapla;
    }

    /**
     * @return string
     */
    public function getTEFAciklama()
    {
      return $this->TEFAciklama;
    }

    /**
     * @param string $TEFAciklama
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAciklama($TEFAciklama)
    {
      $this->TEFAciklama = $TEFAciklama;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFSeriNo($TEFSeriNo)
    {
      $this->TEFSeriNo = $TEFSeriNo;
      return $this;
    }

    /**
     * @return KEvrakAyarPointer
     */
    public function getTEFEvrakAyari()
    {
      return $this->TEFEvrakAyari;
    }

    /**
     * @param KEvrakAyarPointer $TEFEvrakAyari
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFEvrakAyari($TEFEvrakAyari)
    {
      $this->TEFEvrakAyari = $TEFEvrakAyari;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFSiraNo()
    {
      return $this->TEFSiraNo;
    }

    /**
     * @param float $TEFSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFSiraNo($TEFSiraNo)
    {
      $this->TEFSiraNo = $TEFSiraNo;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getTEFSozlesmesi()
    {
      return $this->TEFSozlesmesi;
    }

    /**
     * @param KSozlesmePointer $TEFSozlesmesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFSozlesmesi($TEFSozlesmesi)
    {
      $this->TEFSozlesmesi = $TEFSozlesmesi;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getYFLSozlesmesi()
    {
      return $this->YFLSozlesmesi;
    }

    /**
     * @param KSozlesmePointer $YFLSozlesmesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setYFLSozlesmesi($YFLSozlesmesi)
    {
      $this->YFLSozlesmesi = $YFLSozlesmesi;
      return $this;
    }

    /**
     * @return KSozlesmePointer
     */
    public function getTEFKibrisYurtIciSozlesmesi()
    {
      return $this->TEFKibrisYurtIciSozlesmesi;
    }

    /**
     * @param KSozlesmePointer $TEFKibrisYurtIciSozlesmesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKibrisYurtIciSozlesmesi($TEFKibrisYurtIciSozlesmesi)
    {
      $this->TEFKibrisYurtIciSozlesmesi = $TEFKibrisYurtIciSozlesmesi;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTEFGonderenSube()
    {
      return $this->TEFGonderenSube;
    }

    /**
     * @param KSubePointer $TEFGonderenSube
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenSube($TEFGonderenSube)
    {
      $this->TEFGonderenSube = $TEFGonderenSube;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTEFGonderenCarisi()
    {
      return $this->TEFGonderenCarisi;
    }

    /**
     * @param KCariPointer $TEFGonderenCarisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenCarisi($TEFGonderenCarisi)
    {
      $this->TEFGonderenCarisi = $TEFGonderenCarisi;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getTEFGonderenAdresi()
    {
      return $this->TEFGonderenAdresi;
    }

    /**
     * @param KAdresPointer $TEFGonderenAdresi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenAdresi($TEFGonderenAdresi)
    {
      $this->TEFGonderenAdresi = $TEFGonderenAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFGonderenUnvan()
    {
      return $this->TEFGonderenUnvan;
    }

    /**
     * @param string $TEFGonderenUnvan
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenUnvan($TEFGonderenUnvan)
    {
      $this->TEFGonderenUnvan = $TEFGonderenUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFGonderenKodu()
    {
      return $this->TEFGonderenKodu;
    }

    /**
     * @param string $TEFGonderenKodu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenKodu($TEFGonderenKodu)
    {
      $this->TEFGonderenKodu = $TEFGonderenKodu;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTEFAliciCarisi()
    {
      return $this->TEFAliciCarisi;
    }

    /**
     * @param KCariPointer $TEFAliciCarisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciCarisi($TEFAliciCarisi)
    {
      $this->TEFAliciCarisi = $TEFAliciCarisi;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getTEFAliciAdresi()
    {
      return $this->TEFAliciAdresi;
    }

    /**
     * @param KAdresPointer $TEFAliciAdresi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciAdresi($TEFAliciAdresi)
    {
      $this->TEFAliciAdresi = $TEFAliciAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFAliciUnvan()
    {
      return $this->TEFAliciUnvan;
    }

    /**
     * @param string $TEFAliciUnvan
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciUnvan($TEFAliciUnvan)
    {
      $this->TEFAliciUnvan = $TEFAliciUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFAliciKodu()
    {
      return $this->TEFAliciKodu;
    }

    /**
     * @param string $TEFAliciKodu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciKodu($TEFAliciKodu)
    {
      $this->TEFAliciKodu = $TEFAliciKodu;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getTEFBorcluCarisi()
    {
      return $this->TEFBorcluCarisi;
    }

    /**
     * @param KCariPointer $TEFBorcluCarisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFBorcluCarisi($TEFBorcluCarisi)
    {
      $this->TEFBorcluCarisi = $TEFBorcluCarisi;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getTEFBorcluAdresi()
    {
      return $this->TEFBorcluAdresi;
    }

    /**
     * @param KAdresPointer $TEFBorcluAdresi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFBorcluAdresi($TEFBorcluAdresi)
    {
      $this->TEFBorcluAdresi = $TEFBorcluAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFBorcluUnvan()
    {
      return $this->TEFBorcluUnvan;
    }

    /**
     * @param string $TEFBorcluUnvan
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFBorcluUnvan($TEFBorcluUnvan)
    {
      $this->TEFBorcluUnvan = $TEFBorcluUnvan;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getKontrolEden()
    {
      return $this->KontrolEden;
    }

    /**
     * @param KPersonelPointer $KontrolEden
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKontrolEden($KontrolEden)
    {
      $this->KontrolEden = $KontrolEden;
      return $this;
    }

    /**
     * @return string
     */
    public function getIcerik()
    {
      return $this->Icerik;
    }

    /**
     * @param string $Icerik
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIcerik($Icerik)
    {
      $this->Icerik = $Icerik;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFBorcluKodu()
    {
      return $this->TEFBorcluKodu;
    }

    /**
     * @param string $TEFBorcluKodu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFBorcluKodu($TEFBorcluKodu)
    {
      $this->TEFBorcluKodu = $TEFBorcluKodu;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFToplamTutar()
    {
      return $this->TEFToplamTutar;
    }

    /**
     * @param DovizliTutar $TEFToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFToplamTutar($TEFToplamTutar)
    {
      $this->TEFToplamTutar = $TEFToplamTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLToplamTutar()
    {
      return $this->YFLToplamTutar;
    }

    /**
     * @param DovizliTutar $YFLToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setYFLToplamTutar($YFLToplamTutar)
    {
      $this->YFLToplamTutar = $YFLToplamTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFKibrisYurtIciToplamTutar()
    {
      return $this->TEFKibrisYurtIciToplamTutar;
    }

    /**
     * @param DovizliTutar $TEFKibrisYurtIciToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKibrisYurtIciToplamTutar($TEFKibrisYurtIciToplamTutar)
    {
      $this->TEFKibrisYurtIciToplamTutar = $TEFKibrisYurtIciToplamTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFKDVTutar()
    {
      return $this->TEFKDVTutar;
    }

    /**
     * @param DovizliTutar $TEFKDVTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKDVTutar($TEFKDVTutar)
    {
      $this->TEFKDVTutar = $TEFKDVTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLKDVTutar()
    {
      return $this->YFLKDVTutar;
    }

    /**
     * @param DovizliTutar $YFLKDVTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setYFLKDVTutar($YFLKDVTutar)
    {
      $this->YFLKDVTutar = $YFLKDVTutar;
      return $this;
    }

    /**
     * @return KAraciFirmaHareket
     */
    public function getTEFAraciFirmaHareketi()
    {
      return $this->TEFAraciFirmaHareketi;
    }

    /**
     * @param KAraciFirmaHareket $TEFAraciFirmaHareketi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAraciFirmaHareketi($TEFAraciFirmaHareketi)
    {
      $this->TEFAraciFirmaHareketi = $TEFAraciFirmaHareketi;
      return $this;
    }

    /**
     * @return KAraciFirma
     */
    public function getTEFAraciFirmaAdi()
    {
      return $this->TEFAraciFirmaAdi;
    }

    /**
     * @param KAraciFirma $TEFAraciFirmaAdi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAraciFirmaAdi($TEFAraciFirmaAdi)
    {
      $this->TEFAraciFirmaAdi = $TEFAraciFirmaAdi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTEFTarih()
    {
      if ($this->TEFTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TEFTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TEFTarih
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFTarih(\DateTime $TEFTarih)
    {
      $this->TEFTarih = $TEFTarih->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFPlanlananTeslimTarihi(\DateTime $TEFPlanlananTeslimTarihi)
    {
      $this->TEFPlanlananTeslimTarihi = $TEFPlanlananTeslimTarihi->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsMobilDagitim($IsMobilDagitim)
    {
      $this->IsMobilDagitim = $IsMobilDagitim;
      return $this;
    }

    /**
     * @return KargoEvrakTeslimKod
     */
    public function getTEFTeslimDurumu()
    {
      return $this->TEFTeslimDurumu;
    }

    /**
     * @param KargoEvrakTeslimKod $TEFTeslimDurumu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFTeslimDurumu($TEFTeslimDurumu)
    {
      $this->TEFTeslimDurumu = $TEFTeslimDurumu;
      return $this;
    }

    /**
     * @return KTeslimSekli
     */
    public function getTEFTeslimSekli()
    {
      return $this->TEFTeslimSekli;
    }

    /**
     * @param KTeslimSekli $TEFTeslimSekli
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFTeslimSekli($TEFTeslimSekli)
    {
      $this->TEFTeslimSekli = $TEFTeslimSekli;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFFiyatTipi($TEFFiyatTipi)
    {
      $this->TEFFiyatTipi = $TEFFiyatTipi;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTEFAliciSube()
    {
      return $this->TEFAliciSube;
    }

    /**
     * @param KSubePointer $TEFAliciSube
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciSube($TEFAliciSube)
    {
      $this->TEFAliciSube = $TEFAliciSube;
      return $this;
    }

    /**
     * @return ArrayOfKSubePointer
     */
    public function getTEFAliciSubeVarsaMikroSube()
    {
      return $this->TEFAliciSubeVarsaMikroSube;
    }

    /**
     * @param ArrayOfKSubePointer $TEFAliciSubeVarsaMikroSube
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciSubeVarsaMikroSube($TEFAliciSubeVarsaMikroSube)
    {
      $this->TEFAliciSubeVarsaMikroSube = $TEFAliciSubeVarsaMikroSube;
      return $this;
    }

    /**
     * @return string
     */
    public function getMikroKcaKodu()
    {
      return $this->MikroKcaKodu;
    }

    /**
     * @param string $MikroKcaKodu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMikroKcaKodu($MikroKcaKodu)
    {
      $this->MikroKcaKodu = $MikroKcaKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKuryeDagitimAlani()
    {
      return $this->KuryeDagitimAlani;
    }

    /**
     * @param string $KuryeDagitimAlani
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKuryeDagitimAlani($KuryeDagitimAlani)
    {
      $this->KuryeDagitimAlani = $KuryeDagitimAlani;
      return $this;
    }

    /**
     * @return ArrayOfKFaturaTesellumEkHizmet
     */
    public function getTEFEkHizmetler()
    {
      return $this->TEFEkHizmetler;
    }

    /**
     * @param ArrayOfKFaturaTesellumEkHizmet $TEFEkHizmetler
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFEkHizmetler($TEFEkHizmetler)
    {
      $this->TEFEkHizmetler = $TEFEkHizmetler;
      return $this;
    }

    /**
     * @return KKargoTeslimatPointer
     */
    public function getTEFKargoTeslimat()
    {
      return $this->TEFKargoTeslimat;
    }

    /**
     * @param KKargoTeslimatPointer $TEFKargoTeslimat
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKargoTeslimat($TEFKargoTeslimat)
    {
      $this->TEFKargoTeslimat = $TEFKargoTeslimat;
      return $this;
    }

    /**
     * @return KDonemPointer
     */
    public function getTEFDonemi()
    {
      return $this->TEFDonemi;
    }

    /**
     * @param KDonemPointer $TEFDonemi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFDonemi($TEFDonemi)
    {
      $this->TEFDonemi = $TEFDonemi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFAliciAciklama()
    {
      return $this->TEFAliciAciklama;
    }

    /**
     * @param string $TEFAliciAciklama
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciAciklama($TEFAliciAciklama)
    {
      $this->TEFAliciAciklama = $TEFAliciAciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFGonderenAciklama()
    {
      return $this->TEFGonderenAciklama;
    }

    /**
     * @param string $TEFGonderenAciklama
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenAciklama($TEFGonderenAciklama)
    {
      $this->TEFGonderenAciklama = $TEFGonderenAciklama;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTEFVarisSubesi()
    {
      return $this->TEFVarisSubesi;
    }

    /**
     * @param KSubePointer $TEFVarisSubesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFVarisSubesi($TEFVarisSubesi)
    {
      $this->TEFVarisSubesi = $TEFVarisSubesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTEFYazdirildiMi()
    {
      return $this->TEFYazdirildiMi;
    }

    /**
     * @param boolean $TEFYazdirildiMi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFYazdirildiMi($TEFYazdirildiMi)
    {
      $this->TEFYazdirildiMi = $TEFYazdirildiMi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTEFIptal()
    {
      return $this->TEFIptal;
    }

    /**
     * @param boolean $TEFIptal
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFIptal($TEFIptal)
    {
      $this->TEFIptal = $TEFIptal;
      return $this;
    }

    /**
     * @return KIptalDurumu
     */
    public function getTEFIptalDurumu()
    {
      return $this->TEFIptalDurumu;
    }

    /**
     * @param KIptalDurumu $TEFIptalDurumu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFIptalDurumu($TEFIptalDurumu)
    {
      $this->TEFIptalDurumu = $TEFIptalDurumu;
      return $this;
    }

    /**
     * @return KEvrakIptalPointer
     */
    public function getTEFIptalBilgisi()
    {
      return $this->TEFIptalBilgisi;
    }

    /**
     * @param KEvrakIptalPointer $TEFIptalBilgisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFIptalBilgisi($TEFIptalBilgisi)
    {
      $this->TEFIptalBilgisi = $TEFIptalBilgisi;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFToplamAdet()
    {
      return $this->TEFToplamAdet;
    }

    /**
     * @param float $TEFToplamAdet
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFToplamAdet($TEFToplamAdet)
    {
      $this->TEFToplamAdet = $TEFToplamAdet;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFToplamDesi()
    {
      return $this->TEFToplamDesi;
    }

    /**
     * @param float $TEFToplamDesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFToplamDesi($TEFToplamDesi)
    {
      $this->TEFToplamDesi = $TEFToplamDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFToplamKG()
    {
      return $this->TEFToplamKG;
    }

    /**
     * @param float $TEFToplamKG
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFToplamKG($TEFToplamKG)
    {
      $this->TEFToplamKG = $TEFToplamKG;
      return $this;
    }

    /**
     * @return KProjePointer
     */
    public function getTEFProje()
    {
      return $this->TEFProje;
    }

    /**
     * @param KProjePointer $TEFProje
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFProje($TEFProje)
    {
      $this->TEFProje = $TEFProje;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFMusteriEvrakSeriNo($TEFMusteriEvrakSeriNo)
    {
      $this->TEFMusteriEvrakSeriNo = $TEFMusteriEvrakSeriNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFMusteriEvrakSiraNo()
    {
      return $this->TEFMusteriEvrakSiraNo;
    }

    /**
     * @param float $TEFMusteriEvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFMusteriEvrakSiraNo($TEFMusteriEvrakSiraNo)
    {
      $this->TEFMusteriEvrakSiraNo = $TEFMusteriEvrakSiraNo;
      return $this;
    }

    /**
     * @return KHizmetPointer
     */
    public function getTEFHizmeti()
    {
      return $this->TEFHizmeti;
    }

    /**
     * @param KHizmetPointer $TEFHizmeti
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFHizmeti($TEFHizmeti)
    {
      $this->TEFHizmeti = $TEFHizmeti;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFKargoTakipNo()
    {
      return $this->TEFKargoTakipNo;
    }

    /**
     * @param string $TEFKargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKargoTakipNo($TEFKargoTakipNo)
    {
      $this->TEFKargoTakipNo = $TEFKargoTakipNo;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getTEFIslemDovizTuru()
    {
      return $this->TEFIslemDovizTuru;
    }

    /**
     * @param DovizTuruPointer $TEFIslemDovizTuru
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFIslemDovizTuru($TEFIslemDovizTuru)
    {
      $this->TEFIslemDovizTuru = $TEFIslemDovizTuru;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTahsilatSubesi()
    {
      return $this->TahsilatSubesi;
    }

    /**
     * @param KSubePointer $TahsilatSubesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTahsilatSubesi($TahsilatSubesi)
    {
      $this->TahsilatSubesi = $TahsilatSubesi;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTEFGonderenBolge()
    {
      return $this->TEFGonderenBolge;
    }

    /**
     * @param KSubePointer $TEFGonderenBolge
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGonderenBolge($TEFGonderenBolge)
    {
      $this->TEFGonderenBolge = $TEFGonderenBolge;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTEFAliciBolge()
    {
      return $this->TEFAliciBolge;
    }

    /**
     * @param KSubePointer $TEFAliciBolge
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFAliciBolge($TEFAliciBolge)
    {
      $this->TEFAliciBolge = $TEFAliciBolge;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getTEFTahsilatBolgesi()
    {
      return $this->TEFTahsilatBolgesi;
    }

    /**
     * @param KSubePointer $TEFTahsilatBolgesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFTahsilatBolgesi($TEFTahsilatBolgesi)
    {
      $this->TEFTahsilatBolgesi = $TEFTahsilatBolgesi;
      return $this;
    }

    /**
     * @return KMaliDurum
     */
    public function getTEFMaliDurumu()
    {
      return $this->TEFMaliDurumu;
    }

    /**
     * @param KMaliDurum $TEFMaliDurumu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFMaliDurumu($TEFMaliDurumu)
    {
      $this->TEFMaliDurumu = $TEFMaliDurumu;
      return $this;
    }

    /**
     * @return KDesiKgKontrolPointer
     */
    public function getKDesiKgKontrol()
    {
      return $this->KDesiKgKontrol;
    }

    /**
     * @param KDesiKgKontrolPointer $KDesiKgKontrol
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKDesiKgKontrol($KDesiKgKontrol)
    {
      $this->KDesiKgKontrol = $KDesiKgKontrol;
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFKonsimentoNumarasi()
    {
      return $this->TEFKonsimentoNumarasi;
    }

    /**
     * @param string $TEFKonsimentoNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKonsimentoNumarasi($TEFKonsimentoNumarasi)
    {
      $this->TEFKonsimentoNumarasi = $TEFKonsimentoNumarasi;
      return $this;
    }

    /**
     * @return float
     */
    public function getAraciSirketTutari()
    {
      return $this->AraciSirketTutari;
    }

    /**
     * @param float $AraciSirketTutari
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setAraciSirketTutari($AraciSirketTutari)
    {
      $this->AraciSirketTutari = $AraciSirketTutari;
      return $this;
    }

    /**
     * @return KOdemeSekliSozlesmeIliskisi
     */
    public function getTEFOdemeSekliSozlesmeIliskisi()
    {
      return $this->TEFOdemeSekliSozlesmeIliskisi;
    }

    /**
     * @param KOdemeSekliSozlesmeIliskisi $TEFOdemeSekliSozlesmeIliskisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFOdemeSekliSozlesmeIliskisi($TEFOdemeSekliSozlesmeIliskisi)
    {
      $this->TEFOdemeSekliSozlesmeIliskisi = $TEFOdemeSekliSozlesmeIliskisi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIskutu()
    {
      return $this->Iskutu;
    }

    /**
     * @param boolean $Iskutu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIskutu($Iskutu)
    {
      $this->Iskutu = $Iskutu;
      return $this;
    }

    /**
     * @return KAracTuru
     */
    public function getKargoTasinmaSekli()
    {
      return $this->KargoTasinmaSekli;
    }

    /**
     * @param KAracTuru $KargoTasinmaSekli
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKargoTasinmaSekli($KargoTasinmaSekli)
    {
      $this->KargoTasinmaSekli = $KargoTasinmaSekli;
      return $this;
    }

    /**
     * @return KGonderimSekli
     */
    public function getKargoGonderimSekli()
    {
      return $this->KargoGonderimSekli;
    }

    /**
     * @param KGonderimSekli $KargoGonderimSekli
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKargoGonderimSekli($KargoGonderimSekli)
    {
      $this->KargoGonderimSekli = $KargoGonderimSekli;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setWebSiparisKodu($WebSiparisKodu)
    {
      $this->WebSiparisKodu = $WebSiparisKodu;
      return $this;
    }

    /**
     * @return GonderiKaynak
     */
    public function getP261910Adet()
    {
      return $this->P261910Adet;
    }

    /**
     * @param GonderiKaynak $P261910Adet
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setP261910Adet($P261910Adet)
    {
      $this->P261910Adet = $P261910Adet;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setPudomu($Pudomu)
    {
      $this->Pudomu = $Pudomu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSonrakiGunSmsGitsin()
    {
      return $this->SonrakiGunSmsGitsin;
    }

    /**
     * @param boolean $SonrakiGunSmsGitsin
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setSonrakiGunSmsGitsin($SonrakiGunSmsGitsin)
    {
      $this->SonrakiGunSmsGitsin = $SonrakiGunSmsGitsin;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFHammaliyeTutar()
    {
      return $this->TEFHammaliyeTutar;
    }

    /**
     * @param DovizliTutar $TEFHammaliyeTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFHammaliyeTutar($TEFHammaliyeTutar)
    {
      $this->TEFHammaliyeTutar = $TEFHammaliyeTutar;
      return $this;
    }

    /**
     * @return KPazarlamaciPointer
     */
    public function getPazarlamaci()
    {
      return $this->Pazarlamaci;
    }

    /**
     * @param KPazarlamaciPointer $Pazarlamaci
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setPazarlamaci($Pazarlamaci)
    {
      $this->Pazarlamaci = $Pazarlamaci;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTahsilatTutar()
    {
      return $this->TahsilatTutar;
    }

    /**
     * @param DovizliTutar $TahsilatTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTahsilatTutar($TahsilatTutar)
    {
      $this->TahsilatTutar = $TahsilatTutar;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTahsilEdildimi()
    {
      return $this->TahsilEdildimi;
    }

    /**
     * @param boolean $TahsilEdildimi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTahsilEdildimi($TahsilEdildimi)
    {
      $this->TahsilEdildimi = $TahsilEdildimi;
      return $this;
    }

    /**
     * @return ArrayOfKTesFatProforma
     */
    public function getProformaSatirlar()
    {
      return $this->ProformaSatirlar;
    }

    /**
     * @param ArrayOfKTesFatProforma $ProformaSatirlar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setProformaSatirlar($ProformaSatirlar)
    {
      $this->ProformaSatirlar = $ProformaSatirlar;
      return $this;
    }

    /**
     * @return float
     */
    public function getKapidanTahsilatTutari()
    {
      return $this->KapidanTahsilatTutari;
    }

    /**
     * @param float $KapidanTahsilatTutari
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKapidanTahsilatTutari($KapidanTahsilatTutari)
    {
      $this->KapidanTahsilatTutari = $KapidanTahsilatTutari;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKapidanTahsilatFaturasi()
    {
      return $this->IsKapidanTahsilatFaturasi;
    }

    /**
     * @param boolean $IsKapidanTahsilatFaturasi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsKapidanTahsilatFaturasi($IsKapidanTahsilatFaturasi)
    {
      $this->IsKapidanTahsilatFaturasi = $IsKapidanTahsilatFaturasi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMusteriTahsil()
    {
      return $this->IsMusteriTahsil;
    }

    /**
     * @param boolean $IsMusteriTahsil
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsMusteriTahsil($IsMusteriTahsil)
    {
      $this->IsMusteriTahsil = $IsMusteriTahsil;
      return $this;
    }

    /**
     * @return KKOCariHareketiPointer
     */
    public function getKOCariHareketi()
    {
      return $this->KOCariHareketi;
    }

    /**
     * @param KKOCariHareketiPointer $KOCariHareketi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKOCariHareketi($KOCariHareketi)
    {
      $this->KOCariHareketi = $KOCariHareketi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKOPosCozumTarihi()
    {
      if ($this->KOPosCozumTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KOPosCozumTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KOPosCozumTarihi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKOPosCozumTarihi(\DateTime $KOPosCozumTarihi)
    {
      $this->KOPosCozumTarihi = $KOPosCozumTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsGitGelEvrak()
    {
      return $this->IsGitGelEvrak;
    }

    /**
     * @param boolean $IsGitGelEvrak
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsGitGelEvrak($IsGitGelEvrak)
    {
      $this->IsGitGelEvrak = $IsGitGelEvrak;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsGitGelDonusEvrak()
    {
      return $this->IsGitGelDonusEvrak;
    }

    /**
     * @param boolean $IsGitGelDonusEvrak
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsGitGelDonusEvrak($IsGitGelDonusEvrak)
    {
      $this->IsGitGelDonusEvrak = $IsGitGelDonusEvrak;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFErkenOdemeUcreti()
    {
      return $this->TEFErkenOdemeUcreti;
    }

    /**
     * @param DovizliTutar $TEFErkenOdemeUcreti
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFErkenOdemeUcreti($TEFErkenOdemeUcreti)
    {
      $this->TEFErkenOdemeUcreti = $TEFErkenOdemeUcreti;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKoPOS()
    {
      return $this->IsKoPOS;
    }

    /**
     * @param boolean $IsKoPOS
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsKoPOS($IsKoPOS)
    {
      $this->IsKoPOS = $IsKoPOS;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsPosTaksit()
    {
      return $this->IsPosTaksit;
    }

    /**
     * @param boolean $IsPosTaksit
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsPosTaksit($IsPosTaksit)
    {
      $this->IsPosTaksit = $IsPosTaksit;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriSatisKodu()
    {
      return $this->MusteriSatisKodu;
    }

    /**
     * @param string $MusteriSatisKodu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriSatisKodu($MusteriSatisKodu)
    {
      $this->MusteriSatisKodu = $MusteriSatisKodu;
      return $this;
    }

    /**
     * @return KMusteriEntegrasyon
     */
    public function getMusteriEntegrasyonForSender()
    {
      return $this->MusteriEntegrasyonForSender;
    }

    /**
     * @param KMusteriEntegrasyon $MusteriEntegrasyonForSender
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriEntegrasyonForSender($MusteriEntegrasyonForSender)
    {
      $this->MusteriEntegrasyonForSender = $MusteriEntegrasyonForSender;
      return $this;
    }

    /**
     * @return KMusteriEntegrasyon
     */
    public function getMusteriEntegrasyonForReceiver()
    {
      return $this->MusteriEntegrasyonForReceiver;
    }

    /**
     * @param KMusteriEntegrasyon $MusteriEntegrasyonForReceiver
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriEntegrasyonForReceiver($MusteriEntegrasyonForReceiver)
    {
      $this->MusteriEntegrasyonForReceiver = $MusteriEntegrasyonForReceiver;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMusteriEntegrasyon()
    {
      return $this->IsMusteriEntegrasyon;
    }

    /**
     * @param boolean $IsMusteriEntegrasyon
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsMusteriEntegrasyon($IsMusteriEntegrasyon)
    {
      $this->IsMusteriEntegrasyon = $IsMusteriEntegrasyon;
      return $this;
    }

    /**
     * @return int
     */
    public function getMusteriEntegrasyonInitGonderenAdresObjId()
    {
      return $this->MusteriEntegrasyonInitGonderenAdresObjId;
    }

    /**
     * @param int $MusteriEntegrasyonInitGonderenAdresObjId
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriEntegrasyonInitGonderenAdresObjId($MusteriEntegrasyonInitGonderenAdresObjId)
    {
      $this->MusteriEntegrasyonInitGonderenAdresObjId = $MusteriEntegrasyonInitGonderenAdresObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getMusteriEntegrasyonInitAliciAdresObjId()
    {
      return $this->MusteriEntegrasyonInitAliciAdresObjId;
    }

    /**
     * @param int $MusteriEntegrasyonInitAliciAdresObjId
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriEntegrasyonInitAliciAdresObjId($MusteriEntegrasyonInitAliciAdresObjId)
    {
      $this->MusteriEntegrasyonInitAliciAdresObjId = $MusteriEntegrasyonInitAliciAdresObjId;
      return $this;
    }

    /**
     * @return KGenericMusteriEntegrasyonTanim
     */
    public function getMusteriEntegrasyonTanim()
    {
      return $this->MusteriEntegrasyonTanim;
    }

    /**
     * @param KGenericMusteriEntegrasyonTanim $MusteriEntegrasyonTanim
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriEntegrasyonTanim($MusteriEntegrasyonTanim)
    {
      $this->MusteriEntegrasyonTanim = $MusteriEntegrasyonTanim;
      return $this;
    }

    /**
     * @return MusteriEntegrasyonOdemeSekli
     */
    public function getMusteriEntegrasyonOdemeSekli()
    {
      return $this->MusteriEntegrasyonOdemeSekli;
    }

    /**
     * @param MusteriEntegrasyonOdemeSekli $MusteriEntegrasyonOdemeSekli
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMusteriEntegrasyonOdemeSekli($MusteriEntegrasyonOdemeSekli)
    {
      $this->MusteriEntegrasyonOdemeSekli = $MusteriEntegrasyonOdemeSekli;
      return $this;
    }

    /**
     * @return KWebGonderiGirisiPointer
     */
    public function getSanalSube()
    {
      return $this->SanalSube;
    }

    /**
     * @param KWebGonderiGirisiPointer $SanalSube
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setSanalSube($SanalSube)
    {
      $this->SanalSube = $SanalSube;
      return $this;
    }

    /**
     * @return N11OdemeSekli
     */
    public function getN11OdemeSekli()
    {
      return $this->N11OdemeSekli;
    }

    /**
     * @param N11OdemeSekli $N11OdemeSekli
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setN11OdemeSekli($N11OdemeSekli)
    {
      $this->N11OdemeSekli = $N11OdemeSekli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getForTest()
    {
      return $this->ForTest;
    }

    /**
     * @param boolean $ForTest
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setForTest($ForTest)
    {
      $this->ForTest = $ForTest;
      return $this;
    }

    /**
     * @return float
     */
    public function getSozlesmeArtisOrani()
    {
      return $this->SozlesmeArtisOrani;
    }

    /**
     * @param float $SozlesmeArtisOrani
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setSozlesmeArtisOrani($SozlesmeArtisOrani)
    {
      $this->SozlesmeArtisOrani = $SozlesmeArtisOrani;
      return $this;
    }

    /**
     * @return float
     */
    public function getSozlesmeArtisOranTutari()
    {
      return $this->SozlesmeArtisOranTutari;
    }

    /**
     * @param float $SozlesmeArtisOranTutari
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setSozlesmeArtisOranTutari($SozlesmeArtisOranTutari)
    {
      $this->SozlesmeArtisOranTutari = $SozlesmeArtisOranTutari;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSelfServiceEvrak()
    {
      return $this->IsSelfServiceEvrak;
    }

    /**
     * @param boolean $IsSelfServiceEvrak
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsSelfServiceEvrak($IsSelfServiceEvrak)
    {
      $this->IsSelfServiceEvrak = $IsSelfServiceEvrak;
      return $this;
    }

    /**
     * @return KTahsilatSecenegi
     */
    public function getTEFTahsilatSecenegi()
    {
      return $this->TEFTahsilatSecenegi;
    }

    /**
     * @param KTahsilatSecenegi $TEFTahsilatSecenegi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFTahsilatSecenegi($TEFTahsilatSecenegi)
    {
      $this->TEFTahsilatSecenegi = $TEFTahsilatSecenegi;
      return $this;
    }

    /**
     * @return ArrayOfKKargo
     */
    public function getKargolar()
    {
      return $this->Kargolar;
    }

    /**
     * @param ArrayOfKKargo $Kargolar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKargolar($Kargolar)
    {
      $this->Kargolar = $Kargolar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFEphTutar()
    {
      return $this->TEFEphTutar;
    }

    /**
     * @param DovizliTutar $TEFEphTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFEphTutar($TEFEphTutar)
    {
      $this->TEFEphTutar = $TEFEphTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLEphTutar()
    {
      return $this->YFLEphTutar;
    }

    /**
     * @param DovizliTutar $YFLEphTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setYFLEphTutar($YFLEphTutar)
    {
      $this->YFLEphTutar = $YFLEphTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTEFEphKDVTutar()
    {
      return $this->TEFEphKDVTutar;
    }

    /**
     * @param DovizliTutar $TEFEphKDVTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFEphKDVTutar($TEFEphKDVTutar)
    {
      $this->TEFEphKDVTutar = $TEFEphKDVTutar;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLEphKDVTutar()
    {
      return $this->YFLEphKDVTutar;
    }

    /**
     * @param DovizliTutar $YFLEphKDVTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setYFLEphKDVTutar($YFLEphKDVTutar)
    {
      $this->YFLEphKDVTutar = $YFLEphKDVTutar;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setFirma($Firma)
    {
      $this->Firma = $Firma;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsYurtdisi()
    {
      return $this->IsYurtdisi;
    }

    /**
     * @param boolean $IsYurtdisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsYurtdisi($IsYurtdisi)
    {
      $this->IsYurtdisi = $IsYurtdisi;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setGonderenSmsUnvani($GonderenSmsUnvani)
    {
      $this->GonderenSmsUnvani = $GonderenSmsUnvani;
      return $this;
    }

    /**
     * @return WebMusteriEntegrasyon
     */
    public function getWebMusteriEntegrasyon()
    {
      return $this->WebMusteriEntegrasyon;
    }

    /**
     * @param WebMusteriEntegrasyon $WebMusteriEntegrasyon
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setWebMusteriEntegrasyon($WebMusteriEntegrasyon)
    {
      $this->WebMusteriEntegrasyon = $WebMusteriEntegrasyon;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIadeGonderimi()
    {
      return $this->IadeGonderimi;
    }

    /**
     * @param boolean $IadeGonderimi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIadeGonderimi($IadeGonderimi)
    {
      $this->IadeGonderimi = $IadeGonderimi;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setKonsolidasyonTakipNumarasi($KonsolidasyonTakipNumarasi)
    {
      $this->KonsolidasyonTakipNumarasi = $KonsolidasyonTakipNumarasi;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFEkHizmetToplamTutar()
    {
      return $this->TEFEkHizmetToplamTutar;
    }

    /**
     * @param float $TEFEkHizmetToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFEkHizmetToplamTutar($TEFEkHizmetToplamTutar)
    {
      $this->TEFEkHizmetToplamTutar = $TEFEkHizmetToplamTutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getYFLEkHizmetToplamTutar()
    {
      return $this->YFLEkHizmetToplamTutar;
    }

    /**
     * @param float $YFLEkHizmetToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setYFLEkHizmetToplamTutar($YFLEkHizmetToplamTutar)
    {
      $this->YFLEkHizmetToplamTutar = $YFLEkHizmetToplamTutar;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setGonderiSekli($GonderiSekli)
    {
      $this->GonderiSekli = $GonderiSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getOzelIzinliKargoSifresi()
    {
      return $this->OzelIzinliKargoSifresi;
    }

    /**
     * @param string $OzelIzinliKargoSifresi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setOzelIzinliKargoSifresi($OzelIzinliKargoSifresi)
    {
      $this->OzelIzinliKargoSifresi = $OzelIzinliKargoSifresi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsOzelIzinliKargo()
    {
      return $this->IsOzelIzinliKargo;
    }

    /**
     * @param boolean $IsOzelIzinliKargo
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsOzelIzinliKargo($IsOzelIzinliKargo)
    {
      $this->IsOzelIzinliKargo = $IsOzelIzinliKargo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKataTeslimatKargo()
    {
      return $this->IsKataTeslimatKargo;
    }

    /**
     * @param boolean $IsKataTeslimatKargo
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsKataTeslimatKargo($IsKataTeslimatKargo)
    {
      $this->IsKataTeslimatKargo = $IsKataTeslimatKargo;
      return $this;
    }

    /**
     * @return ArrayOfPaketZimmet
     */
    public function getPaketListesi()
    {
      return $this->PaketListesi;
    }

    /**
     * @param ArrayOfPaketZimmet $PaketListesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setPaketListesi($PaketListesi)
    {
      $this->PaketListesi = $PaketListesi;
      return $this;
    }

    /**
     * @return ArrayOfKCariSozlesmeAnalizRaporu
     */
    public function getCariSozlesmeAnalizRaporu()
    {
      return $this->CariSozlesmeAnalizRaporu;
    }

    /**
     * @param ArrayOfKCariSozlesmeAnalizRaporu $CariSozlesmeAnalizRaporu
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setCariSozlesmeAnalizRaporu($CariSozlesmeAnalizRaporu)
    {
      $this->CariSozlesmeAnalizRaporu = $CariSozlesmeAnalizRaporu;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimatNumarasi()
    {
      return $this->TeslimatNumarasi;
    }

    /**
     * @param string $TeslimatNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTeslimatNumarasi($TeslimatNumarasi)
    {
      $this->TeslimatNumarasi = $TeslimatNumarasi;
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
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTeslimSubeKodu($TeslimSubeKodu)
    {
      $this->TeslimSubeKodu = $TeslimSubeKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getReferansDesi()
    {
      return $this->ReferansDesi;
    }

    /**
     * @param int $ReferansDesi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setReferansDesi($ReferansDesi)
    {
      $this->ReferansDesi = $ReferansDesi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTEFPlanlananPosValorTarihi()
    {
      if ($this->TEFPlanlananPosValorTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TEFPlanlananPosValorTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TEFPlanlananPosValorTarihi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFPlanlananPosValorTarihi(\DateTime $TEFPlanlananPosValorTarihi)
    {
      $this->TEFPlanlananPosValorTarihi = $TEFPlanlananPosValorTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTEFPlanlananNakitValorTarihi()
    {
      if ($this->TEFPlanlananNakitValorTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TEFPlanlananNakitValorTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TEFPlanlananNakitValorTarihi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFPlanlananNakitValorTarihi(\DateTime $TEFPlanlananNakitValorTarihi)
    {
      $this->TEFPlanlananNakitValorTarihi = $TEFPlanlananNakitValorTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTEFGercekValorTarihi()
    {
      if ($this->TEFGercekValorTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TEFGercekValorTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TEFGercekValorTarihi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFGercekValorTarihi(\DateTime $TEFGercekValorTarihi)
    {
      $this->TEFGercekValorTarihi = $TEFGercekValorTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getTEFMobilDagitimGunleri()
    {
      return $this->TEFMobilDagitimGunleri;
    }

    /**
     * @param string $TEFMobilDagitimGunleri
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFMobilDagitimGunleri($TEFMobilDagitimGunleri)
    {
      $this->TEFMobilDagitimGunleri = $TEFMobilDagitimGunleri;
      return $this;
    }

    /**
     * @return float
     */
    public function getMatrah()
    {
      return $this->Matrah;
    }

    /**
     * @param float $Matrah
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMatrah($Matrah)
    {
      $this->Matrah = $Matrah;
      return $this;
    }

    /**
     * @return float
     */
    public function getTEFKDVOrani()
    {
      return $this->TEFKDVOrani;
    }

    /**
     * @param float $TEFKDVOrani
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setTEFKDVOrani($TEFKDVOrani)
    {
      $this->TEFKDVOrani = $TEFKDVOrani;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGetIsKapidanTahsilat()
    {
      return $this->GetIsKapidanTahsilat;
    }

    /**
     * @param boolean $GetIsKapidanTahsilat
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setGetIsKapidanTahsilat($GetIsKapidanTahsilat)
    {
      $this->GetIsKapidanTahsilat = $GetIsKapidanTahsilat;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGetIsMusteriTahsil()
    {
      return $this->GetIsMusteriTahsil;
    }

    /**
     * @param boolean $GetIsMusteriTahsil
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setGetIsMusteriTahsil($GetIsMusteriTahsil)
    {
      $this->GetIsMusteriTahsil = $GetIsMusteriTahsil;
      return $this;
    }

    /**
     * @return GonderenSubeCalismaSekli
     */
    public function getGonderenSubeCalismaSekli()
    {
      return $this->GonderenSubeCalismaSekli;
    }

    /**
     * @param GonderenSubeCalismaSekli $GonderenSubeCalismaSekli
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setGonderenSubeCalismaSekli($GonderenSubeCalismaSekli)
    {
      $this->GonderenSubeCalismaSekli = $GonderenSubeCalismaSekli;
      return $this;
    }

    /**
     * @return int
     */
    public function getIsAdreseTeslimDisi()
    {
      return $this->IsAdreseTeslimDisi;
    }

    /**
     * @param int $IsAdreseTeslimDisi
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setIsAdreseTeslimDisi($IsAdreseTeslimDisi)
    {
      $this->IsAdreseTeslimDisi = $IsAdreseTeslimDisi;
      return $this;
    }

    /**
     * @return float
     */
    public function getMatrahiHesapla()
    {
      return $this->MatrahiHesapla;
    }

    /**
     * @param float $MatrahiHesapla
     * @return \FurkanMeclis\SuratKargo\Data\TESFAT
     */
    public function setMatrahiHesapla($MatrahiHesapla)
    {
      $this->MatrahiHesapla = $MatrahiHesapla;
      return $this;
    }

}
