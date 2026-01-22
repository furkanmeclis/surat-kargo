<?php

namespace FurkanMeclis\SuratKargo\Data;

class KInterland extends Entity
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
     * @var InterlandTip $InterlandTipi
     */
    protected $InterlandTipi = null;

    /**
     * @var boolean $IsUlkeKoduChangedOutOfConstructor
     */
    protected $IsUlkeKoduChangedOutOfConstructor = null;

    /**
     * @var string $UlkeAdi
     */
    protected $UlkeAdi = null;

    /**
     * @var boolean $IsBolgeKoduChangedOutOfConstructor
     */
    protected $IsBolgeKoduChangedOutOfConstructor = null;

    /**
     * @var string $UlkeBolgeAdi
     */
    protected $UlkeBolgeAdi = null;

    /**
     * @var int $IlKodu
     */
    protected $IlKodu = null;

    /**
     * @var string $IlAdi
     */
    protected $IlAdi = null;

    /**
     * @var int $IlceKodu
     */
    protected $IlceKodu = null;

    /**
     * @var string $IlceAdi
     */
    protected $IlceAdi = null;

    /**
     * @var int $SemtBucakKodu
     */
    protected $SemtBucakKodu = null;

    /**
     * @var string $SemtBucakAdi
     */
    protected $SemtBucakAdi = null;

    /**
     * @var int $MahalleKoyKodu
     */
    protected $MahalleKoyKodu = null;

    /**
     * @var string $MahalleKoyAdi
     */
    protected $MahalleKoyAdi = null;

    /**
     * @var int $CaddeSokakSiteKodu
     */
    protected $CaddeSokakSiteKodu = null;

    /**
     * @var string $CaddeSokakSiteAdi
     */
    protected $CaddeSokakSiteAdi = null;

    /**
     * @var string $TekCaddeSokakBaslangicNo
     */
    protected $TekCaddeSokakBaslangicNo = null;

    /**
     * @var string $TekCaddeSokakBitisNo
     */
    protected $TekCaddeSokakBitisNo = null;

    /**
     * @var string $CiftCaddeSokakBaslangicNo
     */
    protected $CiftCaddeSokakBaslangicNo = null;

    /**
     * @var string $CiftCaddeSokakBitisNo
     */
    protected $CiftCaddeSokakBitisNo = null;

    /**
     * @var int $IlceKayitNo
     */
    protected $IlceKayitNo = null;

    /**
     * @var int $MahalleKodu
     */
    protected $MahalleKodu = null;

    /**
     * @var int $CSBMKodu
     */
    protected $CSBMKodu = null;

    /**
     * @var string $MahalleAdi
     */
    protected $MahalleAdi = null;

    /**
     * @var string $DagitimGunleri
     */
    protected $DagitimGunleri = null;

    /**
     * @var int $NoktaKodu
     */
    protected $NoktaKodu = null;

    /**
     * @var string $NoktaAdi
     */
    protected $NoktaAdi = null;

    /**
     * @var int $KapiNo
     */
    protected $KapiNo = null;

    /**
     * @var string $TelefonKodu
     */
    protected $TelefonKodu = null;

    /**
     * @var string $PostaKodu
     */
    protected $PostaKodu = null;

    /**
     * @var boolean $IsUcretAlinmasin
     */
    protected $IsUcretAlinmasin = null;

    /**
     * @var boolean $IsKullanilmasin
     */
    protected $IsKullanilmasin = null;

    /**
     * @var int $UlkeKodu
     */
    protected $UlkeKodu = null;

    /**
     * @var int $UlkeBolgeKodu
     */
    protected $UlkeBolgeKodu = null;

    /**
     * @var string $InterlandTipleri
     */
    protected $InterlandTipleri = null;

    /**
     * @var string $KisaKodu
     */
    protected $KisaKodu = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param InterlandTip $InterlandTipi
     * @param boolean $IsUlkeKoduChangedOutOfConstructor
     * @param boolean $IsBolgeKoduChangedOutOfConstructor
     * @param int $IlKodu
     * @param int $IlceKodu
     * @param int $SemtBucakKodu
     * @param int $MahalleKoyKodu
     * @param int $CaddeSokakSiteKodu
     * @param int $IlceKayitNo
     * @param int $MahalleKodu
     * @param int $CSBMKodu
     * @param int $NoktaKodu
     * @param int $KapiNo
     * @param boolean $IsUcretAlinmasin
     * @param boolean $IsKullanilmasin
     * @param int $UlkeKodu
     * @param int $UlkeBolgeKodu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $InterlandTipi, $IsUlkeKoduChangedOutOfConstructor, $IsBolgeKoduChangedOutOfConstructor, $IlKodu, $IlceKodu, $SemtBucakKodu, $MahalleKoyKodu, $CaddeSokakSiteKodu, $IlceKayitNo, $MahalleKodu, $CSBMKodu, $NoktaKodu, $KapiNo, $IsUcretAlinmasin, $IsKullanilmasin, $UlkeKodu, $UlkeBolgeKodu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->InterlandTipi = $InterlandTipi;
      $this->IsUlkeKoduChangedOutOfConstructor = $IsUlkeKoduChangedOutOfConstructor;
      $this->IsBolgeKoduChangedOutOfConstructor = $IsBolgeKoduChangedOutOfConstructor;
      $this->IlKodu = $IlKodu;
      $this->IlceKodu = $IlceKodu;
      $this->SemtBucakKodu = $SemtBucakKodu;
      $this->MahalleKoyKodu = $MahalleKoyKodu;
      $this->CaddeSokakSiteKodu = $CaddeSokakSiteKodu;
      $this->IlceKayitNo = $IlceKayitNo;
      $this->MahalleKodu = $MahalleKodu;
      $this->CSBMKodu = $CSBMKodu;
      $this->NoktaKodu = $NoktaKodu;
      $this->KapiNo = $KapiNo;
      $this->IsUcretAlinmasin = $IsUcretAlinmasin;
      $this->IsKullanilmasin = $IsKullanilmasin;
      $this->UlkeKodu = $UlkeKodu;
      $this->UlkeBolgeKodu = $UlkeBolgeKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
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
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return InterlandTip
     */
    public function getInterlandTipi()
    {
      return $this->InterlandTipi;
    }

    /**
     * @param InterlandTip $InterlandTipi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setInterlandTipi($InterlandTipi)
    {
      $this->InterlandTipi = $InterlandTipi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUlkeKoduChangedOutOfConstructor()
    {
      return $this->IsUlkeKoduChangedOutOfConstructor;
    }

    /**
     * @param boolean $IsUlkeKoduChangedOutOfConstructor
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIsUlkeKoduChangedOutOfConstructor($IsUlkeKoduChangedOutOfConstructor)
    {
      $this->IsUlkeKoduChangedOutOfConstructor = $IsUlkeKoduChangedOutOfConstructor;
      return $this;
    }

    /**
     * @return string
     */
    public function getUlkeAdi()
    {
      return $this->UlkeAdi;
    }

    /**
     * @param string $UlkeAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setUlkeAdi($UlkeAdi)
    {
      $this->UlkeAdi = $UlkeAdi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsBolgeKoduChangedOutOfConstructor()
    {
      return $this->IsBolgeKoduChangedOutOfConstructor;
    }

    /**
     * @param boolean $IsBolgeKoduChangedOutOfConstructor
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIsBolgeKoduChangedOutOfConstructor($IsBolgeKoduChangedOutOfConstructor)
    {
      $this->IsBolgeKoduChangedOutOfConstructor = $IsBolgeKoduChangedOutOfConstructor;
      return $this;
    }

    /**
     * @return string
     */
    public function getUlkeBolgeAdi()
    {
      return $this->UlkeBolgeAdi;
    }

    /**
     * @param string $UlkeBolgeAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setUlkeBolgeAdi($UlkeBolgeAdi)
    {
      $this->UlkeBolgeAdi = $UlkeBolgeAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getIlKodu()
    {
      return $this->IlKodu;
    }

    /**
     * @param int $IlKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIlKodu($IlKodu)
    {
      $this->IlKodu = $IlKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlAdi()
    {
      return $this->IlAdi;
    }

    /**
     * @param string $IlAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIlAdi($IlAdi)
    {
      $this->IlAdi = $IlAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getIlceKodu()
    {
      return $this->IlceKodu;
    }

    /**
     * @param int $IlceKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIlceKodu($IlceKodu)
    {
      $this->IlceKodu = $IlceKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlceAdi()
    {
      return $this->IlceAdi;
    }

    /**
     * @param string $IlceAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIlceAdi($IlceAdi)
    {
      $this->IlceAdi = $IlceAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getSemtBucakKodu()
    {
      return $this->SemtBucakKodu;
    }

    /**
     * @param int $SemtBucakKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setSemtBucakKodu($SemtBucakKodu)
    {
      $this->SemtBucakKodu = $SemtBucakKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSemtBucakAdi()
    {
      return $this->SemtBucakAdi;
    }

    /**
     * @param string $SemtBucakAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setSemtBucakAdi($SemtBucakAdi)
    {
      $this->SemtBucakAdi = $SemtBucakAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getMahalleKoyKodu()
    {
      return $this->MahalleKoyKodu;
    }

    /**
     * @param int $MahalleKoyKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setMahalleKoyKodu($MahalleKoyKodu)
    {
      $this->MahalleKoyKodu = $MahalleKoyKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getMahalleKoyAdi()
    {
      return $this->MahalleKoyAdi;
    }

    /**
     * @param string $MahalleKoyAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setMahalleKoyAdi($MahalleKoyAdi)
    {
      $this->MahalleKoyAdi = $MahalleKoyAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getCaddeSokakSiteKodu()
    {
      return $this->CaddeSokakSiteKodu;
    }

    /**
     * @param int $CaddeSokakSiteKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setCaddeSokakSiteKodu($CaddeSokakSiteKodu)
    {
      $this->CaddeSokakSiteKodu = $CaddeSokakSiteKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getCaddeSokakSiteAdi()
    {
      return $this->CaddeSokakSiteAdi;
    }

    /**
     * @param string $CaddeSokakSiteAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setCaddeSokakSiteAdi($CaddeSokakSiteAdi)
    {
      $this->CaddeSokakSiteAdi = $CaddeSokakSiteAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTekCaddeSokakBaslangicNo()
    {
      return $this->TekCaddeSokakBaslangicNo;
    }

    /**
     * @param string $TekCaddeSokakBaslangicNo
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setTekCaddeSokakBaslangicNo($TekCaddeSokakBaslangicNo)
    {
      $this->TekCaddeSokakBaslangicNo = $TekCaddeSokakBaslangicNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTekCaddeSokakBitisNo()
    {
      return $this->TekCaddeSokakBitisNo;
    }

    /**
     * @param string $TekCaddeSokakBitisNo
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setTekCaddeSokakBitisNo($TekCaddeSokakBitisNo)
    {
      $this->TekCaddeSokakBitisNo = $TekCaddeSokakBitisNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getCiftCaddeSokakBaslangicNo()
    {
      return $this->CiftCaddeSokakBaslangicNo;
    }

    /**
     * @param string $CiftCaddeSokakBaslangicNo
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setCiftCaddeSokakBaslangicNo($CiftCaddeSokakBaslangicNo)
    {
      $this->CiftCaddeSokakBaslangicNo = $CiftCaddeSokakBaslangicNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getCiftCaddeSokakBitisNo()
    {
      return $this->CiftCaddeSokakBitisNo;
    }

    /**
     * @param string $CiftCaddeSokakBitisNo
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setCiftCaddeSokakBitisNo($CiftCaddeSokakBitisNo)
    {
      $this->CiftCaddeSokakBitisNo = $CiftCaddeSokakBitisNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getIlceKayitNo()
    {
      return $this->IlceKayitNo;
    }

    /**
     * @param int $IlceKayitNo
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIlceKayitNo($IlceKayitNo)
    {
      $this->IlceKayitNo = $IlceKayitNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getMahalleKodu()
    {
      return $this->MahalleKodu;
    }

    /**
     * @param int $MahalleKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setMahalleKodu($MahalleKodu)
    {
      $this->MahalleKodu = $MahalleKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getCSBMKodu()
    {
      return $this->CSBMKodu;
    }

    /**
     * @param int $CSBMKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setCSBMKodu($CSBMKodu)
    {
      $this->CSBMKodu = $CSBMKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getMahalleAdi()
    {
      return $this->MahalleAdi;
    }

    /**
     * @param string $MahalleAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setMahalleAdi($MahalleAdi)
    {
      $this->MahalleAdi = $MahalleAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getDagitimGunleri()
    {
      return $this->DagitimGunleri;
    }

    /**
     * @param string $DagitimGunleri
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setDagitimGunleri($DagitimGunleri)
    {
      $this->DagitimGunleri = $DagitimGunleri;
      return $this;
    }

    /**
     * @return int
     */
    public function getNoktaKodu()
    {
      return $this->NoktaKodu;
    }

    /**
     * @param int $NoktaKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setNoktaKodu($NoktaKodu)
    {
      $this->NoktaKodu = $NoktaKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getNoktaAdi()
    {
      return $this->NoktaAdi;
    }

    /**
     * @param string $NoktaAdi
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setNoktaAdi($NoktaAdi)
    {
      $this->NoktaAdi = $NoktaAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getKapiNo()
    {
      return $this->KapiNo;
    }

    /**
     * @param int $KapiNo
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setKapiNo($KapiNo)
    {
      $this->KapiNo = $KapiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonKodu()
    {
      return $this->TelefonKodu;
    }

    /**
     * @param string $TelefonKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setTelefonKodu($TelefonKodu)
    {
      $this->TelefonKodu = $TelefonKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setPostaKodu($PostaKodu)
    {
      $this->PostaKodu = $PostaKodu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsUcretAlinmasin()
    {
      return $this->IsUcretAlinmasin;
    }

    /**
     * @param boolean $IsUcretAlinmasin
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIsUcretAlinmasin($IsUcretAlinmasin)
    {
      $this->IsUcretAlinmasin = $IsUcretAlinmasin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKullanilmasin()
    {
      return $this->IsKullanilmasin;
    }

    /**
     * @param boolean $IsKullanilmasin
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setIsKullanilmasin($IsKullanilmasin)
    {
      $this->IsKullanilmasin = $IsKullanilmasin;
      return $this;
    }

    /**
     * @return int
     */
    public function getUlkeKodu()
    {
      return $this->UlkeKodu;
    }

    /**
     * @param int $UlkeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setUlkeKodu($UlkeKodu)
    {
      $this->UlkeKodu = $UlkeKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getUlkeBolgeKodu()
    {
      return $this->UlkeBolgeKodu;
    }

    /**
     * @param int $UlkeBolgeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setUlkeBolgeKodu($UlkeBolgeKodu)
    {
      $this->UlkeBolgeKodu = $UlkeBolgeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getInterlandTipleri()
    {
      return $this->InterlandTipleri;
    }

    /**
     * @param string $InterlandTipleri
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setInterlandTipleri($InterlandTipleri)
    {
      $this->InterlandTipleri = $InterlandTipleri;
      return $this;
    }

    /**
     * @return string
     */
    public function getKisaKodu()
    {
      return $this->KisaKodu;
    }

    /**
     * @param string $KisaKodu
     * @return \FurkanMeclis\SuratKargo\Data\KInterland
     */
    public function setKisaKodu($KisaKodu)
    {
      $this->KisaKodu = $KisaKodu;
      return $this;
    }

}
