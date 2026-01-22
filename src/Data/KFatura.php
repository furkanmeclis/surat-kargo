<?php

namespace FurkanMeclis\SuratKargo\Data;

class KFatura extends TESFAT
{

    /**
     * @var boolean $IsSatis
     */
    protected $IsSatis = null;

    /**
     * @var KEvrakTurleri $FaturaTuru
     */
    protected $FaturaTuru = null;

    /**
     * @var string $FaturaUnvan
     */
    protected $FaturaUnvan = null;

    /**
     * @var string $FaturaAdres1
     */
    protected $FaturaAdres1 = null;

    /**
     * @var string $FaturaAdres2
     */
    protected $FaturaAdres2 = null;

    /**
     * @var KFaturaOdemeSekli $OdemeSekli
     */
    protected $OdemeSekli = null;

    /**
     * @var int $SatistakiFaturaObjId
     */
    protected $SatistakiFaturaObjId = null;

    /**
     * @var \DateTime $FaturaninTamamininOdendigiTarih
     */
    protected $FaturaninTamamininOdendigiTarih = null;

    /**
     * @var \DateTime $OdemeTarihi
     */
    protected $OdemeTarihi = null;

    /**
     * @var int $BorcVirmanFisiObjId
     */
    protected $BorcVirmanFisiObjId = null;

    /**
     * @var KFaturaPointer $BagliOlduguFatura
     */
    protected $BagliOlduguFatura = null;

    /**
     * @var KFaturaPointer $IadeFatura
     */
    protected $IadeFatura = null;

    /**
     * @var boolean $IadeMi
     */
    protected $IadeMi = null;

    /**
     * @var KTesellumPointer $IadeTesellumu
     */
    protected $IadeTesellumu = null;

    /**
     * @var int $CariHesabiObjId
     */
    protected $CariHesabiObjId = null;

    /**
     * @var VirmanSebep $VirmanSebep
     */
    protected $VirmanSebep = null;

    /**
     * @var string $KampanyaSifresi
     */
    protected $KampanyaSifresi = null;

    /**
     * @var boolean $IsKampanyaSozlemesiKullanabilir
     */
    protected $IsKampanyaSozlemesiKullanabilir = null;

    /**
     * @var boolean $IsMedlineSozlesmesi
     */
    protected $IsMedlineSozlesmesi = null;

    /**
     * @var string $MedLineKartNo
     */
    protected $MedLineKartNo = null;

    /**
     * @var boolean $IsKekFaturasindanOlusan
     */
    protected $IsKekFaturasindanOlusan = null;

    /**
     * @var EFaturaSenaryosu $EFaturaSenaryosu
     */
    protected $EFaturaSenaryosu = null;

    /**
     * @var KFaturaEkBilgi $FaturaEkBilgi
     */
    protected $FaturaEkBilgi = null;

    /**
     * @var dtTesellumObjId $dtTesellumObjId
     */
    protected $dtTesellumObjId = null;

    /**
     * @var boolean $IsTesellumdenFaturaIcinEphHesaplansin
     */
    protected $IsTesellumdenFaturaIcinEphHesaplansin = null;

    /**
     * @var boolean $IsPov
     */
    protected $IsPov = null;

    /**
     * @var DovizliTutar $TevkifEdilenKDV
     */
    protected $TevkifEdilenKDV = null;

    /**
     * @var DovizliTutar $YFLTevkifEdilenKDV
     */
    protected $YFLTevkifEdilenKDV = null;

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
     * @param boolean $IsSatis
     * @param KEvrakTurleri $FaturaTuru
     * @param KFaturaOdemeSekli $OdemeSekli
     * @param int $SatistakiFaturaObjId
     * @param \DateTime $FaturaninTamamininOdendigiTarih
     * @param \DateTime $OdemeTarihi
     * @param int $BorcVirmanFisiObjId
     * @param boolean $IadeMi
     * @param int $CariHesabiObjId
     * @param VirmanSebep $VirmanSebep
     * @param boolean $IsKampanyaSozlemesiKullanabilir
     * @param boolean $IsMedlineSozlesmesi
     * @param boolean $IsKekFaturasindanOlusan
     * @param EFaturaSenaryosu $EFaturaSenaryosu
     * @param boolean $IsTesellumdenFaturaIcinEphHesaplansin
     * @param boolean $IsPov
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TEFSiraNo, $TEFAraciFirmaAdi, \DateTime $TEFTarih, \DateTime $TEFPlanlananTeslimTarihi, $IsMobilDagitim, $TEFTeslimDurumu, $TEFTeslimSekli, $TEFFiyatTipi, $TEFYazdirildiMi, $TEFIptal, $TEFIptalDurumu, $TEFToplamAdet, $TEFToplamDesi, $TEFToplamKG, $TEFMusteriEvrakSiraNo, $TEFMaliDurumu, $AraciSirketTutari, $TEFOdemeSekliSozlesmeIliskisi, $Iskutu, $KargoTasinmaSekli, $KargoGonderimSekli, $P261910Adet, $Pudomu, $SonrakiGunSmsGitsin, $TahsilEdildimi, $KapidanTahsilatTutari, $IsKapidanTahsilatFaturasi, $IsMusteriTahsil, \DateTime $KOPosCozumTarihi, $IsGitGelEvrak, $IsGitGelDonusEvrak, $IsKoPOS, $IsPosTaksit, $IsMusteriEntegrasyon, $MusteriEntegrasyonInitGonderenAdresObjId, $MusteriEntegrasyonInitAliciAdresObjId, $MusteriEntegrasyonOdemeSekli, $N11OdemeSekli, $ForTest, $SozlesmeArtisOrani, $SozlesmeArtisOranTutari, $IsSelfServiceEvrak, $TEFTahsilatSecenegi, $IsYurtdisi, $WebMusteriEntegrasyon, $IadeGonderimi, $TEFEkHizmetToplamTutar, $YFLEkHizmetToplamTutar, $GonderiSekli, $IsOzelIzinliKargo, $IsKataTeslimatKargo, $ReferansDesi, \DateTime $TEFPlanlananPosValorTarihi, \DateTime $TEFPlanlananNakitValorTarihi, \DateTime $TEFGercekValorTarihi, $Matrah, $TEFKDVOrani, $GetIsKapidanTahsilat, $GetIsMusteriTahsil, $GonderenSubeCalismaSekli, $IsAdreseTeslimDisi, $MatrahiHesapla, $IsSatis, $FaturaTuru, $OdemeSekli, $SatistakiFaturaObjId, \DateTime $FaturaninTamamininOdendigiTarih, \DateTime $OdemeTarihi, $BorcVirmanFisiObjId, $IadeMi, $CariHesabiObjId, $VirmanSebep, $IsKampanyaSozlemesiKullanabilir, $IsMedlineSozlesmesi, $IsKekFaturasindanOlusan, $EFaturaSenaryosu, $IsTesellumdenFaturaIcinEphHesaplansin, $IsPov)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TEFSiraNo, $TEFAraciFirmaAdi, $TEFTarih, $TEFPlanlananTeslimTarihi, $IsMobilDagitim, $TEFTeslimDurumu, $TEFTeslimSekli, $TEFFiyatTipi, $TEFYazdirildiMi, $TEFIptal, $TEFIptalDurumu, $TEFToplamAdet, $TEFToplamDesi, $TEFToplamKG, $TEFMusteriEvrakSiraNo, $TEFMaliDurumu, $AraciSirketTutari, $TEFOdemeSekliSozlesmeIliskisi, $Iskutu, $KargoTasinmaSekli, $KargoGonderimSekli, $P261910Adet, $Pudomu, $SonrakiGunSmsGitsin, $TahsilEdildimi, $KapidanTahsilatTutari, $IsKapidanTahsilatFaturasi, $IsMusteriTahsil, $KOPosCozumTarihi, $IsGitGelEvrak, $IsGitGelDonusEvrak, $IsKoPOS, $IsPosTaksit, $IsMusteriEntegrasyon, $MusteriEntegrasyonInitGonderenAdresObjId, $MusteriEntegrasyonInitAliciAdresObjId, $MusteriEntegrasyonOdemeSekli, $N11OdemeSekli, $ForTest, $SozlesmeArtisOrani, $SozlesmeArtisOranTutari, $IsSelfServiceEvrak, $TEFTahsilatSecenegi, $IsYurtdisi, $WebMusteriEntegrasyon, $IadeGonderimi, $TEFEkHizmetToplamTutar, $YFLEkHizmetToplamTutar, $GonderiSekli, $IsOzelIzinliKargo, $IsKataTeslimatKargo, $ReferansDesi, $TEFPlanlananPosValorTarihi, $TEFPlanlananNakitValorTarihi, $TEFGercekValorTarihi, $Matrah, $TEFKDVOrani, $GetIsKapidanTahsilat, $GetIsMusteriTahsil, $GonderenSubeCalismaSekli, $IsAdreseTeslimDisi, $MatrahiHesapla);
      $this->IsSatis = $IsSatis;
      $this->FaturaTuru = $FaturaTuru;
      $this->OdemeSekli = $OdemeSekli;
      $this->SatistakiFaturaObjId = $SatistakiFaturaObjId;
      $this->FaturaninTamamininOdendigiTarih = $FaturaninTamamininOdendigiTarih->format(\DateTime::ATOM);
      $this->OdemeTarihi = $OdemeTarihi->format(\DateTime::ATOM);
      $this->BorcVirmanFisiObjId = $BorcVirmanFisiObjId;
      $this->IadeMi = $IadeMi;
      $this->CariHesabiObjId = $CariHesabiObjId;
      $this->VirmanSebep = $VirmanSebep;
      $this->IsKampanyaSozlemesiKullanabilir = $IsKampanyaSozlemesiKullanabilir;
      $this->IsMedlineSozlesmesi = $IsMedlineSozlesmesi;
      $this->IsKekFaturasindanOlusan = $IsKekFaturasindanOlusan;
      $this->EFaturaSenaryosu = $EFaturaSenaryosu;
      $this->IsTesellumdenFaturaIcinEphHesaplansin = $IsTesellumdenFaturaIcinEphHesaplansin;
      $this->IsPov = $IsPov;
    }

    /**
     * @return boolean
     */
    public function getIsSatis()
    {
      return $this->IsSatis;
    }

    /**
     * @param boolean $IsSatis
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIsSatis($IsSatis)
    {
      $this->IsSatis = $IsSatis;
      return $this;
    }

    /**
     * @return KEvrakTurleri
     */
    public function getFaturaTuru()
    {
      return $this->FaturaTuru;
    }

    /**
     * @param KEvrakTurleri $FaturaTuru
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setFaturaTuru($FaturaTuru)
    {
      $this->FaturaTuru = $FaturaTuru;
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
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setFaturaUnvan($FaturaUnvan)
    {
      $this->FaturaUnvan = $FaturaUnvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaAdres1()
    {
      return $this->FaturaAdres1;
    }

    /**
     * @param string $FaturaAdres1
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setFaturaAdres1($FaturaAdres1)
    {
      $this->FaturaAdres1 = $FaturaAdres1;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaturaAdres2()
    {
      return $this->FaturaAdres2;
    }

    /**
     * @param string $FaturaAdres2
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setFaturaAdres2($FaturaAdres2)
    {
      $this->FaturaAdres2 = $FaturaAdres2;
      return $this;
    }

    /**
     * @return KFaturaOdemeSekli
     */
    public function getOdemeSekli()
    {
      return $this->OdemeSekli;
    }

    /**
     * @param KFaturaOdemeSekli $OdemeSekli
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setOdemeSekli($OdemeSekli)
    {
      $this->OdemeSekli = $OdemeSekli;
      return $this;
    }

    /**
     * @return int
     */
    public function getSatistakiFaturaObjId()
    {
      return $this->SatistakiFaturaObjId;
    }

    /**
     * @param int $SatistakiFaturaObjId
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setSatistakiFaturaObjId($SatistakiFaturaObjId)
    {
      $this->SatistakiFaturaObjId = $SatistakiFaturaObjId;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getFaturaninTamamininOdendigiTarih()
    {
      if ($this->FaturaninTamamininOdendigiTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->FaturaninTamamininOdendigiTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $FaturaninTamamininOdendigiTarih
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setFaturaninTamamininOdendigiTarih(\DateTime $FaturaninTamamininOdendigiTarih)
    {
      $this->FaturaninTamamininOdendigiTarih = $FaturaninTamamininOdendigiTarih->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOdemeTarihi()
    {
      if ($this->OdemeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OdemeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OdemeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setOdemeTarihi(\DateTime $OdemeTarihi)
    {
      $this->OdemeTarihi = $OdemeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getBorcVirmanFisiObjId()
    {
      return $this->BorcVirmanFisiObjId;
    }

    /**
     * @param int $BorcVirmanFisiObjId
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setBorcVirmanFisiObjId($BorcVirmanFisiObjId)
    {
      $this->BorcVirmanFisiObjId = $BorcVirmanFisiObjId;
      return $this;
    }

    /**
     * @return KFaturaPointer
     */
    public function getBagliOlduguFatura()
    {
      return $this->BagliOlduguFatura;
    }

    /**
     * @param KFaturaPointer $BagliOlduguFatura
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setBagliOlduguFatura($BagliOlduguFatura)
    {
      $this->BagliOlduguFatura = $BagliOlduguFatura;
      return $this;
    }

    /**
     * @return KFaturaPointer
     */
    public function getIadeFatura()
    {
      return $this->IadeFatura;
    }

    /**
     * @param KFaturaPointer $IadeFatura
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIadeFatura($IadeFatura)
    {
      $this->IadeFatura = $IadeFatura;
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
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIadeMi($IadeMi)
    {
      $this->IadeMi = $IadeMi;
      return $this;
    }

    /**
     * @return KTesellumPointer
     */
    public function getIadeTesellumu()
    {
      return $this->IadeTesellumu;
    }

    /**
     * @param KTesellumPointer $IadeTesellumu
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIadeTesellumu($IadeTesellumu)
    {
      $this->IadeTesellumu = $IadeTesellumu;
      return $this;
    }

    /**
     * @return int
     */
    public function getCariHesabiObjId()
    {
      return $this->CariHesabiObjId;
    }

    /**
     * @param int $CariHesabiObjId
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setCariHesabiObjId($CariHesabiObjId)
    {
      $this->CariHesabiObjId = $CariHesabiObjId;
      return $this;
    }

    /**
     * @return VirmanSebep
     */
    public function getVirmanSebep()
    {
      return $this->VirmanSebep;
    }

    /**
     * @param VirmanSebep $VirmanSebep
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setVirmanSebep($VirmanSebep)
    {
      $this->VirmanSebep = $VirmanSebep;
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
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setKampanyaSifresi($KampanyaSifresi)
    {
      $this->KampanyaSifresi = $KampanyaSifresi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIsKampanyaSozlemesiKullanabilir($IsKampanyaSozlemesiKullanabilir)
    {
      $this->IsKampanyaSozlemesiKullanabilir = $IsKampanyaSozlemesiKullanabilir;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMedlineSozlesmesi()
    {
      return $this->IsMedlineSozlesmesi;
    }

    /**
     * @param boolean $IsMedlineSozlesmesi
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIsMedlineSozlesmesi($IsMedlineSozlesmesi)
    {
      $this->IsMedlineSozlesmesi = $IsMedlineSozlesmesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMedLineKartNo()
    {
      return $this->MedLineKartNo;
    }

    /**
     * @param string $MedLineKartNo
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setMedLineKartNo($MedLineKartNo)
    {
      $this->MedLineKartNo = $MedLineKartNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKekFaturasindanOlusan()
    {
      return $this->IsKekFaturasindanOlusan;
    }

    /**
     * @param boolean $IsKekFaturasindanOlusan
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIsKekFaturasindanOlusan($IsKekFaturasindanOlusan)
    {
      $this->IsKekFaturasindanOlusan = $IsKekFaturasindanOlusan;
      return $this;
    }

    /**
     * @return EFaturaSenaryosu
     */
    public function getEFaturaSenaryosu()
    {
      return $this->EFaturaSenaryosu;
    }

    /**
     * @param EFaturaSenaryosu $EFaturaSenaryosu
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setEFaturaSenaryosu($EFaturaSenaryosu)
    {
      $this->EFaturaSenaryosu = $EFaturaSenaryosu;
      return $this;
    }

    /**
     * @return KFaturaEkBilgi
     */
    public function getFaturaEkBilgi()
    {
      return $this->FaturaEkBilgi;
    }

    /**
     * @param KFaturaEkBilgi $FaturaEkBilgi
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setFaturaEkBilgi($FaturaEkBilgi)
    {
      $this->FaturaEkBilgi = $FaturaEkBilgi;
      return $this;
    }

    /**
     * @return dtTesellumObjId
     */
    public function getDtTesellumObjId()
    {
      return $this->dtTesellumObjId;
    }

    /**
     * @param dtTesellumObjId $dtTesellumObjId
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setDtTesellumObjId($dtTesellumObjId)
    {
      $this->dtTesellumObjId = $dtTesellumObjId;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTesellumdenFaturaIcinEphHesaplansin()
    {
      return $this->IsTesellumdenFaturaIcinEphHesaplansin;
    }

    /**
     * @param boolean $IsTesellumdenFaturaIcinEphHesaplansin
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIsTesellumdenFaturaIcinEphHesaplansin($IsTesellumdenFaturaIcinEphHesaplansin)
    {
      $this->IsTesellumdenFaturaIcinEphHesaplansin = $IsTesellumdenFaturaIcinEphHesaplansin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsPov()
    {
      return $this->IsPov;
    }

    /**
     * @param boolean $IsPov
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setIsPov($IsPov)
    {
      $this->IsPov = $IsPov;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTevkifEdilenKDV()
    {
      return $this->TevkifEdilenKDV;
    }

    /**
     * @param DovizliTutar $TevkifEdilenKDV
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setTevkifEdilenKDV($TevkifEdilenKDV)
    {
      $this->TevkifEdilenKDV = $TevkifEdilenKDV;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getYFLTevkifEdilenKDV()
    {
      return $this->YFLTevkifEdilenKDV;
    }

    /**
     * @param DovizliTutar $YFLTevkifEdilenKDV
     * @return \FurkanMeclis\SuratKargo\Data\KFatura
     */
    public function setYFLTevkifEdilenKDV($YFLTevkifEdilenKDV)
    {
      $this->YFLTevkifEdilenKDV = $YFLTevkifEdilenKDV;
      return $this;
    }

}
