<?php

namespace FurkanMeclis\SuratKargo\Data;

class KTesellum extends TESFAT
{

    /**
     * @var KEvrakTurleri $TesellumTuru
     */
    protected $TesellumTuru = null;

    /**
     * @var KTesellumOdemeSekli $OdemeSekli
     */
    protected $OdemeSekli = null;

    /**
     * @var KFaturaPointer $Faturasi
     */
    protected $Faturasi = null;

    /**
     * @var int $TATNo
     */
    protected $TATNo = null;

    /**
     * @var KSubePointer $FaturalayacakSube
     */
    protected $FaturalayacakSube = null;

    /**
     * @var KTesellumPointer $IadeTesellum
     */
    protected $IadeTesellum = null;

    /**
     * @var string $KampanyaSifresi
     */
    protected $KampanyaSifresi = null;

    /**
     * @var boolean $IsHizliTesellumEvrak
     */
    protected $IsHizliTesellumEvrak = null;

    /**
     * @var KTesellumEkBilgi $TesellumEkBilgi
     */
    protected $TesellumEkBilgi = null;

    /**
     * @var boolean $IsKampanyaSozlemesiKullanabilir
     */
    protected $IsKampanyaSozlemesiKullanabilir = null;

    /**
     * @var boolean $IadeMi
     */
    protected $IadeMi = null;

    /**
     * @var boolean $IsEphHesaplansin
     */
    protected $IsEphHesaplansin = null;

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
     * @param KEvrakTurleri $TesellumTuru
     * @param KTesellumOdemeSekli $OdemeSekli
     * @param int $TATNo
     * @param boolean $IsHizliTesellumEvrak
     * @param boolean $IsKampanyaSozlemesiKullanabilir
     * @param boolean $IadeMi
     * @param boolean $IsEphHesaplansin
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TEFSiraNo, $TEFAraciFirmaAdi, \DateTime $TEFTarih, \DateTime $TEFPlanlananTeslimTarihi, $IsMobilDagitim, $TEFTeslimDurumu, $TEFTeslimSekli, $TEFFiyatTipi, $TEFYazdirildiMi, $TEFIptal, $TEFIptalDurumu, $TEFToplamAdet, $TEFToplamDesi, $TEFToplamKG, $TEFMusteriEvrakSiraNo, $TEFMaliDurumu, $AraciSirketTutari, $TEFOdemeSekliSozlesmeIliskisi, $Iskutu, $KargoTasinmaSekli, $KargoGonderimSekli, $P261910Adet, $Pudomu, $SonrakiGunSmsGitsin, $TahsilEdildimi, $KapidanTahsilatTutari, $IsKapidanTahsilatFaturasi, $IsMusteriTahsil, \DateTime $KOPosCozumTarihi, $IsGitGelEvrak, $IsGitGelDonusEvrak, $IsKoPOS, $IsPosTaksit, $IsMusteriEntegrasyon, $MusteriEntegrasyonInitGonderenAdresObjId, $MusteriEntegrasyonInitAliciAdresObjId, $MusteriEntegrasyonOdemeSekli, $N11OdemeSekli, $ForTest, $SozlesmeArtisOrani, $SozlesmeArtisOranTutari, $IsSelfServiceEvrak, $TEFTahsilatSecenegi, $IsYurtdisi, $WebMusteriEntegrasyon, $IadeGonderimi, $TEFEkHizmetToplamTutar, $YFLEkHizmetToplamTutar, $GonderiSekli, $IsOzelIzinliKargo, $IsKataTeslimatKargo, $ReferansDesi, \DateTime $TEFPlanlananPosValorTarihi, \DateTime $TEFPlanlananNakitValorTarihi, \DateTime $TEFGercekValorTarihi, $Matrah, $TEFKDVOrani, $GetIsKapidanTahsilat, $GetIsMusteriTahsil, $GonderenSubeCalismaSekli, $IsAdreseTeslimDisi, $MatrahiHesapla, $TesellumTuru, $OdemeSekli, $TATNo, $IsHizliTesellumEvrak, $IsKampanyaSozlemesiKullanabilir, $IadeMi, $IsEphHesaplansin)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TEFSiraNo, $TEFAraciFirmaAdi, $TEFTarih, $TEFPlanlananTeslimTarihi, $IsMobilDagitim, $TEFTeslimDurumu, $TEFTeslimSekli, $TEFFiyatTipi, $TEFYazdirildiMi, $TEFIptal, $TEFIptalDurumu, $TEFToplamAdet, $TEFToplamDesi, $TEFToplamKG, $TEFMusteriEvrakSiraNo, $TEFMaliDurumu, $AraciSirketTutari, $TEFOdemeSekliSozlesmeIliskisi, $Iskutu, $KargoTasinmaSekli, $KargoGonderimSekli, $P261910Adet, $Pudomu, $SonrakiGunSmsGitsin, $TahsilEdildimi, $KapidanTahsilatTutari, $IsKapidanTahsilatFaturasi, $IsMusteriTahsil, $KOPosCozumTarihi, $IsGitGelEvrak, $IsGitGelDonusEvrak, $IsKoPOS, $IsPosTaksit, $IsMusteriEntegrasyon, $MusteriEntegrasyonInitGonderenAdresObjId, $MusteriEntegrasyonInitAliciAdresObjId, $MusteriEntegrasyonOdemeSekli, $N11OdemeSekli, $ForTest, $SozlesmeArtisOrani, $SozlesmeArtisOranTutari, $IsSelfServiceEvrak, $TEFTahsilatSecenegi, $IsYurtdisi, $WebMusteriEntegrasyon, $IadeGonderimi, $TEFEkHizmetToplamTutar, $YFLEkHizmetToplamTutar, $GonderiSekli, $IsOzelIzinliKargo, $IsKataTeslimatKargo, $ReferansDesi, $TEFPlanlananPosValorTarihi, $TEFPlanlananNakitValorTarihi, $TEFGercekValorTarihi, $Matrah, $TEFKDVOrani, $GetIsKapidanTahsilat, $GetIsMusteriTahsil, $GonderenSubeCalismaSekli, $IsAdreseTeslimDisi, $MatrahiHesapla);
      $this->TesellumTuru = $TesellumTuru;
      $this->OdemeSekli = $OdemeSekli;
      $this->TATNo = $TATNo;
      $this->IsHizliTesellumEvrak = $IsHizliTesellumEvrak;
      $this->IsKampanyaSozlemesiKullanabilir = $IsKampanyaSozlemesiKullanabilir;
      $this->IadeMi = $IadeMi;
      $this->IsEphHesaplansin = $IsEphHesaplansin;
    }

    /**
     * @return KEvrakTurleri
     */
    public function getTesellumTuru()
    {
      return $this->TesellumTuru;
    }

    /**
     * @param KEvrakTurleri $TesellumTuru
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setTesellumTuru($TesellumTuru)
    {
      $this->TesellumTuru = $TesellumTuru;
      return $this;
    }

    /**
     * @return KTesellumOdemeSekli
     */
    public function getOdemeSekli()
    {
      return $this->OdemeSekli;
    }

    /**
     * @param KTesellumOdemeSekli $OdemeSekli
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setOdemeSekli($OdemeSekli)
    {
      $this->OdemeSekli = $OdemeSekli;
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
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setFaturasi($Faturasi)
    {
      $this->Faturasi = $Faturasi;
      return $this;
    }

    /**
     * @return int
     */
    public function getTATNo()
    {
      return $this->TATNo;
    }

    /**
     * @param int $TATNo
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setTATNo($TATNo)
    {
      $this->TATNo = $TATNo;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getFaturalayacakSube()
    {
      return $this->FaturalayacakSube;
    }

    /**
     * @param KSubePointer $FaturalayacakSube
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setFaturalayacakSube($FaturalayacakSube)
    {
      $this->FaturalayacakSube = $FaturalayacakSube;
      return $this;
    }

    /**
     * @return KTesellumPointer
     */
    public function getIadeTesellum()
    {
      return $this->IadeTesellum;
    }

    /**
     * @param KTesellumPointer $IadeTesellum
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setIadeTesellum($IadeTesellum)
    {
      $this->IadeTesellum = $IadeTesellum;
      return $this;
    }

    /**
     * @return string
     */
    public function getKampanyaSifresi()
    {
      return $this->KampanyaSifresi;
    }

    /**
     * @param string $KampanyaSifresi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setKampanyaSifresi($KampanyaSifresi)
    {
      $this->KampanyaSifresi = $KampanyaSifresi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsHizliTesellumEvrak()
    {
      return $this->IsHizliTesellumEvrak;
    }

    /**
     * @param boolean $IsHizliTesellumEvrak
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setIsHizliTesellumEvrak($IsHizliTesellumEvrak)
    {
      $this->IsHizliTesellumEvrak = $IsHizliTesellumEvrak;
      return $this;
    }

    /**
     * @return KTesellumEkBilgi
     */
    public function getTesellumEkBilgi()
    {
      return $this->TesellumEkBilgi;
    }

    /**
     * @param KTesellumEkBilgi $TesellumEkBilgi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setTesellumEkBilgi($TesellumEkBilgi)
    {
      $this->TesellumEkBilgi = $TesellumEkBilgi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKampanyaSozlemesiKullanabilir()
    {
      return $this->IsKampanyaSozlemesiKullanabilir;
    }

    /**
     * @param boolean $IsKampanyaSozlemesiKullanabilir
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setIsKampanyaSozlemesiKullanabilir($IsKampanyaSozlemesiKullanabilir)
    {
      $this->IsKampanyaSozlemesiKullanabilir = $IsKampanyaSozlemesiKullanabilir;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIadeMi()
    {
      return $this->IadeMi;
    }

    /**
     * @param boolean $IadeMi
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setIadeMi($IadeMi)
    {
      $this->IadeMi = $IadeMi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KTesellum
     */
    public function setIsEphHesaplansin($IsEphHesaplansin)
    {
      $this->IsEphHesaplansin = $IsEphHesaplansin;
      return $this;
    }

}
