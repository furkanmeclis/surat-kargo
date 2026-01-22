<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSube extends Entity
{

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var SubeTip $Tipi
     */
    protected $Tipi = null;

    /**
     * @var GunlukCalismaDurum $GunlukCalismaDurum
     */
    protected $GunlukCalismaDurum = null;

    /**
     * @var SubeTipTur $TipTur
     */
    protected $TipTur = null;

    /**
     * @var KSubePointer $BagliOlduguSube
     */
    protected $BagliOlduguSube = null;

    /**
     * @var KSubePointer $BagliOlduguAktarma
     */
    protected $BagliOlduguAktarma = null;

    /**
     * @var float $AktarmayaUzaklik
     */
    protected $AktarmayaUzaklik = null;

    /**
     * @var KCariPointer $Carisi
     */
    protected $Carisi = null;

    /**
     * @var int $SP_IsyeriObjId
     */
    protected $SP_IsyeriObjId = null;

    /**
     * @var KAdresPointer $Adresi
     */
    protected $Adresi = null;

    /**
     * @var string $IPTel
     */
    protected $IPTel = null;

    /**
     * @var string $SabitTel
     */
    protected $SabitTel = null;

    /**
     * @var string $Fax
     */
    protected $Fax = null;

    /**
     * @var string $Gsm
     */
    protected $Gsm = null;

    /**
     * @var string $GsmKisa
     */
    protected $GsmKisa = null;

    /**
     * @var boolean $IsTahsilatKapali
     */
    protected $IsTahsilatKapali = null;

    /**
     * @var boolean $IsFaturaKapali
     */
    protected $IsFaturaKapali = null;

    /**
     * @var boolean $IsTesellumKapali
     */
    protected $IsTesellumKapali = null;

    /**
     * @var boolean $IsTeslimatKapali
     */
    protected $IsTeslimatKapali = null;

    /**
     * @var boolean $IsYuklemeKapali
     */
    protected $IsYuklemeKapali = null;

    /**
     * @var boolean $IsMusteriSozlesmeKapali
     */
    protected $IsMusteriSozlesmeKapali = null;

    /**
     * @var boolean $IsAracSozlesmeKapali
     */
    protected $IsAracSozlesmeKapali = null;

    /**
     * @var boolean $IsCariKapali
     */
    protected $IsCariKapali = null;

    /**
     * @var boolean $Faaliyettemi
     */
    protected $Faaliyettemi = null;

    /**
     * @var boolean $IsMerkezSITesellumKapali
     */
    protected $IsMerkezSITesellumKapali = null;

    /**
     * @var boolean $IsBolgeSITesellumKapali
     */
    protected $IsBolgeSITesellumKapali = null;

    /**
     * @var float $GazeteBayiKDVOran
     */
    protected $GazeteBayiKDVOran = null;

    /**
     * @var boolean $IsKibris
     */
    protected $IsKibris = null;

    /**
     * @var string $Enlem
     */
    protected $Enlem = null;

    /**
     * @var string $Boylam
     */
    protected $Boylam = null;

    /**
     * @var string $BLink
     */
    protected $BLink = null;

    /**
     * @var string $LinkUrl
     */
    protected $LinkUrl = null;

    /**
     * @var \DateTime $IslemTarihi
     */
    protected $IslemTarihi = null;

    /**
     * @var string $ReferansGrup
     */
    protected $ReferansGrup = null;

    /**
     * @var \DateTime $KapatilmaTarihi
     */
    protected $KapatilmaTarihi = null;

    /**
     * @var \DateTime $FaaliyetDurdurulmaTarihi
     */
    protected $FaaliyetDurdurulmaTarihi = null;

    /**
     * @var string $NobetBitSaati
     */
    protected $NobetBitSaati = null;

    /**
     * @var string $EvrakKesimBasSaati
     */
    protected $EvrakKesimBasSaati = null;

    /**
     * @var string $EvrakKesimBasSaatiDefault
     */
    protected $EvrakKesimBasSaatiDefault = null;

    /**
     * @var string $EvrakKesimBitSaati
     */
    protected $EvrakKesimBitSaati = null;

    /**
     * @var string $EvrakKesimBitSaatiDefault
     */
    protected $EvrakKesimBitSaatiDefault = null;

    /**
     * @var string $EvrakKesimBasSaatiCts
     */
    protected $EvrakKesimBasSaatiCts = null;

    /**
     * @var string $EvrakKesimBasSaatiCtsDefault
     */
    protected $EvrakKesimBasSaatiCtsDefault = null;

    /**
     * @var string $EvrakKesimBitSaatiCts
     */
    protected $EvrakKesimBitSaatiCts = null;

    /**
     * @var string $EvrakKesimBitSaatiCtsDefault
     */
    protected $EvrakKesimBitSaatiCtsDefault = null;

    /**
     * @var string $EvrakKesimBasSaatiPzr
     */
    protected $EvrakKesimBasSaatiPzr = null;

    /**
     * @var string $EvrakKesimBasSaatiPzrDefault
     */
    protected $EvrakKesimBasSaatiPzrDefault = null;

    /**
     * @var string $EvrakKesimBitSaatiPzr
     */
    protected $EvrakKesimBitSaatiPzr = null;

    /**
     * @var string $EvrakKesimBitSaatiPzrDefault
     */
    protected $EvrakKesimBitSaatiPzrDefault = null;

    /**
     * @var boolean $IsSaatKontrolAcik
     */
    protected $IsSaatKontrolAcik = null;

    /**
     * @var ArrayOfKSubeBiyografisi $KSubeBiyografileri
     */
    protected $KSubeBiyografileri = null;

    /**
     * @var string $GrupNo
     */
    protected $GrupNo = null;

    /**
     * @var string $MikroKontrol
     */
    protected $MikroKontrol = null;

    /**
     * @var UpdateEdilecekAlan $UpdateEdilecekAlan
     */
    protected $UpdateEdilecekAlan = null;

    /**
     * @var int $CikisKota
     */
    protected $CikisKota = null;

    /**
     * @var int $VarisKota
     */
    protected $VarisKota = null;

    /**
     * @var int $DesiKota
     */
    protected $DesiKota = null;

    /**
     * @var int $KgKota
     */
    protected $KgKota = null;

    /**
     * @var string $EtiketAdi
     */
    protected $EtiketAdi = null;

    /**
     * @var string $LogoOrgBirimCode
     */
    protected $LogoOrgBirimCode = null;

    /**
     * @var string $HumanistDepartmanCode
     */
    protected $HumanistDepartmanCode = null;

    /**
     * @var string $SubeTipleri
     */
    protected $SubeTipleri = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param SubeTip $Tipi
     * @param GunlukCalismaDurum $GunlukCalismaDurum
     * @param SubeTipTur $TipTur
     * @param float $AktarmayaUzaklik
     * @param int $SP_IsyeriObjId
     * @param boolean $IsTahsilatKapali
     * @param boolean $IsFaturaKapali
     * @param boolean $IsTesellumKapali
     * @param boolean $IsTeslimatKapali
     * @param boolean $IsYuklemeKapali
     * @param boolean $IsMusteriSozlesmeKapali
     * @param boolean $IsAracSozlesmeKapali
     * @param boolean $IsCariKapali
     * @param boolean $Faaliyettemi
     * @param boolean $IsMerkezSITesellumKapali
     * @param boolean $IsBolgeSITesellumKapali
     * @param float $GazeteBayiKDVOran
     * @param boolean $IsKibris
     * @param \DateTime $IslemTarihi
     * @param \DateTime $KapatilmaTarihi
     * @param \DateTime $FaaliyetDurdurulmaTarihi
     * @param boolean $IsSaatKontrolAcik
     * @param UpdateEdilecekAlan $UpdateEdilecekAlan
     * @param int $CikisKota
     * @param int $VarisKota
     * @param int $DesiKota
     * @param int $KgKota
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tipi, $GunlukCalismaDurum, $TipTur, $AktarmayaUzaklik, $SP_IsyeriObjId, $IsTahsilatKapali, $IsFaturaKapali, $IsTesellumKapali, $IsTeslimatKapali, $IsYuklemeKapali, $IsMusteriSozlesmeKapali, $IsAracSozlesmeKapali, $IsCariKapali, $Faaliyettemi, $IsMerkezSITesellumKapali, $IsBolgeSITesellumKapali, $GazeteBayiKDVOran, $IsKibris, \DateTime $IslemTarihi, \DateTime $KapatilmaTarihi, \DateTime $FaaliyetDurdurulmaTarihi, $IsSaatKontrolAcik, $UpdateEdilecekAlan, $CikisKota, $VarisKota, $DesiKota, $KgKota)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Tipi = $Tipi;
      $this->GunlukCalismaDurum = $GunlukCalismaDurum;
      $this->TipTur = $TipTur;
      $this->AktarmayaUzaklik = $AktarmayaUzaklik;
      $this->SP_IsyeriObjId = $SP_IsyeriObjId;
      $this->IsTahsilatKapali = $IsTahsilatKapali;
      $this->IsFaturaKapali = $IsFaturaKapali;
      $this->IsTesellumKapali = $IsTesellumKapali;
      $this->IsTeslimatKapali = $IsTeslimatKapali;
      $this->IsYuklemeKapali = $IsYuklemeKapali;
      $this->IsMusteriSozlesmeKapali = $IsMusteriSozlesmeKapali;
      $this->IsAracSozlesmeKapali = $IsAracSozlesmeKapali;
      $this->IsCariKapali = $IsCariKapali;
      $this->Faaliyettemi = $Faaliyettemi;
      $this->IsMerkezSITesellumKapali = $IsMerkezSITesellumKapali;
      $this->IsBolgeSITesellumKapali = $IsBolgeSITesellumKapali;
      $this->GazeteBayiKDVOran = $GazeteBayiKDVOran;
      $this->IsKibris = $IsKibris;
      $this->IslemTarihi = $IslemTarihi->format(\DateTime::ATOM);
      $this->KapatilmaTarihi = $KapatilmaTarihi->format(\DateTime::ATOM);
      $this->FaaliyetDurdurulmaTarihi = $FaaliyetDurdurulmaTarihi->format(\DateTime::ATOM);
      $this->IsSaatKontrolAcik = $IsSaatKontrolAcik;
      $this->UpdateEdilecekAlan = $UpdateEdilecekAlan;
      $this->CikisKota = $CikisKota;
      $this->VarisKota = $VarisKota;
      $this->DesiKota = $DesiKota;
      $this->KgKota = $KgKota;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return SubeTip
     */
    public function getTipi()
    {
      return $this->Tipi;
    }

    /**
     * @param SubeTip $Tipi
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setTipi($Tipi)
    {
      $this->Tipi = $Tipi;
      return $this;
    }

    /**
     * @return GunlukCalismaDurum
     */
    public function getGunlukCalismaDurum()
    {
      return $this->GunlukCalismaDurum;
    }

    /**
     * @param GunlukCalismaDurum $GunlukCalismaDurum
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setGunlukCalismaDurum($GunlukCalismaDurum)
    {
      $this->GunlukCalismaDurum = $GunlukCalismaDurum;
      return $this;
    }

    /**
     * @return SubeTipTur
     */
    public function getTipTur()
    {
      return $this->TipTur;
    }

    /**
     * @param SubeTipTur $TipTur
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setTipTur($TipTur)
    {
      $this->TipTur = $TipTur;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getBagliOlduguSube()
    {
      return $this->BagliOlduguSube;
    }

    /**
     * @param KSubePointer $BagliOlduguSube
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setBagliOlduguSube($BagliOlduguSube)
    {
      $this->BagliOlduguSube = $BagliOlduguSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getBagliOlduguAktarma()
    {
      return $this->BagliOlduguAktarma;
    }

    /**
     * @param KSubePointer $BagliOlduguAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setBagliOlduguAktarma($BagliOlduguAktarma)
    {
      $this->BagliOlduguAktarma = $BagliOlduguAktarma;
      return $this;
    }

    /**
     * @return float
     */
    public function getAktarmayaUzaklik()
    {
      return $this->AktarmayaUzaklik;
    }

    /**
     * @param float $AktarmayaUzaklik
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setAktarmayaUzaklik($AktarmayaUzaklik)
    {
      $this->AktarmayaUzaklik = $AktarmayaUzaklik;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setCarisi($Carisi)
    {
      $this->Carisi = $Carisi;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_IsyeriObjId()
    {
      return $this->SP_IsyeriObjId;
    }

    /**
     * @param int $SP_IsyeriObjId
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setSP_IsyeriObjId($SP_IsyeriObjId)
    {
      $this->SP_IsyeriObjId = $SP_IsyeriObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setAdresi($Adresi)
    {
      $this->Adresi = $Adresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIPTel()
    {
      return $this->IPTel;
    }

    /**
     * @param string $IPTel
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIPTel($IPTel)
    {
      $this->IPTel = $IPTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getSabitTel()
    {
      return $this->SabitTel;
    }

    /**
     * @param string $SabitTel
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setSabitTel($SabitTel)
    {
      $this->SabitTel = $SabitTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getFax()
    {
      return $this->Fax;
    }

    /**
     * @param string $Fax
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setFax($Fax)
    {
      $this->Fax = $Fax;
      return $this;
    }

    /**
     * @return string
     */
    public function getGsm()
    {
      return $this->Gsm;
    }

    /**
     * @param string $Gsm
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setGsm($Gsm)
    {
      $this->Gsm = $Gsm;
      return $this;
    }

    /**
     * @return string
     */
    public function getGsmKisa()
    {
      return $this->GsmKisa;
    }

    /**
     * @param string $GsmKisa
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setGsmKisa($GsmKisa)
    {
      $this->GsmKisa = $GsmKisa;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTahsilatKapali()
    {
      return $this->IsTahsilatKapali;
    }

    /**
     * @param boolean $IsTahsilatKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsTahsilatKapali($IsTahsilatKapali)
    {
      $this->IsTahsilatKapali = $IsTahsilatKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsFaturaKapali()
    {
      return $this->IsFaturaKapali;
    }

    /**
     * @param boolean $IsFaturaKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsFaturaKapali($IsFaturaKapali)
    {
      $this->IsFaturaKapali = $IsFaturaKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTesellumKapali()
    {
      return $this->IsTesellumKapali;
    }

    /**
     * @param boolean $IsTesellumKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsTesellumKapali($IsTesellumKapali)
    {
      $this->IsTesellumKapali = $IsTesellumKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTeslimatKapali()
    {
      return $this->IsTeslimatKapali;
    }

    /**
     * @param boolean $IsTeslimatKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsTeslimatKapali($IsTeslimatKapali)
    {
      $this->IsTeslimatKapali = $IsTeslimatKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsYuklemeKapali()
    {
      return $this->IsYuklemeKapali;
    }

    /**
     * @param boolean $IsYuklemeKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsYuklemeKapali($IsYuklemeKapali)
    {
      $this->IsYuklemeKapali = $IsYuklemeKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMusteriSozlesmeKapali()
    {
      return $this->IsMusteriSozlesmeKapali;
    }

    /**
     * @param boolean $IsMusteriSozlesmeKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsMusteriSozlesmeKapali($IsMusteriSozlesmeKapali)
    {
      $this->IsMusteriSozlesmeKapali = $IsMusteriSozlesmeKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAracSozlesmeKapali()
    {
      return $this->IsAracSozlesmeKapali;
    }

    /**
     * @param boolean $IsAracSozlesmeKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsAracSozlesmeKapali($IsAracSozlesmeKapali)
    {
      $this->IsAracSozlesmeKapali = $IsAracSozlesmeKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsCariKapali()
    {
      return $this->IsCariKapali;
    }

    /**
     * @param boolean $IsCariKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsCariKapali($IsCariKapali)
    {
      $this->IsCariKapali = $IsCariKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getFaaliyettemi()
    {
      return $this->Faaliyettemi;
    }

    /**
     * @param boolean $Faaliyettemi
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setFaaliyettemi($Faaliyettemi)
    {
      $this->Faaliyettemi = $Faaliyettemi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMerkezSITesellumKapali()
    {
      return $this->IsMerkezSITesellumKapali;
    }

    /**
     * @param boolean $IsMerkezSITesellumKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsMerkezSITesellumKapali($IsMerkezSITesellumKapali)
    {
      $this->IsMerkezSITesellumKapali = $IsMerkezSITesellumKapali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsBolgeSITesellumKapali()
    {
      return $this->IsBolgeSITesellumKapali;
    }

    /**
     * @param boolean $IsBolgeSITesellumKapali
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsBolgeSITesellumKapali($IsBolgeSITesellumKapali)
    {
      $this->IsBolgeSITesellumKapali = $IsBolgeSITesellumKapali;
      return $this;
    }

    /**
     * @return float
     */
    public function getGazeteBayiKDVOran()
    {
      return $this->GazeteBayiKDVOran;
    }

    /**
     * @param float $GazeteBayiKDVOran
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setGazeteBayiKDVOran($GazeteBayiKDVOran)
    {
      $this->GazeteBayiKDVOran = $GazeteBayiKDVOran;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKibris()
    {
      return $this->IsKibris;
    }

    /**
     * @param boolean $IsKibris
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsKibris($IsKibris)
    {
      $this->IsKibris = $IsKibris;
      return $this;
    }

    /**
     * @return string
     */
    public function getEnlem()
    {
      return $this->Enlem;
    }

    /**
     * @param string $Enlem
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEnlem($Enlem)
    {
      $this->Enlem = $Enlem;
      return $this;
    }

    /**
     * @return string
     */
    public function getBoylam()
    {
      return $this->Boylam;
    }

    /**
     * @param string $Boylam
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setBoylam($Boylam)
    {
      $this->Boylam = $Boylam;
      return $this;
    }

    /**
     * @return string
     */
    public function getBLink()
    {
      return $this->BLink;
    }

    /**
     * @param string $BLink
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setBLink($BLink)
    {
      $this->BLink = $BLink;
      return $this;
    }

    /**
     * @return string
     */
    public function getLinkUrl()
    {
      return $this->LinkUrl;
    }

    /**
     * @param string $LinkUrl
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setLinkUrl($LinkUrl)
    {
      $this->LinkUrl = $LinkUrl;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getIslemTarihi()
    {
      if ($this->IslemTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->IslemTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $IslemTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIslemTarihi(\DateTime $IslemTarihi)
    {
      $this->IslemTarihi = $IslemTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getReferansGrup()
    {
      return $this->ReferansGrup;
    }

    /**
     * @param string $ReferansGrup
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setReferansGrup($ReferansGrup)
    {
      $this->ReferansGrup = $ReferansGrup;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKapatilmaTarihi()
    {
      if ($this->KapatilmaTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KapatilmaTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KapatilmaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setKapatilmaTarihi(\DateTime $KapatilmaTarihi)
    {
      $this->KapatilmaTarihi = $KapatilmaTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getFaaliyetDurdurulmaTarihi()
    {
      if ($this->FaaliyetDurdurulmaTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->FaaliyetDurdurulmaTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $FaaliyetDurdurulmaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setFaaliyetDurdurulmaTarihi(\DateTime $FaaliyetDurdurulmaTarihi)
    {
      $this->FaaliyetDurdurulmaTarihi = $FaaliyetDurdurulmaTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getNobetBitSaati()
    {
      return $this->NobetBitSaati;
    }

    /**
     * @param string $NobetBitSaati
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setNobetBitSaati($NobetBitSaati)
    {
      $this->NobetBitSaati = $NobetBitSaati;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBasSaati()
    {
      return $this->EvrakKesimBasSaati;
    }

    /**
     * @param string $EvrakKesimBasSaati
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBasSaati($EvrakKesimBasSaati)
    {
      $this->EvrakKesimBasSaati = $EvrakKesimBasSaati;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBasSaatiDefault()
    {
      return $this->EvrakKesimBasSaatiDefault;
    }

    /**
     * @param string $EvrakKesimBasSaatiDefault
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBasSaatiDefault($EvrakKesimBasSaatiDefault)
    {
      $this->EvrakKesimBasSaatiDefault = $EvrakKesimBasSaatiDefault;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBitSaati()
    {
      return $this->EvrakKesimBitSaati;
    }

    /**
     * @param string $EvrakKesimBitSaati
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBitSaati($EvrakKesimBitSaati)
    {
      $this->EvrakKesimBitSaati = $EvrakKesimBitSaati;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBitSaatiDefault()
    {
      return $this->EvrakKesimBitSaatiDefault;
    }

    /**
     * @param string $EvrakKesimBitSaatiDefault
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBitSaatiDefault($EvrakKesimBitSaatiDefault)
    {
      $this->EvrakKesimBitSaatiDefault = $EvrakKesimBitSaatiDefault;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBasSaatiCts()
    {
      return $this->EvrakKesimBasSaatiCts;
    }

    /**
     * @param string $EvrakKesimBasSaatiCts
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBasSaatiCts($EvrakKesimBasSaatiCts)
    {
      $this->EvrakKesimBasSaatiCts = $EvrakKesimBasSaatiCts;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBasSaatiCtsDefault()
    {
      return $this->EvrakKesimBasSaatiCtsDefault;
    }

    /**
     * @param string $EvrakKesimBasSaatiCtsDefault
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBasSaatiCtsDefault($EvrakKesimBasSaatiCtsDefault)
    {
      $this->EvrakKesimBasSaatiCtsDefault = $EvrakKesimBasSaatiCtsDefault;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBitSaatiCts()
    {
      return $this->EvrakKesimBitSaatiCts;
    }

    /**
     * @param string $EvrakKesimBitSaatiCts
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBitSaatiCts($EvrakKesimBitSaatiCts)
    {
      $this->EvrakKesimBitSaatiCts = $EvrakKesimBitSaatiCts;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBitSaatiCtsDefault()
    {
      return $this->EvrakKesimBitSaatiCtsDefault;
    }

    /**
     * @param string $EvrakKesimBitSaatiCtsDefault
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBitSaatiCtsDefault($EvrakKesimBitSaatiCtsDefault)
    {
      $this->EvrakKesimBitSaatiCtsDefault = $EvrakKesimBitSaatiCtsDefault;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBasSaatiPzr()
    {
      return $this->EvrakKesimBasSaatiPzr;
    }

    /**
     * @param string $EvrakKesimBasSaatiPzr
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBasSaatiPzr($EvrakKesimBasSaatiPzr)
    {
      $this->EvrakKesimBasSaatiPzr = $EvrakKesimBasSaatiPzr;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBasSaatiPzrDefault()
    {
      return $this->EvrakKesimBasSaatiPzrDefault;
    }

    /**
     * @param string $EvrakKesimBasSaatiPzrDefault
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBasSaatiPzrDefault($EvrakKesimBasSaatiPzrDefault)
    {
      $this->EvrakKesimBasSaatiPzrDefault = $EvrakKesimBasSaatiPzrDefault;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBitSaatiPzr()
    {
      return $this->EvrakKesimBitSaatiPzr;
    }

    /**
     * @param string $EvrakKesimBitSaatiPzr
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBitSaatiPzr($EvrakKesimBitSaatiPzr)
    {
      $this->EvrakKesimBitSaatiPzr = $EvrakKesimBitSaatiPzr;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakKesimBitSaatiPzrDefault()
    {
      return $this->EvrakKesimBitSaatiPzrDefault;
    }

    /**
     * @param string $EvrakKesimBitSaatiPzrDefault
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEvrakKesimBitSaatiPzrDefault($EvrakKesimBitSaatiPzrDefault)
    {
      $this->EvrakKesimBitSaatiPzrDefault = $EvrakKesimBitSaatiPzrDefault;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSaatKontrolAcik()
    {
      return $this->IsSaatKontrolAcik;
    }

    /**
     * @param boolean $IsSaatKontrolAcik
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setIsSaatKontrolAcik($IsSaatKontrolAcik)
    {
      $this->IsSaatKontrolAcik = $IsSaatKontrolAcik;
      return $this;
    }

    /**
     * @return ArrayOfKSubeBiyografisi
     */
    public function getKSubeBiyografileri()
    {
      return $this->KSubeBiyografileri;
    }

    /**
     * @param ArrayOfKSubeBiyografisi $KSubeBiyografileri
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setKSubeBiyografileri($KSubeBiyografileri)
    {
      $this->KSubeBiyografileri = $KSubeBiyografileri;
      return $this;
    }

    /**
     * @return string
     */
    public function getGrupNo()
    {
      return $this->GrupNo;
    }

    /**
     * @param string $GrupNo
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setGrupNo($GrupNo)
    {
      $this->GrupNo = $GrupNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getMikroKontrol()
    {
      return $this->MikroKontrol;
    }

    /**
     * @param string $MikroKontrol
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setMikroKontrol($MikroKontrol)
    {
      $this->MikroKontrol = $MikroKontrol;
      return $this;
    }

    /**
     * @return UpdateEdilecekAlan
     */
    public function getUpdateEdilecekAlan()
    {
      return $this->UpdateEdilecekAlan;
    }

    /**
     * @param UpdateEdilecekAlan $UpdateEdilecekAlan
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setUpdateEdilecekAlan($UpdateEdilecekAlan)
    {
      $this->UpdateEdilecekAlan = $UpdateEdilecekAlan;
      return $this;
    }

    /**
     * @return int
     */
    public function getCikisKota()
    {
      return $this->CikisKota;
    }

    /**
     * @param int $CikisKota
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setCikisKota($CikisKota)
    {
      $this->CikisKota = $CikisKota;
      return $this;
    }

    /**
     * @return int
     */
    public function getVarisKota()
    {
      return $this->VarisKota;
    }

    /**
     * @param int $VarisKota
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setVarisKota($VarisKota)
    {
      $this->VarisKota = $VarisKota;
      return $this;
    }

    /**
     * @return int
     */
    public function getDesiKota()
    {
      return $this->DesiKota;
    }

    /**
     * @param int $DesiKota
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setDesiKota($DesiKota)
    {
      $this->DesiKota = $DesiKota;
      return $this;
    }

    /**
     * @return int
     */
    public function getKgKota()
    {
      return $this->KgKota;
    }

    /**
     * @param int $KgKota
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setKgKota($KgKota)
    {
      $this->KgKota = $KgKota;
      return $this;
    }

    /**
     * @return string
     */
    public function getEtiketAdi()
    {
      return $this->EtiketAdi;
    }

    /**
     * @param string $EtiketAdi
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setEtiketAdi($EtiketAdi)
    {
      $this->EtiketAdi = $EtiketAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getLogoOrgBirimCode()
    {
      return $this->LogoOrgBirimCode;
    }

    /**
     * @param string $LogoOrgBirimCode
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setLogoOrgBirimCode($LogoOrgBirimCode)
    {
      $this->LogoOrgBirimCode = $LogoOrgBirimCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getHumanistDepartmanCode()
    {
      return $this->HumanistDepartmanCode;
    }

    /**
     * @param string $HumanistDepartmanCode
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setHumanistDepartmanCode($HumanistDepartmanCode)
    {
      $this->HumanistDepartmanCode = $HumanistDepartmanCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getSubeTipleri()
    {
      return $this->SubeTipleri;
    }

    /**
     * @param string $SubeTipleri
     * @return \FurkanMeclis\SuratKargo\Data\KSube
     */
    public function setSubeTipleri($SubeTipleri)
    {
      $this->SubeTipleri = $SubeTipleri;
      return $this;
    }

}
