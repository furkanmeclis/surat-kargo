<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class KPersonelBase extends Entity
{

    /**
     * @var string $SicilNo
     */
    protected $SicilNo = null;

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var string $Soyad
     */
    protected $Soyad = null;

    /**
     * @var KSubePointer $IsYeri
     */
    protected $IsYeri = null;

    /**
     * @var string $Departmani
     */
    protected $Departmani = null;

    /**
     * @var string $Gorevi
     */
    protected $Gorevi = null;

    /**
     * @var string $Grubu
     */
    protected $Grubu = null;

    /**
     * @var \DateTime $GrubaGirisTarihi
     */
    protected $GrubaGirisTarihi = null;

    /**
     * @var \DateTime $PersonelinKidemi
     */
    protected $PersonelinKidemi = null;

    /**
     * @var string $CocukSayisi
     */
    protected $CocukSayisi = null;

    /**
     * @var string $MedeniDurum
     */
    protected $MedeniDurum = null;

    /**
     * @var string $OgrenimDurumu
     */
    protected $OgrenimDurumu = null;

    /**
     * @var string $AskerlikDurumu
     */
    protected $AskerlikDurumu = null;

    /**
     * @var string $CepTelefonu
     */
    protected $CepTelefonu = null;

    /**
     * @var string $EvTelefonu
     */
    protected $EvTelefonu = null;

    /**
     * @var int $TCKimlikNo
     */
    protected $TCKimlikNo = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var KVardiyaPointer $Vardiya
     */
    protected $Vardiya = null;

    /**
     * @var KPersonelGirisCikisEnum $SonHareketTip
     */
    protected $SonHareketTip = null;

    /**
     * @var \DateTime $SonHareketTarihi
     */
    protected $SonHareketTarihi = null;

    /**
     * @var KSubePointer $SonSube
     */
    protected $SonSube = null;

    /**
     * @var \DateTime $IzinHakEdisTarihi
     */
    protected $IzinHakEdisTarihi = null;

    /**
     * @var string $HakEttigiGunSayisi
     */
    protected $HakEttigiGunSayisi = null;

    /**
     * @var string $KullanilanGunSayisi
     */
    protected $KullanilanGunSayisi = null;

    /**
     * @var string $KalanGunSayisi
     */
    protected $KalanGunSayisi = null;

    /**
     * @var string $tempYazi
     */
    protected $tempYazi = null;

    /**
     * @var \DateTime $tempTarih
     */
    protected $tempTarih = null;

    /**
     * @var string $tempRakam1
     */
    protected $tempRakam1 = null;

    /**
     * @var string $tempRakam2
     */
    protected $tempRakam2 = null;

    /**
     * @var string $KuryeSifre
     */
    protected $KuryeSifre = null;

    /**
     * @var string $AdiSoyadi
     */
    protected $AdiSoyadi = null;

    /**
     * @var KElemanDurum $GorevDurum
     */
    protected $GorevDurum = null;

    /**
     * @var int $SP_KullaniciObjId
     */
    protected $SP_KullaniciObjId = null;

    /**
     * @var string $alan1
     */
    protected $alan1 = null;

    /**
     * @var string $alan2
     */
    protected $alan2 = null;

    /**
     * @var string $alan3
     */
    protected $alan3 = null;

    /**
     * @var string $alan4
     */
    protected $alan4 = null;

    /**
     * @var string $alan5
     */
    protected $alan5 = null;

    /**
     * @var string $Adres
     */
    protected $Adres = null;

    /**
     * @var \DateTime $DogumTarihi
     */
    protected $DogumTarihi = null;

    /**
     * @var \DateTime $EvlilikTarihi
     */
    protected $EvlilikTarihi = null;

    /**
     * @var \DateTime $SskTarihi
     */
    protected $SskTarihi = null;

    /**
     * @var string $Username
     */
    protected $Username = null;

    /**
     * @var string $Password
     */
    protected $Password = null;

    /**
     * @var string $MacAddress
     */
    protected $MacAddress = null;

    /**
     * @var \DateTime $SonIslemZamani
     */
    protected $SonIslemZamani = null;

    /**
     * @var KPersonelTicariPointer $PersonelTicari
     */
    protected $PersonelTicari = null;

    /**
     * @var \DateTime $PasifEdilecekTarih
     */
    protected $PasifEdilecekTarih = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $GrubaGirisTarihi
     * @param \DateTime $PersonelinKidemi
     * @param int $TCKimlikNo
     * @param KPersonelGirisCikisEnum $SonHareketTip
     * @param \DateTime $SonHareketTarihi
     * @param \DateTime $IzinHakEdisTarihi
     * @param \DateTime $tempTarih
     * @param KElemanDurum $GorevDurum
     * @param int $SP_KullaniciObjId
     * @param \DateTime $DogumTarihi
     * @param \DateTime $EvlilikTarihi
     * @param \DateTime $SskTarihi
     * @param \DateTime $SonIslemZamani
     * @param \DateTime $PasifEdilecekTarih
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $GrubaGirisTarihi, \DateTime $PersonelinKidemi, $TCKimlikNo, $SonHareketTip, \DateTime $SonHareketTarihi, \DateTime $IzinHakEdisTarihi, \DateTime $tempTarih, $GorevDurum, $SP_KullaniciObjId, \DateTime $DogumTarihi, \DateTime $EvlilikTarihi, \DateTime $SskTarihi, \DateTime $SonIslemZamani, \DateTime $PasifEdilecekTarih)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->GrubaGirisTarihi = $GrubaGirisTarihi->format(\DateTime::ATOM);
      $this->PersonelinKidemi = $PersonelinKidemi->format(\DateTime::ATOM);
      $this->TCKimlikNo = $TCKimlikNo;
      $this->SonHareketTip = $SonHareketTip;
      $this->SonHareketTarihi = $SonHareketTarihi->format(\DateTime::ATOM);
      $this->IzinHakEdisTarihi = $IzinHakEdisTarihi->format(\DateTime::ATOM);
      $this->tempTarih = $tempTarih->format(\DateTime::ATOM);
      $this->GorevDurum = $GorevDurum;
      $this->SP_KullaniciObjId = $SP_KullaniciObjId;
      $this->DogumTarihi = $DogumTarihi->format(\DateTime::ATOM);
      $this->EvlilikTarihi = $EvlilikTarihi->format(\DateTime::ATOM);
      $this->SskTarihi = $SskTarihi->format(\DateTime::ATOM);
      $this->SonIslemZamani = $SonIslemZamani->format(\DateTime::ATOM);
      $this->PasifEdilecekTarih = $PasifEdilecekTarih->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getSicilNo()
    {
      return $this->SicilNo;
    }

    /**
     * @param string $SicilNo
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSicilNo($SicilNo)
    {
      $this->SicilNo = $SicilNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getAd()
    {
      return $this->Ad;
    }

    /**
     * @param string $Ad
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
      return $this;
    }

    /**
     * @return string
     */
    public function getSoyad()
    {
      return $this->Soyad;
    }

    /**
     * @param string $Soyad
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSoyad($Soyad)
    {
      $this->Soyad = $Soyad;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getIsYeri()
    {
      return $this->IsYeri;
    }

    /**
     * @param KSubePointer $IsYeri
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setIsYeri($IsYeri)
    {
      $this->IsYeri = $IsYeri;
      return $this;
    }

    /**
     * @return string
     */
    public function getDepartmani()
    {
      return $this->Departmani;
    }

    /**
     * @param string $Departmani
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setDepartmani($Departmani)
    {
      $this->Departmani = $Departmani;
      return $this;
    }

    /**
     * @return string
     */
    public function getGorevi()
    {
      return $this->Gorevi;
    }

    /**
     * @param string $Gorevi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setGorevi($Gorevi)
    {
      $this->Gorevi = $Gorevi;
      return $this;
    }

    /**
     * @return string
     */
    public function getGrubu()
    {
      return $this->Grubu;
    }

    /**
     * @param string $Grubu
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setGrubu($Grubu)
    {
      $this->Grubu = $Grubu;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGrubaGirisTarihi()
    {
      if ($this->GrubaGirisTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GrubaGirisTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GrubaGirisTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setGrubaGirisTarihi(\DateTime $GrubaGirisTarihi)
    {
      $this->GrubaGirisTarihi = $GrubaGirisTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPersonelinKidemi()
    {
      if ($this->PersonelinKidemi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PersonelinKidemi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PersonelinKidemi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setPersonelinKidemi(\DateTime $PersonelinKidemi)
    {
      $this->PersonelinKidemi = $PersonelinKidemi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getCocukSayisi()
    {
      return $this->CocukSayisi;
    }

    /**
     * @param string $CocukSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setCocukSayisi($CocukSayisi)
    {
      $this->CocukSayisi = $CocukSayisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMedeniDurum()
    {
      return $this->MedeniDurum;
    }

    /**
     * @param string $MedeniDurum
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setMedeniDurum($MedeniDurum)
    {
      $this->MedeniDurum = $MedeniDurum;
      return $this;
    }

    /**
     * @return string
     */
    public function getOgrenimDurumu()
    {
      return $this->OgrenimDurumu;
    }

    /**
     * @param string $OgrenimDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setOgrenimDurumu($OgrenimDurumu)
    {
      $this->OgrenimDurumu = $OgrenimDurumu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAskerlikDurumu()
    {
      return $this->AskerlikDurumu;
    }

    /**
     * @param string $AskerlikDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAskerlikDurumu($AskerlikDurumu)
    {
      $this->AskerlikDurumu = $AskerlikDurumu;
      return $this;
    }

    /**
     * @return string
     */
    public function getCepTelefonu()
    {
      return $this->CepTelefonu;
    }

    /**
     * @param string $CepTelefonu
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setCepTelefonu($CepTelefonu)
    {
      $this->CepTelefonu = $CepTelefonu;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvTelefonu()
    {
      return $this->EvTelefonu;
    }

    /**
     * @param string $EvTelefonu
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setEvTelefonu($EvTelefonu)
    {
      $this->EvTelefonu = $EvTelefonu;
      return $this;
    }

    /**
     * @return int
     */
    public function getTCKimlikNo()
    {
      return $this->TCKimlikNo;
    }

    /**
     * @param int $TCKimlikNo
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setTCKimlikNo($TCKimlikNo)
    {
      $this->TCKimlikNo = $TCKimlikNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

    /**
     * @return KVardiyaPointer
     */
    public function getVardiya()
    {
      return $this->Vardiya;
    }

    /**
     * @param KVardiyaPointer $Vardiya
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setVardiya($Vardiya)
    {
      $this->Vardiya = $Vardiya;
      return $this;
    }

    /**
     * @return KPersonelGirisCikisEnum
     */
    public function getSonHareketTip()
    {
      return $this->SonHareketTip;
    }

    /**
     * @param KPersonelGirisCikisEnum $SonHareketTip
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSonHareketTip($SonHareketTip)
    {
      $this->SonHareketTip = $SonHareketTip;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSonHareketTarihi()
    {
      if ($this->SonHareketTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SonHareketTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SonHareketTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSonHareketTarihi(\DateTime $SonHareketTarihi)
    {
      $this->SonHareketTarihi = $SonHareketTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSonSube()
    {
      return $this->SonSube;
    }

    /**
     * @param KSubePointer $SonSube
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSonSube($SonSube)
    {
      $this->SonSube = $SonSube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getIzinHakEdisTarihi()
    {
      if ($this->IzinHakEdisTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->IzinHakEdisTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $IzinHakEdisTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setIzinHakEdisTarihi(\DateTime $IzinHakEdisTarihi)
    {
      $this->IzinHakEdisTarihi = $IzinHakEdisTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getHakEttigiGunSayisi()
    {
      return $this->HakEttigiGunSayisi;
    }

    /**
     * @param string $HakEttigiGunSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setHakEttigiGunSayisi($HakEttigiGunSayisi)
    {
      $this->HakEttigiGunSayisi = $HakEttigiGunSayisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKullanilanGunSayisi()
    {
      return $this->KullanilanGunSayisi;
    }

    /**
     * @param string $KullanilanGunSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setKullanilanGunSayisi($KullanilanGunSayisi)
    {
      $this->KullanilanGunSayisi = $KullanilanGunSayisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKalanGunSayisi()
    {
      return $this->KalanGunSayisi;
    }

    /**
     * @param string $KalanGunSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setKalanGunSayisi($KalanGunSayisi)
    {
      $this->KalanGunSayisi = $KalanGunSayisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTempYazi()
    {
      return $this->tempYazi;
    }

    /**
     * @param string $tempYazi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setTempYazi($tempYazi)
    {
      $this->tempYazi = $tempYazi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTempTarih()
    {
      if ($this->tempTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->tempTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $tempTarih
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setTempTarih(\DateTime $tempTarih)
    {
      $this->tempTarih = $tempTarih->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getTempRakam1()
    {
      return $this->tempRakam1;
    }

    /**
     * @param string $tempRakam1
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setTempRakam1($tempRakam1)
    {
      $this->tempRakam1 = $tempRakam1;
      return $this;
    }

    /**
     * @return string
     */
    public function getTempRakam2()
    {
      return $this->tempRakam2;
    }

    /**
     * @param string $tempRakam2
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setTempRakam2($tempRakam2)
    {
      $this->tempRakam2 = $tempRakam2;
      return $this;
    }

    /**
     * @return string
     */
    public function getKuryeSifre()
    {
      return $this->KuryeSifre;
    }

    /**
     * @param string $KuryeSifre
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setKuryeSifre($KuryeSifre)
    {
      $this->KuryeSifre = $KuryeSifre;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdiSoyadi()
    {
      return $this->AdiSoyadi;
    }

    /**
     * @param string $AdiSoyadi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAdiSoyadi($AdiSoyadi)
    {
      $this->AdiSoyadi = $AdiSoyadi;
      return $this;
    }

    /**
     * @return KElemanDurum
     */
    public function getGorevDurum()
    {
      return $this->GorevDurum;
    }

    /**
     * @param KElemanDurum $GorevDurum
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setGorevDurum($GorevDurum)
    {
      $this->GorevDurum = $GorevDurum;
      return $this;
    }

    /**
     * @return int
     */
    public function getSP_KullaniciObjId()
    {
      return $this->SP_KullaniciObjId;
    }

    /**
     * @param int $SP_KullaniciObjId
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSP_KullaniciObjId($SP_KullaniciObjId)
    {
      $this->SP_KullaniciObjId = $SP_KullaniciObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getAlan1()
    {
      return $this->alan1;
    }

    /**
     * @param string $alan1
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAlan1($alan1)
    {
      $this->alan1 = $alan1;
      return $this;
    }

    /**
     * @return string
     */
    public function getAlan2()
    {
      return $this->alan2;
    }

    /**
     * @param string $alan2
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAlan2($alan2)
    {
      $this->alan2 = $alan2;
      return $this;
    }

    /**
     * @return string
     */
    public function getAlan3()
    {
      return $this->alan3;
    }

    /**
     * @param string $alan3
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAlan3($alan3)
    {
      $this->alan3 = $alan3;
      return $this;
    }

    /**
     * @return string
     */
    public function getAlan4()
    {
      return $this->alan4;
    }

    /**
     * @param string $alan4
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAlan4($alan4)
    {
      $this->alan4 = $alan4;
      return $this;
    }

    /**
     * @return string
     */
    public function getAlan5()
    {
      return $this->alan5;
    }

    /**
     * @param string $alan5
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAlan5($alan5)
    {
      $this->alan5 = $alan5;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdres()
    {
      return $this->Adres;
    }

    /**
     * @param string $Adres
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setAdres($Adres)
    {
      $this->Adres = $Adres;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getDogumTarihi()
    {
      if ($this->DogumTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->DogumTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $DogumTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setDogumTarihi(\DateTime $DogumTarihi)
    {
      $this->DogumTarihi = $DogumTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEvlilikTarihi()
    {
      if ($this->EvlilikTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EvlilikTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EvlilikTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setEvlilikTarihi(\DateTime $EvlilikTarihi)
    {
      $this->EvlilikTarihi = $EvlilikTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSskTarihi()
    {
      if ($this->SskTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SskTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SskTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSskTarihi(\DateTime $SskTarihi)
    {
      $this->SskTarihi = $SskTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getUsername()
    {
      return $this->Username;
    }

    /**
     * @param string $Username
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setUsername($Username)
    {
      $this->Username = $Username;
      return $this;
    }

    /**
     * @return string
     */
    public function getPassword()
    {
      return $this->Password;
    }

    /**
     * @param string $Password
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setPassword($Password)
    {
      $this->Password = $Password;
      return $this;
    }

    /**
     * @return string
     */
    public function getMacAddress()
    {
      return $this->MacAddress;
    }

    /**
     * @param string $MacAddress
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setMacAddress($MacAddress)
    {
      $this->MacAddress = $MacAddress;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSonIslemZamani()
    {
      if ($this->SonIslemZamani == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SonIslemZamani);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SonIslemZamani
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setSonIslemZamani(\DateTime $SonIslemZamani)
    {
      $this->SonIslemZamani = $SonIslemZamani->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KPersonelTicariPointer
     */
    public function getPersonelTicari()
    {
      return $this->PersonelTicari;
    }

    /**
     * @param KPersonelTicariPointer $PersonelTicari
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setPersonelTicari($PersonelTicari)
    {
      $this->PersonelTicari = $PersonelTicari;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPasifEdilecekTarih()
    {
      if ($this->PasifEdilecekTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PasifEdilecekTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PasifEdilecekTarih
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelBase
     */
    public function setPasifEdilecekTarih(\DateTime $PasifEdilecekTarih)
    {
      $this->PasifEdilecekTarih = $PasifEdilecekTarih->format(\DateTime::ATOM);
      return $this;
    }

}
