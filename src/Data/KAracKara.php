<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracKara extends KAracSozlesmeOrtak
{

    /**
     * @var \DateTime $Surucu1BasTarihi
     */
    protected $Surucu1BasTarihi = null;

    /**
     * @var \DateTime $Surucu1BitTarihi
     */
    protected $Surucu1BitTarihi = null;

    /**
     * @var \DateTime $Surucu2BasTarihi
     */
    protected $Surucu2BasTarihi = null;

    /**
     * @var \DateTime $Surucu2BitTarihi
     */
    protected $Surucu2BitTarihi = null;

    /**
     * @var KLookupTablePointer $AracMarka
     */
    protected $AracMarka = null;

    /**
     * @var string $UyducihaziId
     */
    protected $UyducihaziId = null;

    /**
     * @var string $UyduTelefonNumarasi
     */
    protected $UyduTelefonNumarasi = null;

    /**
     * @var \DateTime $UyduTakilmaTarihi
     */
    protected $UyduTakilmaTarihi = null;

    /**
     * @var \DateTime $UyduSokulmeTarihi
     */
    protected $UyduSokulmeTarihi = null;

    /**
     * @var string $UyduCihazTipi
     */
    protected $UyduCihazTipi = null;

    /**
     * @var \DateTime $LocaMontajTarihi
     */
    protected $LocaMontajTarihi = null;

    /**
     * @var boolean $LocaVar
     */
    protected $LocaVar = null;

    /**
     * @var \DateTime $FileMontajTarihi
     */
    protected $FileMontajTarihi = null;

    /**
     * @var boolean $FileVar
     */
    protected $FileVar = null;

    /**
     * @var KLookupTablePointer $TelefonMarkasi
     */
    protected $TelefonMarkasi = null;

    /**
     * @var KLookupTablePointer $TelefonModeli
     */
    protected $TelefonModeli = null;

    /**
     * @var string $IMeiNumarasi
     */
    protected $IMeiNumarasi = null;

    /**
     * @var string $SimKartNosu
     */
    protected $SimKartNosu = null;

    /**
     * @var float $MuayeneKm
     */
    protected $MuayeneKm = null;

    /**
     * @var \DateTime $BakimTarihi
     */
    protected $BakimTarihi = null;

    /**
     * @var string $BakimEvrakNo
     */
    protected $BakimEvrakNo = null;

    /**
     * @var float $BakimTutar
     */
    protected $BakimTutar = null;

    /**
     * @var string $BakimAciklama
     */
    protected $BakimAciklama = null;

    /**
     * @var boolean $IsRuhsatFotokopisi
     */
    protected $IsRuhsatFotokopisi = null;

    /**
     * @var boolean $IsTrafikSigortaPolicesi
     */
    protected $IsTrafikSigortaPolicesi = null;

    /**
     * @var boolean $IsKaskoPolicesi
     */
    protected $IsKaskoPolicesi = null;

    /**
     * @var boolean $IsK1YetkiBelgesi
     */
    protected $IsK1YetkiBelgesi = null;

    /**
     * @var boolean $IsTasimaSozlesmesi
     */
    protected $IsTasimaSozlesmesi = null;

    /**
     * @var boolean $IsAracSahibiKimlikFotokopisi
     */
    protected $IsAracSahibiKimlikFotokopisi = null;

    /**
     * @var boolean $IsAracSahibiIkametgahBelgesi
     */
    protected $IsAracSahibiIkametgahBelgesi = null;

    /**
     * @var boolean $IsAracSahibiSabikaKaydi
     */
    protected $IsAracSahibiSabikaKaydi = null;

    /**
     * @var boolean $IsAracSahibiVergiLevhasi
     */
    protected $IsAracSahibiVergiLevhasi = null;

    /**
     * @var boolean $IsAracSahibiTeminatSenedi
     */
    protected $IsAracSahibiTeminatSenedi = null;

    /**
     * @var boolean $IsAracSurucusuEhliyetFotokopisi
     */
    protected $IsAracSurucusuEhliyetFotokopisi = null;

    /**
     * @var boolean $IsAracSurucusuKimlikFotokopisi
     */
    protected $IsAracSurucusuKimlikFotokopisi = null;

    /**
     * @var boolean $IsAracSurucusuIkametgahBelgesi
     */
    protected $IsAracSurucusuIkametgahBelgesi = null;

    /**
     * @var boolean $IsAracSurucusuSabikaKaydiBelgesi
     */
    protected $IsAracSurucusuSabikaKaydiBelgesi = null;

    /**
     * @var boolean $IsAracSurucusuTeminatSenedi
     */
    protected $IsAracSurucusuTeminatSenedi = null;

    /**
     * @var boolean $IsAracSurucusuSrcBelgesi
     */
    protected $IsAracSurucusuSrcBelgesi = null;

    /**
     * @var float $AzamiYukluAgirlik
     */
    protected $AzamiYukluAgirlik = null;

    /**
     * @var float $NetAgirlik
     */
    protected $NetAgirlik = null;

    /**
     * @var KLookupTablePointer $AracMarkaModel
     */
    protected $AracMarkaModel = null;

    /**
     * @var string $MotorNo
     */
    protected $MotorNo = null;

    /**
     * @var string $TescilNo
     */
    protected $TescilNo = null;

    /**
     * @var string $IlkTescilNo
     */
    protected $IlkTescilNo = null;

    /**
     * @var Resimler $Resimler
     */
    protected $Resimler = null;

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
     * @param \DateTime $Surucu1BasTarihi
     * @param \DateTime $Surucu1BitTarihi
     * @param \DateTime $Surucu2BasTarihi
     * @param \DateTime $Surucu2BitTarihi
     * @param \DateTime $UyduTakilmaTarihi
     * @param \DateTime $UyduSokulmeTarihi
     * @param \DateTime $LocaMontajTarihi
     * @param boolean $LocaVar
     * @param \DateTime $FileMontajTarihi
     * @param boolean $FileVar
     * @param float $MuayeneKm
     * @param \DateTime $BakimTarihi
     * @param float $BakimTutar
     * @param boolean $IsRuhsatFotokopisi
     * @param boolean $IsTrafikSigortaPolicesi
     * @param boolean $IsKaskoPolicesi
     * @param boolean $IsK1YetkiBelgesi
     * @param boolean $IsTasimaSozlesmesi
     * @param boolean $IsAracSahibiKimlikFotokopisi
     * @param boolean $IsAracSahibiIkametgahBelgesi
     * @param boolean $IsAracSahibiSabikaKaydi
     * @param boolean $IsAracSahibiVergiLevhasi
     * @param boolean $IsAracSahibiTeminatSenedi
     * @param boolean $IsAracSurucusuEhliyetFotokopisi
     * @param boolean $IsAracSurucusuKimlikFotokopisi
     * @param boolean $IsAracSurucusuIkametgahBelgesi
     * @param boolean $IsAracSurucusuSabikaKaydiBelgesi
     * @param boolean $IsAracSurucusuTeminatSenedi
     * @param boolean $IsAracSurucusuSrcBelgesi
     * @param float $AzamiYukluAgirlik
     * @param float $NetAgirlik
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $KasaTip, $Marka, $Model, $OtomatikGecisTip, $KasaRenk, $KupaRenk, $YakitTip, $AracBelge, $Cinsi, $KullanimSekli, $SozlesmeTur, $AracStatu, $TasitKarti, $VergiLevha, $VergiMukellef, $SozlesmeDurum, \DateTime $IseBaslayabilTar, \DateTime $KaskoSigortaBitisTar, \DateTime $MuayeneBitisTar, \DateTime $PoasKmSonBeyanTar, \DateTime $SirketKmSonBeyanTar, \DateTime $SozlesmeGecerliTar, \DateTime $TrafikCikisTar, \DateTime $TrafikSigortaBitisTar, $IsOnOnayli, $IsUzunDonemKiralik, $BakimPeriyotGun, $BakimPeriyotKm, $KapasiteDesi, $KapasiteKG, $kapasiteMetrekup, $KasaBoy, $KasaEn, $KasaYukseklik, $KaskoBedeli, $MotorGucu, $MTVYilAy1, $MTVYilAy2, $MuayeneBedeli, $PoasKmSonBeyan, $SilindirHacmi, $SirketKmSonBeyan, $SonKm, $TalepUcret, $TrafikSigortaBedeli, $VerilenUcret, $YakitTuketim100km, $YilAyBazindaOzelKullanim, $AracDurum, \DateTime $Surucu1BasTarihi, \DateTime $Surucu1BitTarihi, \DateTime $Surucu2BasTarihi, \DateTime $Surucu2BitTarihi, \DateTime $UyduTakilmaTarihi, \DateTime $UyduSokulmeTarihi, \DateTime $LocaMontajTarihi, $LocaVar, \DateTime $FileMontajTarihi, $FileVar, $MuayeneKm, \DateTime $BakimTarihi, $BakimTutar, $IsRuhsatFotokopisi, $IsTrafikSigortaPolicesi, $IsKaskoPolicesi, $IsK1YetkiBelgesi, $IsTasimaSozlesmesi, $IsAracSahibiKimlikFotokopisi, $IsAracSahibiIkametgahBelgesi, $IsAracSahibiSabikaKaydi, $IsAracSahibiVergiLevhasi, $IsAracSahibiTeminatSenedi, $IsAracSurucusuEhliyetFotokopisi, $IsAracSurucusuKimlikFotokopisi, $IsAracSurucusuIkametgahBelgesi, $IsAracSurucusuSabikaKaydiBelgesi, $IsAracSurucusuTeminatSenedi, $IsAracSurucusuSrcBelgesi, $AzamiYukluAgirlik, $NetAgirlik)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $KasaTip, $Marka, $Model, $OtomatikGecisTip, $KasaRenk, $KupaRenk, $YakitTip, $AracBelge, $Cinsi, $KullanimSekli, $SozlesmeTur, $AracStatu, $TasitKarti, $VergiLevha, $VergiMukellef, $SozlesmeDurum, $IseBaslayabilTar, $KaskoSigortaBitisTar, $MuayeneBitisTar, $PoasKmSonBeyanTar, $SirketKmSonBeyanTar, $SozlesmeGecerliTar, $TrafikCikisTar, $TrafikSigortaBitisTar, $IsOnOnayli, $IsUzunDonemKiralik, $BakimPeriyotGun, $BakimPeriyotKm, $KapasiteDesi, $KapasiteKG, $kapasiteMetrekup, $KasaBoy, $KasaEn, $KasaYukseklik, $KaskoBedeli, $MotorGucu, $MTVYilAy1, $MTVYilAy2, $MuayeneBedeli, $PoasKmSonBeyan, $SilindirHacmi, $SirketKmSonBeyan, $SonKm, $TalepUcret, $TrafikSigortaBedeli, $VerilenUcret, $YakitTuketim100km, $YilAyBazindaOzelKullanim, $AracDurum);
      $this->Surucu1BasTarihi = $Surucu1BasTarihi->format(\DateTime::ATOM);
      $this->Surucu1BitTarihi = $Surucu1BitTarihi->format(\DateTime::ATOM);
      $this->Surucu2BasTarihi = $Surucu2BasTarihi->format(\DateTime::ATOM);
      $this->Surucu2BitTarihi = $Surucu2BitTarihi->format(\DateTime::ATOM);
      $this->UyduTakilmaTarihi = $UyduTakilmaTarihi->format(\DateTime::ATOM);
      $this->UyduSokulmeTarihi = $UyduSokulmeTarihi->format(\DateTime::ATOM);
      $this->LocaMontajTarihi = $LocaMontajTarihi->format(\DateTime::ATOM);
      $this->LocaVar = $LocaVar;
      $this->FileMontajTarihi = $FileMontajTarihi->format(\DateTime::ATOM);
      $this->FileVar = $FileVar;
      $this->MuayeneKm = $MuayeneKm;
      $this->BakimTarihi = $BakimTarihi->format(\DateTime::ATOM);
      $this->BakimTutar = $BakimTutar;
      $this->IsRuhsatFotokopisi = $IsRuhsatFotokopisi;
      $this->IsTrafikSigortaPolicesi = $IsTrafikSigortaPolicesi;
      $this->IsKaskoPolicesi = $IsKaskoPolicesi;
      $this->IsK1YetkiBelgesi = $IsK1YetkiBelgesi;
      $this->IsTasimaSozlesmesi = $IsTasimaSozlesmesi;
      $this->IsAracSahibiKimlikFotokopisi = $IsAracSahibiKimlikFotokopisi;
      $this->IsAracSahibiIkametgahBelgesi = $IsAracSahibiIkametgahBelgesi;
      $this->IsAracSahibiSabikaKaydi = $IsAracSahibiSabikaKaydi;
      $this->IsAracSahibiVergiLevhasi = $IsAracSahibiVergiLevhasi;
      $this->IsAracSahibiTeminatSenedi = $IsAracSahibiTeminatSenedi;
      $this->IsAracSurucusuEhliyetFotokopisi = $IsAracSurucusuEhliyetFotokopisi;
      $this->IsAracSurucusuKimlikFotokopisi = $IsAracSurucusuKimlikFotokopisi;
      $this->IsAracSurucusuIkametgahBelgesi = $IsAracSurucusuIkametgahBelgesi;
      $this->IsAracSurucusuSabikaKaydiBelgesi = $IsAracSurucusuSabikaKaydiBelgesi;
      $this->IsAracSurucusuTeminatSenedi = $IsAracSurucusuTeminatSenedi;
      $this->IsAracSurucusuSrcBelgesi = $IsAracSurucusuSrcBelgesi;
      $this->AzamiYukluAgirlik = $AzamiYukluAgirlik;
      $this->NetAgirlik = $NetAgirlik;
    }

    /**
     * @return \DateTime
     */
    public function getSurucu1BasTarihi()
    {
      if ($this->Surucu1BasTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Surucu1BasTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Surucu1BasTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setSurucu1BasTarihi(\DateTime $Surucu1BasTarihi)
    {
      $this->Surucu1BasTarihi = $Surucu1BasTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSurucu1BitTarihi()
    {
      if ($this->Surucu1BitTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Surucu1BitTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Surucu1BitTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setSurucu1BitTarihi(\DateTime $Surucu1BitTarihi)
    {
      $this->Surucu1BitTarihi = $Surucu1BitTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSurucu2BasTarihi()
    {
      if ($this->Surucu2BasTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Surucu2BasTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Surucu2BasTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setSurucu2BasTarihi(\DateTime $Surucu2BasTarihi)
    {
      $this->Surucu2BasTarihi = $Surucu2BasTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSurucu2BitTarihi()
    {
      if ($this->Surucu2BitTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Surucu2BitTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Surucu2BitTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setSurucu2BitTarihi(\DateTime $Surucu2BitTarihi)
    {
      $this->Surucu2BitTarihi = $Surucu2BitTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KLookupTablePointer
     */
    public function getAracMarka()
    {
      return $this->AracMarka;
    }

    /**
     * @param KLookupTablePointer $AracMarka
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setAracMarka($AracMarka)
    {
      $this->AracMarka = $AracMarka;
      return $this;
    }

    /**
     * @return string
     */
    public function getUyducihaziId()
    {
      return $this->UyducihaziId;
    }

    /**
     * @param string $UyducihaziId
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setUyducihaziId($UyducihaziId)
    {
      $this->UyducihaziId = $UyducihaziId;
      return $this;
    }

    /**
     * @return string
     */
    public function getUyduTelefonNumarasi()
    {
      return $this->UyduTelefonNumarasi;
    }

    /**
     * @param string $UyduTelefonNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setUyduTelefonNumarasi($UyduTelefonNumarasi)
    {
      $this->UyduTelefonNumarasi = $UyduTelefonNumarasi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getUyduTakilmaTarihi()
    {
      if ($this->UyduTakilmaTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->UyduTakilmaTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $UyduTakilmaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setUyduTakilmaTarihi(\DateTime $UyduTakilmaTarihi)
    {
      $this->UyduTakilmaTarihi = $UyduTakilmaTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getUyduSokulmeTarihi()
    {
      if ($this->UyduSokulmeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->UyduSokulmeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $UyduSokulmeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setUyduSokulmeTarihi(\DateTime $UyduSokulmeTarihi)
    {
      $this->UyduSokulmeTarihi = $UyduSokulmeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getUyduCihazTipi()
    {
      return $this->UyduCihazTipi;
    }

    /**
     * @param string $UyduCihazTipi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setUyduCihazTipi($UyduCihazTipi)
    {
      $this->UyduCihazTipi = $UyduCihazTipi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getLocaMontajTarihi()
    {
      if ($this->LocaMontajTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->LocaMontajTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $LocaMontajTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setLocaMontajTarihi(\DateTime $LocaMontajTarihi)
    {
      $this->LocaMontajTarihi = $LocaMontajTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getLocaVar()
    {
      return $this->LocaVar;
    }

    /**
     * @param boolean $LocaVar
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setLocaVar($LocaVar)
    {
      $this->LocaVar = $LocaVar;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getFileMontajTarihi()
    {
      if ($this->FileMontajTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->FileMontajTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $FileMontajTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setFileMontajTarihi(\DateTime $FileMontajTarihi)
    {
      $this->FileMontajTarihi = $FileMontajTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getFileVar()
    {
      return $this->FileVar;
    }

    /**
     * @param boolean $FileVar
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setFileVar($FileVar)
    {
      $this->FileVar = $FileVar;
      return $this;
    }

    /**
     * @return KLookupTablePointer
     */
    public function getTelefonMarkasi()
    {
      return $this->TelefonMarkasi;
    }

    /**
     * @param KLookupTablePointer $TelefonMarkasi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setTelefonMarkasi($TelefonMarkasi)
    {
      $this->TelefonMarkasi = $TelefonMarkasi;
      return $this;
    }

    /**
     * @return KLookupTablePointer
     */
    public function getTelefonModeli()
    {
      return $this->TelefonModeli;
    }

    /**
     * @param KLookupTablePointer $TelefonModeli
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setTelefonModeli($TelefonModeli)
    {
      $this->TelefonModeli = $TelefonModeli;
      return $this;
    }

    /**
     * @return string
     */
    public function getIMeiNumarasi()
    {
      return $this->IMeiNumarasi;
    }

    /**
     * @param string $IMeiNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIMeiNumarasi($IMeiNumarasi)
    {
      $this->IMeiNumarasi = $IMeiNumarasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getSimKartNosu()
    {
      return $this->SimKartNosu;
    }

    /**
     * @param string $SimKartNosu
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setSimKartNosu($SimKartNosu)
    {
      $this->SimKartNosu = $SimKartNosu;
      return $this;
    }

    /**
     * @return float
     */
    public function getMuayeneKm()
    {
      return $this->MuayeneKm;
    }

    /**
     * @param float $MuayeneKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setMuayeneKm($MuayeneKm)
    {
      $this->MuayeneKm = $MuayeneKm;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBakimTarihi()
    {
      if ($this->BakimTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BakimTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BakimTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setBakimTarihi(\DateTime $BakimTarihi)
    {
      $this->BakimTarihi = $BakimTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getBakimEvrakNo()
    {
      return $this->BakimEvrakNo;
    }

    /**
     * @param string $BakimEvrakNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setBakimEvrakNo($BakimEvrakNo)
    {
      $this->BakimEvrakNo = $BakimEvrakNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getBakimTutar()
    {
      return $this->BakimTutar;
    }

    /**
     * @param float $BakimTutar
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setBakimTutar($BakimTutar)
    {
      $this->BakimTutar = $BakimTutar;
      return $this;
    }

    /**
     * @return string
     */
    public function getBakimAciklama()
    {
      return $this->BakimAciklama;
    }

    /**
     * @param string $BakimAciklama
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setBakimAciklama($BakimAciklama)
    {
      $this->BakimAciklama = $BakimAciklama;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsRuhsatFotokopisi()
    {
      return $this->IsRuhsatFotokopisi;
    }

    /**
     * @param boolean $IsRuhsatFotokopisi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsRuhsatFotokopisi($IsRuhsatFotokopisi)
    {
      $this->IsRuhsatFotokopisi = $IsRuhsatFotokopisi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTrafikSigortaPolicesi()
    {
      return $this->IsTrafikSigortaPolicesi;
    }

    /**
     * @param boolean $IsTrafikSigortaPolicesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsTrafikSigortaPolicesi($IsTrafikSigortaPolicesi)
    {
      $this->IsTrafikSigortaPolicesi = $IsTrafikSigortaPolicesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKaskoPolicesi()
    {
      return $this->IsKaskoPolicesi;
    }

    /**
     * @param boolean $IsKaskoPolicesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsKaskoPolicesi($IsKaskoPolicesi)
    {
      $this->IsKaskoPolicesi = $IsKaskoPolicesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsK1YetkiBelgesi()
    {
      return $this->IsK1YetkiBelgesi;
    }

    /**
     * @param boolean $IsK1YetkiBelgesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsK1YetkiBelgesi($IsK1YetkiBelgesi)
    {
      $this->IsK1YetkiBelgesi = $IsK1YetkiBelgesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTasimaSozlesmesi()
    {
      return $this->IsTasimaSozlesmesi;
    }

    /**
     * @param boolean $IsTasimaSozlesmesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsTasimaSozlesmesi($IsTasimaSozlesmesi)
    {
      $this->IsTasimaSozlesmesi = $IsTasimaSozlesmesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSahibiKimlikFotokopisi()
    {
      return $this->IsAracSahibiKimlikFotokopisi;
    }

    /**
     * @param boolean $IsAracSahibiKimlikFotokopisi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSahibiKimlikFotokopisi($IsAracSahibiKimlikFotokopisi)
    {
      $this->IsAracSahibiKimlikFotokopisi = $IsAracSahibiKimlikFotokopisi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSahibiIkametgahBelgesi()
    {
      return $this->IsAracSahibiIkametgahBelgesi;
    }

    /**
     * @param boolean $IsAracSahibiIkametgahBelgesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSahibiIkametgahBelgesi($IsAracSahibiIkametgahBelgesi)
    {
      $this->IsAracSahibiIkametgahBelgesi = $IsAracSahibiIkametgahBelgesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSahibiSabikaKaydi()
    {
      return $this->IsAracSahibiSabikaKaydi;
    }

    /**
     * @param boolean $IsAracSahibiSabikaKaydi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSahibiSabikaKaydi($IsAracSahibiSabikaKaydi)
    {
      $this->IsAracSahibiSabikaKaydi = $IsAracSahibiSabikaKaydi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSahibiVergiLevhasi()
    {
      return $this->IsAracSahibiVergiLevhasi;
    }

    /**
     * @param boolean $IsAracSahibiVergiLevhasi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSahibiVergiLevhasi($IsAracSahibiVergiLevhasi)
    {
      $this->IsAracSahibiVergiLevhasi = $IsAracSahibiVergiLevhasi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSahibiTeminatSenedi()
    {
      return $this->IsAracSahibiTeminatSenedi;
    }

    /**
     * @param boolean $IsAracSahibiTeminatSenedi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSahibiTeminatSenedi($IsAracSahibiTeminatSenedi)
    {
      $this->IsAracSahibiTeminatSenedi = $IsAracSahibiTeminatSenedi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSurucusuEhliyetFotokopisi()
    {
      return $this->IsAracSurucusuEhliyetFotokopisi;
    }

    /**
     * @param boolean $IsAracSurucusuEhliyetFotokopisi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSurucusuEhliyetFotokopisi($IsAracSurucusuEhliyetFotokopisi)
    {
      $this->IsAracSurucusuEhliyetFotokopisi = $IsAracSurucusuEhliyetFotokopisi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSurucusuKimlikFotokopisi()
    {
      return $this->IsAracSurucusuKimlikFotokopisi;
    }

    /**
     * @param boolean $IsAracSurucusuKimlikFotokopisi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSurucusuKimlikFotokopisi($IsAracSurucusuKimlikFotokopisi)
    {
      $this->IsAracSurucusuKimlikFotokopisi = $IsAracSurucusuKimlikFotokopisi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSurucusuIkametgahBelgesi()
    {
      return $this->IsAracSurucusuIkametgahBelgesi;
    }

    /**
     * @param boolean $IsAracSurucusuIkametgahBelgesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSurucusuIkametgahBelgesi($IsAracSurucusuIkametgahBelgesi)
    {
      $this->IsAracSurucusuIkametgahBelgesi = $IsAracSurucusuIkametgahBelgesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSurucusuSabikaKaydiBelgesi()
    {
      return $this->IsAracSurucusuSabikaKaydiBelgesi;
    }

    /**
     * @param boolean $IsAracSurucusuSabikaKaydiBelgesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSurucusuSabikaKaydiBelgesi($IsAracSurucusuSabikaKaydiBelgesi)
    {
      $this->IsAracSurucusuSabikaKaydiBelgesi = $IsAracSurucusuSabikaKaydiBelgesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSurucusuTeminatSenedi()
    {
      return $this->IsAracSurucusuTeminatSenedi;
    }

    /**
     * @param boolean $IsAracSurucusuTeminatSenedi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSurucusuTeminatSenedi($IsAracSurucusuTeminatSenedi)
    {
      $this->IsAracSurucusuTeminatSenedi = $IsAracSurucusuTeminatSenedi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSurucusuSrcBelgesi()
    {
      return $this->IsAracSurucusuSrcBelgesi;
    }

    /**
     * @param boolean $IsAracSurucusuSrcBelgesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIsAracSurucusuSrcBelgesi($IsAracSurucusuSrcBelgesi)
    {
      $this->IsAracSurucusuSrcBelgesi = $IsAracSurucusuSrcBelgesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getAzamiYukluAgirlik()
    {
      return $this->AzamiYukluAgirlik;
    }

    /**
     * @param float $AzamiYukluAgirlik
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setAzamiYukluAgirlik($AzamiYukluAgirlik)
    {
      $this->AzamiYukluAgirlik = $AzamiYukluAgirlik;
      return $this;
    }

    /**
     * @return float
     */
    public function getNetAgirlik()
    {
      return $this->NetAgirlik;
    }

    /**
     * @param float $NetAgirlik
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setNetAgirlik($NetAgirlik)
    {
      $this->NetAgirlik = $NetAgirlik;
      return $this;
    }

    /**
     * @return KLookupTablePointer
     */
    public function getAracMarkaModel()
    {
      return $this->AracMarkaModel;
    }

    /**
     * @param KLookupTablePointer $AracMarkaModel
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setAracMarkaModel($AracMarkaModel)
    {
      $this->AracMarkaModel = $AracMarkaModel;
      return $this;
    }

    /**
     * @return string
     */
    public function getMotorNo()
    {
      return $this->MotorNo;
    }

    /**
     * @param string $MotorNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setMotorNo($MotorNo)
    {
      $this->MotorNo = $MotorNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTescilNo()
    {
      return $this->TescilNo;
    }

    /**
     * @param string $TescilNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setTescilNo($TescilNo)
    {
      $this->TescilNo = $TescilNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlkTescilNo()
    {
      return $this->IlkTescilNo;
    }

    /**
     * @param string $IlkTescilNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setIlkTescilNo($IlkTescilNo)
    {
      $this->IlkTescilNo = $IlkTescilNo;
      return $this;
    }

    /**
     * @return Resimler
     */
    public function getResimler()
    {
      return $this->Resimler;
    }

    /**
     * @param Resimler $Resimler
     * @return \FurkanMeclis\SuratKargo\Data\KAracKara
     */
    public function setResimler($Resimler)
    {
      $this->Resimler = $Resimler;
      return $this;
    }

}
