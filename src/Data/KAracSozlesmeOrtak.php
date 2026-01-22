<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracSozlesmeOrtak extends Tanim
{

    /**
     * @var KAdresPointer $SurucuAdres
     */
    protected $SurucuAdres = null;

    /**
     * @var KAracBakimPointer $SonAracBakim
     */
    protected $SonAracBakim = null;

    /**
     * @var KBirimPointer $Birim
     */
    protected $Birim = null;

    /**
     * @var KCariPointer $Carisi
     */
    protected $Carisi = null;

    /**
     * @var CariHesabiPointer $CariHesabi
     */
    protected $CariHesabi = null;

    /**
     * @var KHatPointer $Hat
     */
    protected $Hat = null;

    /**
     * @var KSozlesmePointer $Sozlesme
     */
    protected $Sozlesme = null;

    /**
     * @var KSubePointer $Aktarma
     */
    protected $Aktarma = null;

    /**
     * @var KSubePointer $Bolge
     */
    protected $Bolge = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var KSurucuPointer $Surucu
     */
    protected $Surucu = null;

    /**
     * @var KSurucuPointer $Surucu1
     */
    protected $Surucu1 = null;

    /**
     * @var KAracKasaTip $KasaTip
     */
    protected $KasaTip = null;

    /**
     * @var AracMarka $Marka
     */
    protected $Marka = null;

    /**
     * @var AracModel $Model
     */
    protected $Model = null;

    /**
     * @var AracOtomatikGecisTip $OtomatikGecisTip
     */
    protected $OtomatikGecisTip = null;

    /**
     * @var AracRenk $KasaRenk
     */
    protected $KasaRenk = null;

    /**
     * @var AracRenk $KupaRenk
     */
    protected $KupaRenk = null;

    /**
     * @var AracYakitTip $YakitTip
     */
    protected $YakitTip = null;

    /**
     * @var KAracBelgeTip $AracBelge
     */
    protected $AracBelge = null;

    /**
     * @var KAracCins $Cinsi
     */
    protected $Cinsi = null;

    /**
     * @var KAracKullanimSekli $KullanimSekli
     */
    protected $KullanimSekli = null;

    /**
     * @var KAracSozlesmeTur $SozlesmeTur
     */
    protected $SozlesmeTur = null;

    /**
     * @var KAracStatu $AracStatu
     */
    protected $AracStatu = null;

    /**
     * @var KAracTasitKarti $TasitKarti
     */
    protected $TasitKarti = null;

    /**
     * @var KVergiLevhasi $VergiLevha
     */
    protected $VergiLevha = null;

    /**
     * @var KVergiMukellef $VergiMukellef
     */
    protected $VergiMukellef = null;

    /**
     * @var KSozlesmeDurum $SozlesmeDurum
     */
    protected $SozlesmeDurum = null;

    /**
     * @var \DateTime $IseBaslayabilTar
     */
    protected $IseBaslayabilTar = null;

    /**
     * @var \DateTime $KaskoSigortaBitisTar
     */
    protected $KaskoSigortaBitisTar = null;

    /**
     * @var \DateTime $MuayeneBitisTar
     */
    protected $MuayeneBitisTar = null;

    /**
     * @var \DateTime $PoasKmSonBeyanTar
     */
    protected $PoasKmSonBeyanTar = null;

    /**
     * @var \DateTime $SirketKmSonBeyanTar
     */
    protected $SirketKmSonBeyanTar = null;

    /**
     * @var \DateTime $SozlesmeGecerliTar
     */
    protected $SozlesmeGecerliTar = null;

    /**
     * @var \DateTime $TrafikCikisTar
     */
    protected $TrafikCikisTar = null;

    /**
     * @var \DateTime $TrafikSigortaBitisTar
     */
    protected $TrafikSigortaBitisTar = null;

    /**
     * @var boolean $IsOnOnayli
     */
    protected $IsOnOnayli = null;

    /**
     * @var boolean $IsUzunDonemKiralik
     */
    protected $IsUzunDonemKiralik = null;

    /**
     * @var float $BakimPeriyotGun
     */
    protected $BakimPeriyotGun = null;

    /**
     * @var float $BakimPeriyotKm
     */
    protected $BakimPeriyotKm = null;

    /**
     * @var float $KapasiteDesi
     */
    protected $KapasiteDesi = null;

    /**
     * @var float $KapasiteKG
     */
    protected $KapasiteKG = null;

    /**
     * @var float $kapasiteMetrekup
     */
    protected $kapasiteMetrekup = null;

    /**
     * @var float $KasaBoy
     */
    protected $KasaBoy = null;

    /**
     * @var float $KasaEn
     */
    protected $KasaEn = null;

    /**
     * @var float $KasaYukseklik
     */
    protected $KasaYukseklik = null;

    /**
     * @var float $KaskoBedeli
     */
    protected $KaskoBedeli = null;

    /**
     * @var float $MotorGucu
     */
    protected $MotorGucu = null;

    /**
     * @var float $MTVYilAy1
     */
    protected $MTVYilAy1 = null;

    /**
     * @var float $MTVYilAy2
     */
    protected $MTVYilAy2 = null;

    /**
     * @var float $MuayeneBedeli
     */
    protected $MuayeneBedeli = null;

    /**
     * @var float $PoasKmSonBeyan
     */
    protected $PoasKmSonBeyan = null;

    /**
     * @var float $SilindirHacmi
     */
    protected $SilindirHacmi = null;

    /**
     * @var float $SirketKmSonBeyan
     */
    protected $SirketKmSonBeyan = null;

    /**
     * @var float $SonKm
     */
    protected $SonKm = null;

    /**
     * @var float $TalepUcret
     */
    protected $TalepUcret = null;

    /**
     * @var float $TrafikSigortaBedeli
     */
    protected $TrafikSigortaBedeli = null;

    /**
     * @var float $VerilenUcret
     */
    protected $VerilenUcret = null;

    /**
     * @var float $YakitTuketim100km
     */
    protected $YakitTuketim100km = null;

    /**
     * @var float $YilAyBazindaOzelKullanim
     */
    protected $YilAyBazindaOzelKullanim = null;

    /**
     * @var string $AracTakipKitNo
     */
    protected $AracTakipKitNo = null;

    /**
     * @var string $EskiSahip
     */
    protected $EskiSahip = null;

    /**
     * @var string $KaskoSigortaSirket
     */
    protected $KaskoSigortaSirket = null;

    /**
     * @var string $Plaka
     */
    protected $Plaka = null;

    /**
     * @var string $RuhsatAdres
     */
    protected $RuhsatAdres = null;

    /**
     * @var string $RuhsatNo
     */
    protected $RuhsatNo = null;

    /**
     * @var string $RuhsatSahibi
     */
    protected $RuhsatSahibi = null;

    /**
     * @var string $RuhsatSahipTel
     */
    protected $RuhsatSahipTel = null;

    /**
     * @var string $SasiNo
     */
    protected $SasiNo = null;

    /**
     * @var string $SurucuAd
     */
    protected $SurucuAd = null;

    /**
     * @var string $SurucuBelgeNumarasi
     */
    protected $SurucuBelgeNumarasi = null;

    /**
     * @var string $SurucuCepTel
     */
    protected $SurucuCepTel = null;

    /**
     * @var string $SurucuEhliyetAldigiYer
     */
    protected $SurucuEhliyetAldigiYer = null;

    /**
     * @var string $SurucuEhliyetNo
     */
    protected $SurucuEhliyetNo = null;

    /**
     * @var string $SurucuEhliyetSinif
     */
    protected $SurucuEhliyetSinif = null;

    /**
     * @var string $SurucuEvTel
     */
    protected $SurucuEvTel = null;

    /**
     * @var string $SurucuPersonelSicilNo
     */
    protected $SurucuPersonelSicilNo = null;

    /**
     * @var string $SurucuUnvani
     */
    protected $SurucuUnvani = null;

    /**
     * @var string $SurucuAd1
     */
    protected $SurucuAd1 = null;

    /**
     * @var string $SurucuBelgeNumarasi1
     */
    protected $SurucuBelgeNumarasi1 = null;

    /**
     * @var string $SurucuCepTel1
     */
    protected $SurucuCepTel1 = null;

    /**
     * @var string $SurucuEhliyetAldigiYer1
     */
    protected $SurucuEhliyetAldigiYer1 = null;

    /**
     * @var string $SurucuEhliyetNo1
     */
    protected $SurucuEhliyetNo1 = null;

    /**
     * @var string $SurucuEhliyetSinif1
     */
    protected $SurucuEhliyetSinif1 = null;

    /**
     * @var string $SurucuEvTel1
     */
    protected $SurucuEvTel1 = null;

    /**
     * @var string $SurucuPersonelSicilNo1
     */
    protected $SurucuPersonelSicilNo1 = null;

    /**
     * @var string $SurucuUnvani1
     */
    protected $SurucuUnvani1 = null;

    /**
     * @var string $ModelAciklama
     */
    protected $ModelAciklama = null;

    /**
     * @var string $TrafikSigortaSirket
     */
    protected $TrafikSigortaSirket = null;

    /**
     * @var string $VergiDaire
     */
    protected $VergiDaire = null;

    /**
     * @var string $VergiNo
     */
    protected $VergiNo = null;

    /**
     * @var string $YakitTakipKitNo
     */
    protected $YakitTakipKitNo = null;

    /**
     * @var KAracHareketPointer $SonHareket
     */
    protected $SonHareket = null;

    /**
     * @var AracDurum $AracDurum
     */
    protected $AracDurum = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KAracKasaTip $KasaTip
     * @param AracMarka $Marka
     * @param AracModel $Model
     * @param AracOtomatikGecisTip $OtomatikGecisTip
     * @param AracRenk $KasaRenk
     * @param AracRenk $KupaRenk
     * @param AracYakitTip $YakitTip
     * @param KAracBelgeTip $AracBelge
     * @param KAracCins $Cinsi
     * @param KAracKullanimSekli $KullanimSekli
     * @param KAracSozlesmeTur $SozlesmeTur
     * @param KAracStatu $AracStatu
     * @param KAracTasitKarti $TasitKarti
     * @param KVergiLevhasi $VergiLevha
     * @param KVergiMukellef $VergiMukellef
     * @param KSozlesmeDurum $SozlesmeDurum
     * @param \DateTime $IseBaslayabilTar
     * @param \DateTime $KaskoSigortaBitisTar
     * @param \DateTime $MuayeneBitisTar
     * @param \DateTime $PoasKmSonBeyanTar
     * @param \DateTime $SirketKmSonBeyanTar
     * @param \DateTime $SozlesmeGecerliTar
     * @param \DateTime $TrafikCikisTar
     * @param \DateTime $TrafikSigortaBitisTar
     * @param boolean $IsOnOnayli
     * @param boolean $IsUzunDonemKiralik
     * @param float $BakimPeriyotGun
     * @param float $BakimPeriyotKm
     * @param float $KapasiteDesi
     * @param float $KapasiteKG
     * @param float $kapasiteMetrekup
     * @param float $KasaBoy
     * @param float $KasaEn
     * @param float $KasaYukseklik
     * @param float $KaskoBedeli
     * @param float $MotorGucu
     * @param float $MTVYilAy1
     * @param float $MTVYilAy2
     * @param float $MuayeneBedeli
     * @param float $PoasKmSonBeyan
     * @param float $SilindirHacmi
     * @param float $SirketKmSonBeyan
     * @param float $SonKm
     * @param float $TalepUcret
     * @param float $TrafikSigortaBedeli
     * @param float $VerilenUcret
     * @param float $YakitTuketim100km
     * @param float $YilAyBazindaOzelKullanim
     * @param AracDurum $AracDurum
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $KasaTip, $Marka, $Model, $OtomatikGecisTip, $KasaRenk, $KupaRenk, $YakitTip, $AracBelge, $Cinsi, $KullanimSekli, $SozlesmeTur, $AracStatu, $TasitKarti, $VergiLevha, $VergiMukellef, $SozlesmeDurum, \DateTime $IseBaslayabilTar, \DateTime $KaskoSigortaBitisTar, \DateTime $MuayeneBitisTar, \DateTime $PoasKmSonBeyanTar, \DateTime $SirketKmSonBeyanTar, \DateTime $SozlesmeGecerliTar, \DateTime $TrafikCikisTar, \DateTime $TrafikSigortaBitisTar, $IsOnOnayli, $IsUzunDonemKiralik, $BakimPeriyotGun, $BakimPeriyotKm, $KapasiteDesi, $KapasiteKG, $kapasiteMetrekup, $KasaBoy, $KasaEn, $KasaYukseklik, $KaskoBedeli, $MotorGucu, $MTVYilAy1, $MTVYilAy2, $MuayeneBedeli, $PoasKmSonBeyan, $SilindirHacmi, $SirketKmSonBeyan, $SonKm, $TalepUcret, $TrafikSigortaBedeli, $VerilenUcret, $YakitTuketim100km, $YilAyBazindaOzelKullanim, $AracDurum)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->KasaTip = $KasaTip;
      $this->Marka = $Marka;
      $this->Model = $Model;
      $this->OtomatikGecisTip = $OtomatikGecisTip;
      $this->KasaRenk = $KasaRenk;
      $this->KupaRenk = $KupaRenk;
      $this->YakitTip = $YakitTip;
      $this->AracBelge = $AracBelge;
      $this->Cinsi = $Cinsi;
      $this->KullanimSekli = $KullanimSekli;
      $this->SozlesmeTur = $SozlesmeTur;
      $this->AracStatu = $AracStatu;
      $this->TasitKarti = $TasitKarti;
      $this->VergiLevha = $VergiLevha;
      $this->VergiMukellef = $VergiMukellef;
      $this->SozlesmeDurum = $SozlesmeDurum;
      $this->IseBaslayabilTar = $IseBaslayabilTar->format(\DateTime::ATOM);
      $this->KaskoSigortaBitisTar = $KaskoSigortaBitisTar->format(\DateTime::ATOM);
      $this->MuayeneBitisTar = $MuayeneBitisTar->format(\DateTime::ATOM);
      $this->PoasKmSonBeyanTar = $PoasKmSonBeyanTar->format(\DateTime::ATOM);
      $this->SirketKmSonBeyanTar = $SirketKmSonBeyanTar->format(\DateTime::ATOM);
      $this->SozlesmeGecerliTar = $SozlesmeGecerliTar->format(\DateTime::ATOM);
      $this->TrafikCikisTar = $TrafikCikisTar->format(\DateTime::ATOM);
      $this->TrafikSigortaBitisTar = $TrafikSigortaBitisTar->format(\DateTime::ATOM);
      $this->IsOnOnayli = $IsOnOnayli;
      $this->IsUzunDonemKiralik = $IsUzunDonemKiralik;
      $this->BakimPeriyotGun = $BakimPeriyotGun;
      $this->BakimPeriyotKm = $BakimPeriyotKm;
      $this->KapasiteDesi = $KapasiteDesi;
      $this->KapasiteKG = $KapasiteKG;
      $this->kapasiteMetrekup = $kapasiteMetrekup;
      $this->KasaBoy = $KasaBoy;
      $this->KasaEn = $KasaEn;
      $this->KasaYukseklik = $KasaYukseklik;
      $this->KaskoBedeli = $KaskoBedeli;
      $this->MotorGucu = $MotorGucu;
      $this->MTVYilAy1 = $MTVYilAy1;
      $this->MTVYilAy2 = $MTVYilAy2;
      $this->MuayeneBedeli = $MuayeneBedeli;
      $this->PoasKmSonBeyan = $PoasKmSonBeyan;
      $this->SilindirHacmi = $SilindirHacmi;
      $this->SirketKmSonBeyan = $SirketKmSonBeyan;
      $this->SonKm = $SonKm;
      $this->TalepUcret = $TalepUcret;
      $this->TrafikSigortaBedeli = $TrafikSigortaBedeli;
      $this->VerilenUcret = $VerilenUcret;
      $this->YakitTuketim100km = $YakitTuketim100km;
      $this->YilAyBazindaOzelKullanim = $YilAyBazindaOzelKullanim;
      $this->AracDurum = $AracDurum;
    }

    /**
     * @return KAdresPointer
     */
    public function getSurucuAdres()
    {
      return $this->SurucuAdres;
    }

    /**
     * @param KAdresPointer $SurucuAdres
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuAdres($SurucuAdres)
    {
      $this->SurucuAdres = $SurucuAdres;
      return $this;
    }

    /**
     * @return KAracBakimPointer
     */
    public function getSonAracBakim()
    {
      return $this->SonAracBakim;
    }

    /**
     * @param KAracBakimPointer $SonAracBakim
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSonAracBakim($SonAracBakim)
    {
      $this->SonAracBakim = $SonAracBakim;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setBirim($Birim)
    {
      $this->Birim = $Birim;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setCarisi($Carisi)
    {
      $this->Carisi = $Carisi;
      return $this;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getCariHesabi()
    {
      return $this->CariHesabi;
    }

    /**
     * @param CariHesabiPointer $CariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setCariHesabi($CariHesabi)
    {
      $this->CariHesabi = $CariHesabi;
      return $this;
    }

    /**
     * @return KHatPointer
     */
    public function getHat()
    {
      return $this->Hat;
    }

    /**
     * @param KHatPointer $Hat
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setHat($Hat)
    {
      $this->Hat = $Hat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSozlesme($Sozlesme)
    {
      $this->Sozlesme = $Sozlesme;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getAktarma()
    {
      return $this->Aktarma;
    }

    /**
     * @param KSubePointer $Aktarma
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setAktarma($Aktarma)
    {
      $this->Aktarma = $Aktarma;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getBolge()
    {
      return $this->Bolge;
    }

    /**
     * @param KSubePointer $Bolge
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setBolge($Bolge)
    {
      $this->Bolge = $Bolge;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return KSurucuPointer
     */
    public function getSurucu()
    {
      return $this->Surucu;
    }

    /**
     * @param KSurucuPointer $Surucu
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucu($Surucu)
    {
      $this->Surucu = $Surucu;
      return $this;
    }

    /**
     * @return KSurucuPointer
     */
    public function getSurucu1()
    {
      return $this->Surucu1;
    }

    /**
     * @param KSurucuPointer $Surucu1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucu1($Surucu1)
    {
      $this->Surucu1 = $Surucu1;
      return $this;
    }

    /**
     * @return KAracKasaTip
     */
    public function getKasaTip()
    {
      return $this->KasaTip;
    }

    /**
     * @param KAracKasaTip $KasaTip
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKasaTip($KasaTip)
    {
      $this->KasaTip = $KasaTip;
      return $this;
    }

    /**
     * @return AracMarka
     */
    public function getMarka()
    {
      return $this->Marka;
    }

    /**
     * @param AracMarka $Marka
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setMarka($Marka)
    {
      $this->Marka = $Marka;
      return $this;
    }

    /**
     * @return AracModel
     */
    public function getModel()
    {
      return $this->Model;
    }

    /**
     * @param AracModel $Model
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setModel($Model)
    {
      $this->Model = $Model;
      return $this;
    }

    /**
     * @return AracOtomatikGecisTip
     */
    public function getOtomatikGecisTip()
    {
      return $this->OtomatikGecisTip;
    }

    /**
     * @param AracOtomatikGecisTip $OtomatikGecisTip
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setOtomatikGecisTip($OtomatikGecisTip)
    {
      $this->OtomatikGecisTip = $OtomatikGecisTip;
      return $this;
    }

    /**
     * @return AracRenk
     */
    public function getKasaRenk()
    {
      return $this->KasaRenk;
    }

    /**
     * @param AracRenk $KasaRenk
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKasaRenk($KasaRenk)
    {
      $this->KasaRenk = $KasaRenk;
      return $this;
    }

    /**
     * @return AracRenk
     */
    public function getKupaRenk()
    {
      return $this->KupaRenk;
    }

    /**
     * @param AracRenk $KupaRenk
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKupaRenk($KupaRenk)
    {
      $this->KupaRenk = $KupaRenk;
      return $this;
    }

    /**
     * @return AracYakitTip
     */
    public function getYakitTip()
    {
      return $this->YakitTip;
    }

    /**
     * @param AracYakitTip $YakitTip
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setYakitTip($YakitTip)
    {
      $this->YakitTip = $YakitTip;
      return $this;
    }

    /**
     * @return KAracBelgeTip
     */
    public function getAracBelge()
    {
      return $this->AracBelge;
    }

    /**
     * @param KAracBelgeTip $AracBelge
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setAracBelge($AracBelge)
    {
      $this->AracBelge = $AracBelge;
      return $this;
    }

    /**
     * @return KAracCins
     */
    public function getCinsi()
    {
      return $this->Cinsi;
    }

    /**
     * @param KAracCins $Cinsi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setCinsi($Cinsi)
    {
      $this->Cinsi = $Cinsi;
      return $this;
    }

    /**
     * @return KAracKullanimSekli
     */
    public function getKullanimSekli()
    {
      return $this->KullanimSekli;
    }

    /**
     * @param KAracKullanimSekli $KullanimSekli
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKullanimSekli($KullanimSekli)
    {
      $this->KullanimSekli = $KullanimSekli;
      return $this;
    }

    /**
     * @return KAracSozlesmeTur
     */
    public function getSozlesmeTur()
    {
      return $this->SozlesmeTur;
    }

    /**
     * @param KAracSozlesmeTur $SozlesmeTur
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSozlesmeTur($SozlesmeTur)
    {
      $this->SozlesmeTur = $SozlesmeTur;
      return $this;
    }

    /**
     * @return KAracStatu
     */
    public function getAracStatu()
    {
      return $this->AracStatu;
    }

    /**
     * @param KAracStatu $AracStatu
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setAracStatu($AracStatu)
    {
      $this->AracStatu = $AracStatu;
      return $this;
    }

    /**
     * @return KAracTasitKarti
     */
    public function getTasitKarti()
    {
      return $this->TasitKarti;
    }

    /**
     * @param KAracTasitKarti $TasitKarti
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setTasitKarti($TasitKarti)
    {
      $this->TasitKarti = $TasitKarti;
      return $this;
    }

    /**
     * @return KVergiLevhasi
     */
    public function getVergiLevha()
    {
      return $this->VergiLevha;
    }

    /**
     * @param KVergiLevhasi $VergiLevha
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setVergiLevha($VergiLevha)
    {
      $this->VergiLevha = $VergiLevha;
      return $this;
    }

    /**
     * @return KVergiMukellef
     */
    public function getVergiMukellef()
    {
      return $this->VergiMukellef;
    }

    /**
     * @param KVergiMukellef $VergiMukellef
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setVergiMukellef($VergiMukellef)
    {
      $this->VergiMukellef = $VergiMukellef;
      return $this;
    }

    /**
     * @return KSozlesmeDurum
     */
    public function getSozlesmeDurum()
    {
      return $this->SozlesmeDurum;
    }

    /**
     * @param KSozlesmeDurum $SozlesmeDurum
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSozlesmeDurum($SozlesmeDurum)
    {
      $this->SozlesmeDurum = $SozlesmeDurum;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getIseBaslayabilTar()
    {
      if ($this->IseBaslayabilTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->IseBaslayabilTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $IseBaslayabilTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setIseBaslayabilTar(\DateTime $IseBaslayabilTar)
    {
      $this->IseBaslayabilTar = $IseBaslayabilTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKaskoSigortaBitisTar()
    {
      if ($this->KaskoSigortaBitisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KaskoSigortaBitisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KaskoSigortaBitisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKaskoSigortaBitisTar(\DateTime $KaskoSigortaBitisTar)
    {
      $this->KaskoSigortaBitisTar = $KaskoSigortaBitisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getMuayeneBitisTar()
    {
      if ($this->MuayeneBitisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->MuayeneBitisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $MuayeneBitisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setMuayeneBitisTar(\DateTime $MuayeneBitisTar)
    {
      $this->MuayeneBitisTar = $MuayeneBitisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPoasKmSonBeyanTar()
    {
      if ($this->PoasKmSonBeyanTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PoasKmSonBeyanTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PoasKmSonBeyanTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setPoasKmSonBeyanTar(\DateTime $PoasKmSonBeyanTar)
    {
      $this->PoasKmSonBeyanTar = $PoasKmSonBeyanTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSirketKmSonBeyanTar()
    {
      if ($this->SirketKmSonBeyanTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SirketKmSonBeyanTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SirketKmSonBeyanTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSirketKmSonBeyanTar(\DateTime $SirketKmSonBeyanTar)
    {
      $this->SirketKmSonBeyanTar = $SirketKmSonBeyanTar->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSozlesmeGecerliTar(\DateTime $SozlesmeGecerliTar)
    {
      $this->SozlesmeGecerliTar = $SozlesmeGecerliTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTrafikCikisTar()
    {
      if ($this->TrafikCikisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TrafikCikisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TrafikCikisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setTrafikCikisTar(\DateTime $TrafikCikisTar)
    {
      $this->TrafikCikisTar = $TrafikCikisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTrafikSigortaBitisTar()
    {
      if ($this->TrafikSigortaBitisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TrafikSigortaBitisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TrafikSigortaBitisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setTrafikSigortaBitisTar(\DateTime $TrafikSigortaBitisTar)
    {
      $this->TrafikSigortaBitisTar = $TrafikSigortaBitisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsOnOnayli()
    {
      return $this->IsOnOnayli;
    }

    /**
     * @param boolean $IsOnOnayli
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setIsOnOnayli($IsOnOnayli)
    {
      $this->IsOnOnayli = $IsOnOnayli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUzunDonemKiralik()
    {
      return $this->IsUzunDonemKiralik;
    }

    /**
     * @param boolean $IsUzunDonemKiralik
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setIsUzunDonemKiralik($IsUzunDonemKiralik)
    {
      $this->IsUzunDonemKiralik = $IsUzunDonemKiralik;
      return $this;
    }

    /**
     * @return float
     */
    public function getBakimPeriyotGun()
    {
      return $this->BakimPeriyotGun;
    }

    /**
     * @param float $BakimPeriyotGun
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setBakimPeriyotGun($BakimPeriyotGun)
    {
      $this->BakimPeriyotGun = $BakimPeriyotGun;
      return $this;
    }

    /**
     * @return float
     */
    public function getBakimPeriyotKm()
    {
      return $this->BakimPeriyotKm;
    }

    /**
     * @param float $BakimPeriyotKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setBakimPeriyotKm($BakimPeriyotKm)
    {
      $this->BakimPeriyotKm = $BakimPeriyotKm;
      return $this;
    }

    /**
     * @return float
     */
    public function getKapasiteDesi()
    {
      return $this->KapasiteDesi;
    }

    /**
     * @param float $KapasiteDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKapasiteDesi($KapasiteDesi)
    {
      $this->KapasiteDesi = $KapasiteDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getKapasiteKG()
    {
      return $this->KapasiteKG;
    }

    /**
     * @param float $KapasiteKG
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKapasiteKG($KapasiteKG)
    {
      $this->KapasiteKG = $KapasiteKG;
      return $this;
    }

    /**
     * @return float
     */
    public function getKapasiteMetrekup()
    {
      return $this->kapasiteMetrekup;
    }

    /**
     * @param float $kapasiteMetrekup
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKapasiteMetrekup($kapasiteMetrekup)
    {
      $this->kapasiteMetrekup = $kapasiteMetrekup;
      return $this;
    }

    /**
     * @return float
     */
    public function getKasaBoy()
    {
      return $this->KasaBoy;
    }

    /**
     * @param float $KasaBoy
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKasaBoy($KasaBoy)
    {
      $this->KasaBoy = $KasaBoy;
      return $this;
    }

    /**
     * @return float
     */
    public function getKasaEn()
    {
      return $this->KasaEn;
    }

    /**
     * @param float $KasaEn
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKasaEn($KasaEn)
    {
      $this->KasaEn = $KasaEn;
      return $this;
    }

    /**
     * @return float
     */
    public function getKasaYukseklik()
    {
      return $this->KasaYukseklik;
    }

    /**
     * @param float $KasaYukseklik
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKasaYukseklik($KasaYukseklik)
    {
      $this->KasaYukseklik = $KasaYukseklik;
      return $this;
    }

    /**
     * @return float
     */
    public function getKaskoBedeli()
    {
      return $this->KaskoBedeli;
    }

    /**
     * @param float $KaskoBedeli
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKaskoBedeli($KaskoBedeli)
    {
      $this->KaskoBedeli = $KaskoBedeli;
      return $this;
    }

    /**
     * @return float
     */
    public function getMotorGucu()
    {
      return $this->MotorGucu;
    }

    /**
     * @param float $MotorGucu
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setMotorGucu($MotorGucu)
    {
      $this->MotorGucu = $MotorGucu;
      return $this;
    }

    /**
     * @return float
     */
    public function getMTVYilAy1()
    {
      return $this->MTVYilAy1;
    }

    /**
     * @param float $MTVYilAy1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setMTVYilAy1($MTVYilAy1)
    {
      $this->MTVYilAy1 = $MTVYilAy1;
      return $this;
    }

    /**
     * @return float
     */
    public function getMTVYilAy2()
    {
      return $this->MTVYilAy2;
    }

    /**
     * @param float $MTVYilAy2
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setMTVYilAy2($MTVYilAy2)
    {
      $this->MTVYilAy2 = $MTVYilAy2;
      return $this;
    }

    /**
     * @return float
     */
    public function getMuayeneBedeli()
    {
      return $this->MuayeneBedeli;
    }

    /**
     * @param float $MuayeneBedeli
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setMuayeneBedeli($MuayeneBedeli)
    {
      $this->MuayeneBedeli = $MuayeneBedeli;
      return $this;
    }

    /**
     * @return float
     */
    public function getPoasKmSonBeyan()
    {
      return $this->PoasKmSonBeyan;
    }

    /**
     * @param float $PoasKmSonBeyan
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setPoasKmSonBeyan($PoasKmSonBeyan)
    {
      $this->PoasKmSonBeyan = $PoasKmSonBeyan;
      return $this;
    }

    /**
     * @return float
     */
    public function getSilindirHacmi()
    {
      return $this->SilindirHacmi;
    }

    /**
     * @param float $SilindirHacmi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSilindirHacmi($SilindirHacmi)
    {
      $this->SilindirHacmi = $SilindirHacmi;
      return $this;
    }

    /**
     * @return float
     */
    public function getSirketKmSonBeyan()
    {
      return $this->SirketKmSonBeyan;
    }

    /**
     * @param float $SirketKmSonBeyan
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSirketKmSonBeyan($SirketKmSonBeyan)
    {
      $this->SirketKmSonBeyan = $SirketKmSonBeyan;
      return $this;
    }

    /**
     * @return float
     */
    public function getSonKm()
    {
      return $this->SonKm;
    }

    /**
     * @param float $SonKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSonKm($SonKm)
    {
      $this->SonKm = $SonKm;
      return $this;
    }

    /**
     * @return float
     */
    public function getTalepUcret()
    {
      return $this->TalepUcret;
    }

    /**
     * @param float $TalepUcret
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setTalepUcret($TalepUcret)
    {
      $this->TalepUcret = $TalepUcret;
      return $this;
    }

    /**
     * @return float
     */
    public function getTrafikSigortaBedeli()
    {
      return $this->TrafikSigortaBedeli;
    }

    /**
     * @param float $TrafikSigortaBedeli
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setTrafikSigortaBedeli($TrafikSigortaBedeli)
    {
      $this->TrafikSigortaBedeli = $TrafikSigortaBedeli;
      return $this;
    }

    /**
     * @return float
     */
    public function getVerilenUcret()
    {
      return $this->VerilenUcret;
    }

    /**
     * @param float $VerilenUcret
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setVerilenUcret($VerilenUcret)
    {
      $this->VerilenUcret = $VerilenUcret;
      return $this;
    }

    /**
     * @return float
     */
    public function getYakitTuketim100km()
    {
      return $this->YakitTuketim100km;
    }

    /**
     * @param float $YakitTuketim100km
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setYakitTuketim100km($YakitTuketim100km)
    {
      $this->YakitTuketim100km = $YakitTuketim100km;
      return $this;
    }

    /**
     * @return float
     */
    public function getYilAyBazindaOzelKullanim()
    {
      return $this->YilAyBazindaOzelKullanim;
    }

    /**
     * @param float $YilAyBazindaOzelKullanim
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setYilAyBazindaOzelKullanim($YilAyBazindaOzelKullanim)
    {
      $this->YilAyBazindaOzelKullanim = $YilAyBazindaOzelKullanim;
      return $this;
    }

    /**
     * @return string
     */
    public function getAracTakipKitNo()
    {
      return $this->AracTakipKitNo;
    }

    /**
     * @param string $AracTakipKitNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setAracTakipKitNo($AracTakipKitNo)
    {
      $this->AracTakipKitNo = $AracTakipKitNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEskiSahip()
    {
      return $this->EskiSahip;
    }

    /**
     * @param string $EskiSahip
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setEskiSahip($EskiSahip)
    {
      $this->EskiSahip = $EskiSahip;
      return $this;
    }

    /**
     * @return string
     */
    public function getKaskoSigortaSirket()
    {
      return $this->KaskoSigortaSirket;
    }

    /**
     * @param string $KaskoSigortaSirket
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setKaskoSigortaSirket($KaskoSigortaSirket)
    {
      $this->KaskoSigortaSirket = $KaskoSigortaSirket;
      return $this;
    }

    /**
     * @return string
     */
    public function getPlaka()
    {
      return $this->Plaka;
    }

    /**
     * @param string $Plaka
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setPlaka($Plaka)
    {
      $this->Plaka = $Plaka;
      return $this;
    }

    /**
     * @return string
     */
    public function getRuhsatAdres()
    {
      return $this->RuhsatAdres;
    }

    /**
     * @param string $RuhsatAdres
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setRuhsatAdres($RuhsatAdres)
    {
      $this->RuhsatAdres = $RuhsatAdres;
      return $this;
    }

    /**
     * @return string
     */
    public function getRuhsatNo()
    {
      return $this->RuhsatNo;
    }

    /**
     * @param string $RuhsatNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setRuhsatNo($RuhsatNo)
    {
      $this->RuhsatNo = $RuhsatNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getRuhsatSahibi()
    {
      return $this->RuhsatSahibi;
    }

    /**
     * @param string $RuhsatSahibi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setRuhsatSahibi($RuhsatSahibi)
    {
      $this->RuhsatSahibi = $RuhsatSahibi;
      return $this;
    }

    /**
     * @return string
     */
    public function getRuhsatSahipTel()
    {
      return $this->RuhsatSahipTel;
    }

    /**
     * @param string $RuhsatSahipTel
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setRuhsatSahipTel($RuhsatSahipTel)
    {
      $this->RuhsatSahipTel = $RuhsatSahipTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getSasiNo()
    {
      return $this->SasiNo;
    }

    /**
     * @param string $SasiNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSasiNo($SasiNo)
    {
      $this->SasiNo = $SasiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuAd()
    {
      return $this->SurucuAd;
    }

    /**
     * @param string $SurucuAd
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuAd($SurucuAd)
    {
      $this->SurucuAd = $SurucuAd;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuBelgeNumarasi()
    {
      return $this->SurucuBelgeNumarasi;
    }

    /**
     * @param string $SurucuBelgeNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuBelgeNumarasi($SurucuBelgeNumarasi)
    {
      $this->SurucuBelgeNumarasi = $SurucuBelgeNumarasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuCepTel()
    {
      return $this->SurucuCepTel;
    }

    /**
     * @param string $SurucuCepTel
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuCepTel($SurucuCepTel)
    {
      $this->SurucuCepTel = $SurucuCepTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEhliyetAldigiYer()
    {
      return $this->SurucuEhliyetAldigiYer;
    }

    /**
     * @param string $SurucuEhliyetAldigiYer
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEhliyetAldigiYer($SurucuEhliyetAldigiYer)
    {
      $this->SurucuEhliyetAldigiYer = $SurucuEhliyetAldigiYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEhliyetNo()
    {
      return $this->SurucuEhliyetNo;
    }

    /**
     * @param string $SurucuEhliyetNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEhliyetNo($SurucuEhliyetNo)
    {
      $this->SurucuEhliyetNo = $SurucuEhliyetNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEhliyetSinif()
    {
      return $this->SurucuEhliyetSinif;
    }

    /**
     * @param string $SurucuEhliyetSinif
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEhliyetSinif($SurucuEhliyetSinif)
    {
      $this->SurucuEhliyetSinif = $SurucuEhliyetSinif;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEvTel()
    {
      return $this->SurucuEvTel;
    }

    /**
     * @param string $SurucuEvTel
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEvTel($SurucuEvTel)
    {
      $this->SurucuEvTel = $SurucuEvTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuPersonelSicilNo()
    {
      return $this->SurucuPersonelSicilNo;
    }

    /**
     * @param string $SurucuPersonelSicilNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuPersonelSicilNo($SurucuPersonelSicilNo)
    {
      $this->SurucuPersonelSicilNo = $SurucuPersonelSicilNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuUnvani()
    {
      return $this->SurucuUnvani;
    }

    /**
     * @param string $SurucuUnvani
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuUnvani($SurucuUnvani)
    {
      $this->SurucuUnvani = $SurucuUnvani;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuAd1()
    {
      return $this->SurucuAd1;
    }

    /**
     * @param string $SurucuAd1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuAd1($SurucuAd1)
    {
      $this->SurucuAd1 = $SurucuAd1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuBelgeNumarasi1()
    {
      return $this->SurucuBelgeNumarasi1;
    }

    /**
     * @param string $SurucuBelgeNumarasi1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuBelgeNumarasi1($SurucuBelgeNumarasi1)
    {
      $this->SurucuBelgeNumarasi1 = $SurucuBelgeNumarasi1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuCepTel1()
    {
      return $this->SurucuCepTel1;
    }

    /**
     * @param string $SurucuCepTel1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuCepTel1($SurucuCepTel1)
    {
      $this->SurucuCepTel1 = $SurucuCepTel1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEhliyetAldigiYer1()
    {
      return $this->SurucuEhliyetAldigiYer1;
    }

    /**
     * @param string $SurucuEhliyetAldigiYer1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEhliyetAldigiYer1($SurucuEhliyetAldigiYer1)
    {
      $this->SurucuEhliyetAldigiYer1 = $SurucuEhliyetAldigiYer1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEhliyetNo1()
    {
      return $this->SurucuEhliyetNo1;
    }

    /**
     * @param string $SurucuEhliyetNo1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEhliyetNo1($SurucuEhliyetNo1)
    {
      $this->SurucuEhliyetNo1 = $SurucuEhliyetNo1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEhliyetSinif1()
    {
      return $this->SurucuEhliyetSinif1;
    }

    /**
     * @param string $SurucuEhliyetSinif1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEhliyetSinif1($SurucuEhliyetSinif1)
    {
      $this->SurucuEhliyetSinif1 = $SurucuEhliyetSinif1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuEvTel1()
    {
      return $this->SurucuEvTel1;
    }

    /**
     * @param string $SurucuEvTel1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuEvTel1($SurucuEvTel1)
    {
      $this->SurucuEvTel1 = $SurucuEvTel1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuPersonelSicilNo1()
    {
      return $this->SurucuPersonelSicilNo1;
    }

    /**
     * @param string $SurucuPersonelSicilNo1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuPersonelSicilNo1($SurucuPersonelSicilNo1)
    {
      $this->SurucuPersonelSicilNo1 = $SurucuPersonelSicilNo1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuUnvani1()
    {
      return $this->SurucuUnvani1;
    }

    /**
     * @param string $SurucuUnvani1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSurucuUnvani1($SurucuUnvani1)
    {
      $this->SurucuUnvani1 = $SurucuUnvani1;
      return $this;
    }

    /**
     * @return string
     */
    public function getModelAciklama()
    {
      return $this->ModelAciklama;
    }

    /**
     * @param string $ModelAciklama
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setModelAciklama($ModelAciklama)
    {
      $this->ModelAciklama = $ModelAciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getTrafikSigortaSirket()
    {
      return $this->TrafikSigortaSirket;
    }

    /**
     * @param string $TrafikSigortaSirket
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setTrafikSigortaSirket($TrafikSigortaSirket)
    {
      $this->TrafikSigortaSirket = $TrafikSigortaSirket;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setVergiNo($VergiNo)
    {
      $this->VergiNo = $VergiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getYakitTakipKitNo()
    {
      return $this->YakitTakipKitNo;
    }

    /**
     * @param string $YakitTakipKitNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setYakitTakipKitNo($YakitTakipKitNo)
    {
      $this->YakitTakipKitNo = $YakitTakipKitNo;
      return $this;
    }

    /**
     * @return KAracHareketPointer
     */
    public function getSonHareket()
    {
      return $this->SonHareket;
    }

    /**
     * @param KAracHareketPointer $SonHareket
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setSonHareket($SonHareket)
    {
      $this->SonHareket = $SonHareket;
      return $this;
    }

    /**
     * @return AracDurum
     */
    public function getAracDurum()
    {
      return $this->AracDurum;
    }

    /**
     * @param AracDurum $AracDurum
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setAracDurum($AracDurum)
    {
      $this->AracDurum = $AracDurum;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSozlesmeOrtak
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

}
