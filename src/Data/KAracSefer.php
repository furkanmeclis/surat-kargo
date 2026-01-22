<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracSefer extends Entity
{

    /**
     * @var KAracKaraPointer $Arac
     */
    protected $Arac = null;

    /**
     * @var int $AracHat_ObjId
     */
    protected $AracHat_ObjId = null;

    /**
     * @var KSurucuPointer $Surucu
     */
    protected $Surucu = null;

    /**
     * @var KPersonelPointer $Eleman
     */
    protected $Eleman = null;

    /**
     * @var AracSeferTip $SeferTip
     */
    protected $SeferTip = null;

    /**
     * @var KHatPointer $Hat
     */
    protected $Hat = null;

    /**
     * @var KSeferDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var KSeferYonTip $YonTip
     */
    protected $YonTip = null;

    /**
     * @var string $IptalNeden
     */
    protected $IptalNeden = null;

    /**
     * @var KProjePointer $Proje
     */
    protected $Proje = null;

    /**
     * @var KSubePointer $SeferKalkisSube
     */
    protected $SeferKalkisSube = null;

    /**
     * @var \DateTime $SeferKalkisTar
     */
    protected $SeferKalkisTar = null;

    /**
     * @var float $SeferKalkisKm
     */
    protected $SeferKalkisKm = null;

    /**
     * @var KSubePointer $SeferVarisSube
     */
    protected $SeferVarisSube = null;

    /**
     * @var \DateTime $SeferVarisTar
     */
    protected $SeferVarisTar = null;

    /**
     * @var float $SeferVarisKm
     */
    protected $SeferVarisKm = null;

    /**
     * @var \DateTime $SeferBitisTar
     */
    protected $SeferBitisTar = null;

    /**
     * @var boolean $KesintiSebep1
     */
    protected $KesintiSebep1 = null;

    /**
     * @var boolean $KesintiSebep2
     */
    protected $KesintiSebep2 = null;

    /**
     * @var boolean $KesintiSebep3
     */
    protected $KesintiSebep3 = null;

    /**
     * @var boolean $KesintiSebep4
     */
    protected $KesintiSebep4 = null;

    /**
     * @var boolean $MazeretSebep1
     */
    protected $MazeretSebep1 = null;

    /**
     * @var boolean $MazeretSebep2
     */
    protected $MazeretSebep2 = null;

    /**
     * @var boolean $MazeretSebep3
     */
    protected $MazeretSebep3 = null;

    /**
     * @var boolean $MazeretSebep4
     */
    protected $MazeretSebep4 = null;

    /**
     * @var boolean $MazeretSebep5
     */
    protected $MazeretSebep5 = null;

    /**
     * @var boolean $MazeretSebep6
     */
    protected $MazeretSebep6 = null;

    /**
     * @var boolean $MazeretSebep7
     */
    protected $MazeretSebep7 = null;

    /**
     * @var boolean $MazeretSebep8
     */
    protected $MazeretSebep8 = null;

    /**
     * @var string $HakedisAciklama
     */
    protected $HakedisAciklama = null;

    /**
     * @var string $Mazeret
     */
    protected $Mazeret = null;

    /**
     * @var KAracMazeretDurum $MazeretDurum
     */
    protected $MazeretDurum = null;

    /**
     * @var KAracHakEdisDurum $HakedisDurum
     */
    protected $HakedisDurum = null;

    /**
     * @var KAracHakEdisKaynak $HakEdisKaynak
     */
    protected $HakEdisKaynak = null;

    /**
     * @var float $HakEdisKmBirimFiyat
     */
    protected $HakEdisKmBirimFiyat = null;

    /**
     * @var float $HakedisMesafe
     */
    protected $HakedisMesafe = null;

    /**
     * @var float $Kesinti
     */
    protected $Kesinti = null;

    /**
     * @var float $HakEdisSeferAyakTutar
     */
    protected $HakEdisSeferAyakTutar = null;

    /**
     * @var float $Hakedis
     */
    protected $Hakedis = null;

    /**
     * @var float $Masraf
     */
    protected $Masraf = null;

    /**
     * @var float $Kdv
     */
    protected $Kdv = null;

    /**
     * @var float $KdvDahil
     */
    protected $KdvDahil = null;

    /**
     * @var float $AracSozKmBirimFiyat
     */
    protected $AracSozKmBirimFiyat = null;

    /**
     * @var float $AracHatKmBirimFiyat
     */
    protected $AracHatKmBirimFiyat = null;

    /**
     * @var float $HatKmBirimFiyat
     */
    protected $HatKmBirimFiyat = null;

    /**
     * @var float $HatMesafe
     */
    protected $HatMesafe = null;

    /**
     * @var float $AracHatMesafe
     */
    protected $AracHatMesafe = null;

    /**
     * @var float $SeferAyakMesafe
     */
    protected $SeferAyakMesafe = null;

    /**
     * @var float $YapilanKm
     */
    protected $YapilanKm = null;

    /**
     * @var \DateTime $PlKalkisTar
     */
    protected $PlKalkisTar = null;

    /**
     * @var \DateTime $PlVarisTar
     */
    protected $PlVarisTar = null;

    /**
     * @var \DateTime $GrdenPlVarisTar
     */
    protected $GrdenPlVarisTar = null;

    /**
     * @var float $GrBekleme
     */
    protected $GrBekleme = null;

    /**
     * @var float $PlBekleme
     */
    protected $PlBekleme = null;

    /**
     * @var float $PlYolBekleme
     */
    protected $PlYolBekleme = null;

    /**
     * @var float $GrYolBekleme
     */
    protected $GrYolBekleme = null;

    /**
     * @var boolean $IsMobilDagitimSeferi
     */
    protected $IsMobilDagitimSeferi = null;

    /**
     * @var float $Arac_VerilenUcret
     */
    protected $Arac_VerilenUcret = null;

    /**
     * @var KBirimPointer $AracVerilenUcretBirim
     */
    protected $AracVerilenUcretBirim = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $AracHat_ObjId
     * @param AracSeferTip $SeferTip
     * @param KSeferDurum $Durum
     * @param KSeferYonTip $YonTip
     * @param \DateTime $SeferKalkisTar
     * @param float $SeferKalkisKm
     * @param \DateTime $SeferVarisTar
     * @param float $SeferVarisKm
     * @param \DateTime $SeferBitisTar
     * @param boolean $KesintiSebep1
     * @param boolean $KesintiSebep2
     * @param boolean $KesintiSebep3
     * @param boolean $KesintiSebep4
     * @param boolean $MazeretSebep1
     * @param boolean $MazeretSebep2
     * @param boolean $MazeretSebep3
     * @param boolean $MazeretSebep4
     * @param boolean $MazeretSebep5
     * @param boolean $MazeretSebep6
     * @param boolean $MazeretSebep7
     * @param boolean $MazeretSebep8
     * @param KAracMazeretDurum $MazeretDurum
     * @param KAracHakEdisDurum $HakedisDurum
     * @param KAracHakEdisKaynak $HakEdisKaynak
     * @param float $HakEdisKmBirimFiyat
     * @param float $HakedisMesafe
     * @param float $Kesinti
     * @param float $HakEdisSeferAyakTutar
     * @param float $Hakedis
     * @param float $Masraf
     * @param float $Kdv
     * @param float $KdvDahil
     * @param float $AracSozKmBirimFiyat
     * @param float $AracHatKmBirimFiyat
     * @param float $HatKmBirimFiyat
     * @param float $HatMesafe
     * @param float $AracHatMesafe
     * @param float $SeferAyakMesafe
     * @param float $YapilanKm
     * @param \DateTime $PlKalkisTar
     * @param \DateTime $PlVarisTar
     * @param \DateTime $GrdenPlVarisTar
     * @param float $GrBekleme
     * @param float $PlBekleme
     * @param float $PlYolBekleme
     * @param float $GrYolBekleme
     * @param boolean $IsMobilDagitimSeferi
     * @param float $Arac_VerilenUcret
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $AracHat_ObjId, $SeferTip, $Durum, $YonTip, \DateTime $SeferKalkisTar, $SeferKalkisKm, \DateTime $SeferVarisTar, $SeferVarisKm, \DateTime $SeferBitisTar, $KesintiSebep1, $KesintiSebep2, $KesintiSebep3, $KesintiSebep4, $MazeretSebep1, $MazeretSebep2, $MazeretSebep3, $MazeretSebep4, $MazeretSebep5, $MazeretSebep6, $MazeretSebep7, $MazeretSebep8, $MazeretDurum, $HakedisDurum, $HakEdisKaynak, $HakEdisKmBirimFiyat, $HakedisMesafe, $Kesinti, $HakEdisSeferAyakTutar, $Hakedis, $Masraf, $Kdv, $KdvDahil, $AracSozKmBirimFiyat, $AracHatKmBirimFiyat, $HatKmBirimFiyat, $HatMesafe, $AracHatMesafe, $SeferAyakMesafe, $YapilanKm, \DateTime $PlKalkisTar, \DateTime $PlVarisTar, \DateTime $GrdenPlVarisTar, $GrBekleme, $PlBekleme, $PlYolBekleme, $GrYolBekleme, $IsMobilDagitimSeferi, $Arac_VerilenUcret)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->AracHat_ObjId = $AracHat_ObjId;
      $this->SeferTip = $SeferTip;
      $this->Durum = $Durum;
      $this->YonTip = $YonTip;
      $this->SeferKalkisTar = $SeferKalkisTar->format(\DateTime::ATOM);
      $this->SeferKalkisKm = $SeferKalkisKm;
      $this->SeferVarisTar = $SeferVarisTar->format(\DateTime::ATOM);
      $this->SeferVarisKm = $SeferVarisKm;
      $this->SeferBitisTar = $SeferBitisTar->format(\DateTime::ATOM);
      $this->KesintiSebep1 = $KesintiSebep1;
      $this->KesintiSebep2 = $KesintiSebep2;
      $this->KesintiSebep3 = $KesintiSebep3;
      $this->KesintiSebep4 = $KesintiSebep4;
      $this->MazeretSebep1 = $MazeretSebep1;
      $this->MazeretSebep2 = $MazeretSebep2;
      $this->MazeretSebep3 = $MazeretSebep3;
      $this->MazeretSebep4 = $MazeretSebep4;
      $this->MazeretSebep5 = $MazeretSebep5;
      $this->MazeretSebep6 = $MazeretSebep6;
      $this->MazeretSebep7 = $MazeretSebep7;
      $this->MazeretSebep8 = $MazeretSebep8;
      $this->MazeretDurum = $MazeretDurum;
      $this->HakedisDurum = $HakedisDurum;
      $this->HakEdisKaynak = $HakEdisKaynak;
      $this->HakEdisKmBirimFiyat = $HakEdisKmBirimFiyat;
      $this->HakedisMesafe = $HakedisMesafe;
      $this->Kesinti = $Kesinti;
      $this->HakEdisSeferAyakTutar = $HakEdisSeferAyakTutar;
      $this->Hakedis = $Hakedis;
      $this->Masraf = $Masraf;
      $this->Kdv = $Kdv;
      $this->KdvDahil = $KdvDahil;
      $this->AracSozKmBirimFiyat = $AracSozKmBirimFiyat;
      $this->AracHatKmBirimFiyat = $AracHatKmBirimFiyat;
      $this->HatKmBirimFiyat = $HatKmBirimFiyat;
      $this->HatMesafe = $HatMesafe;
      $this->AracHatMesafe = $AracHatMesafe;
      $this->SeferAyakMesafe = $SeferAyakMesafe;
      $this->YapilanKm = $YapilanKm;
      $this->PlKalkisTar = $PlKalkisTar->format(\DateTime::ATOM);
      $this->PlVarisTar = $PlVarisTar->format(\DateTime::ATOM);
      $this->GrdenPlVarisTar = $GrdenPlVarisTar->format(\DateTime::ATOM);
      $this->GrBekleme = $GrBekleme;
      $this->PlBekleme = $PlBekleme;
      $this->PlYolBekleme = $PlYolBekleme;
      $this->GrYolBekleme = $GrYolBekleme;
      $this->IsMobilDagitimSeferi = $IsMobilDagitimSeferi;
      $this->Arac_VerilenUcret = $Arac_VerilenUcret;
    }

    /**
     * @return KAracKaraPointer
     */
    public function getArac()
    {
      return $this->Arac;
    }

    /**
     * @param KAracKaraPointer $Arac
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setArac($Arac)
    {
      $this->Arac = $Arac;
      return $this;
    }

    /**
     * @return int
     */
    public function getAracHat_ObjId()
    {
      return $this->AracHat_ObjId;
    }

    /**
     * @param int $AracHat_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setAracHat_ObjId($AracHat_ObjId)
    {
      $this->AracHat_ObjId = $AracHat_ObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSurucu($Surucu)
    {
      $this->Surucu = $Surucu;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getEleman()
    {
      return $this->Eleman;
    }

    /**
     * @param KPersonelPointer $Eleman
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setEleman($Eleman)
    {
      $this->Eleman = $Eleman;
      return $this;
    }

    /**
     * @return AracSeferTip
     */
    public function getSeferTip()
    {
      return $this->SeferTip;
    }

    /**
     * @param AracSeferTip $SeferTip
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferTip($SeferTip)
    {
      $this->SeferTip = $SeferTip;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHat($Hat)
    {
      $this->Hat = $Hat;
      return $this;
    }

    /**
     * @return KSeferDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KSeferDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return KSeferYonTip
     */
    public function getYonTip()
    {
      return $this->YonTip;
    }

    /**
     * @param KSeferYonTip $YonTip
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setYonTip($YonTip)
    {
      $this->YonTip = $YonTip;
      return $this;
    }

    /**
     * @return string
     */
    public function getIptalNeden()
    {
      return $this->IptalNeden;
    }

    /**
     * @param string $IptalNeden
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setIptalNeden($IptalNeden)
    {
      $this->IptalNeden = $IptalNeden;
      return $this;
    }

    /**
     * @return KProjePointer
     */
    public function getProje()
    {
      return $this->Proje;
    }

    /**
     * @param KProjePointer $Proje
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setProje($Proje)
    {
      $this->Proje = $Proje;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSeferKalkisSube()
    {
      return $this->SeferKalkisSube;
    }

    /**
     * @param KSubePointer $SeferKalkisSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferKalkisSube($SeferKalkisSube)
    {
      $this->SeferKalkisSube = $SeferKalkisSube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSeferKalkisTar()
    {
      if ($this->SeferKalkisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SeferKalkisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SeferKalkisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferKalkisTar(\DateTime $SeferKalkisTar)
    {
      $this->SeferKalkisTar = $SeferKalkisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getSeferKalkisKm()
    {
      return $this->SeferKalkisKm;
    }

    /**
     * @param float $SeferKalkisKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferKalkisKm($SeferKalkisKm)
    {
      $this->SeferKalkisKm = $SeferKalkisKm;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSeferVarisSube()
    {
      return $this->SeferVarisSube;
    }

    /**
     * @param KSubePointer $SeferVarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferVarisSube($SeferVarisSube)
    {
      $this->SeferVarisSube = $SeferVarisSube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSeferVarisTar()
    {
      if ($this->SeferVarisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SeferVarisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SeferVarisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferVarisTar(\DateTime $SeferVarisTar)
    {
      $this->SeferVarisTar = $SeferVarisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getSeferVarisKm()
    {
      return $this->SeferVarisKm;
    }

    /**
     * @param float $SeferVarisKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferVarisKm($SeferVarisKm)
    {
      $this->SeferVarisKm = $SeferVarisKm;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSeferBitisTar()
    {
      if ($this->SeferBitisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SeferBitisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SeferBitisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferBitisTar(\DateTime $SeferBitisTar)
    {
      $this->SeferBitisTar = $SeferBitisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKesintiSebep1()
    {
      return $this->KesintiSebep1;
    }

    /**
     * @param boolean $KesintiSebep1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKesintiSebep1($KesintiSebep1)
    {
      $this->KesintiSebep1 = $KesintiSebep1;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKesintiSebep2()
    {
      return $this->KesintiSebep2;
    }

    /**
     * @param boolean $KesintiSebep2
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKesintiSebep2($KesintiSebep2)
    {
      $this->KesintiSebep2 = $KesintiSebep2;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKesintiSebep3()
    {
      return $this->KesintiSebep3;
    }

    /**
     * @param boolean $KesintiSebep3
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKesintiSebep3($KesintiSebep3)
    {
      $this->KesintiSebep3 = $KesintiSebep3;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKesintiSebep4()
    {
      return $this->KesintiSebep4;
    }

    /**
     * @param boolean $KesintiSebep4
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKesintiSebep4($KesintiSebep4)
    {
      $this->KesintiSebep4 = $KesintiSebep4;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep1()
    {
      return $this->MazeretSebep1;
    }

    /**
     * @param boolean $MazeretSebep1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep1($MazeretSebep1)
    {
      $this->MazeretSebep1 = $MazeretSebep1;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep2()
    {
      return $this->MazeretSebep2;
    }

    /**
     * @param boolean $MazeretSebep2
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep2($MazeretSebep2)
    {
      $this->MazeretSebep2 = $MazeretSebep2;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep3()
    {
      return $this->MazeretSebep3;
    }

    /**
     * @param boolean $MazeretSebep3
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep3($MazeretSebep3)
    {
      $this->MazeretSebep3 = $MazeretSebep3;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep4()
    {
      return $this->MazeretSebep4;
    }

    /**
     * @param boolean $MazeretSebep4
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep4($MazeretSebep4)
    {
      $this->MazeretSebep4 = $MazeretSebep4;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep5()
    {
      return $this->MazeretSebep5;
    }

    /**
     * @param boolean $MazeretSebep5
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep5($MazeretSebep5)
    {
      $this->MazeretSebep5 = $MazeretSebep5;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep6()
    {
      return $this->MazeretSebep6;
    }

    /**
     * @param boolean $MazeretSebep6
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep6($MazeretSebep6)
    {
      $this->MazeretSebep6 = $MazeretSebep6;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep7()
    {
      return $this->MazeretSebep7;
    }

    /**
     * @param boolean $MazeretSebep7
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep7($MazeretSebep7)
    {
      $this->MazeretSebep7 = $MazeretSebep7;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMazeretSebep8()
    {
      return $this->MazeretSebep8;
    }

    /**
     * @param boolean $MazeretSebep8
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretSebep8($MazeretSebep8)
    {
      $this->MazeretSebep8 = $MazeretSebep8;
      return $this;
    }

    /**
     * @return string
     */
    public function getHakedisAciklama()
    {
      return $this->HakedisAciklama;
    }

    /**
     * @param string $HakedisAciklama
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakedisAciklama($HakedisAciklama)
    {
      $this->HakedisAciklama = $HakedisAciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getMazeret()
    {
      return $this->Mazeret;
    }

    /**
     * @param string $Mazeret
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeret($Mazeret)
    {
      $this->Mazeret = $Mazeret;
      return $this;
    }

    /**
     * @return KAracMazeretDurum
     */
    public function getMazeretDurum()
    {
      return $this->MazeretDurum;
    }

    /**
     * @param KAracMazeretDurum $MazeretDurum
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMazeretDurum($MazeretDurum)
    {
      $this->MazeretDurum = $MazeretDurum;
      return $this;
    }

    /**
     * @return KAracHakEdisDurum
     */
    public function getHakedisDurum()
    {
      return $this->HakedisDurum;
    }

    /**
     * @param KAracHakEdisDurum $HakedisDurum
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakedisDurum($HakedisDurum)
    {
      $this->HakedisDurum = $HakedisDurum;
      return $this;
    }

    /**
     * @return KAracHakEdisKaynak
     */
    public function getHakEdisKaynak()
    {
      return $this->HakEdisKaynak;
    }

    /**
     * @param KAracHakEdisKaynak $HakEdisKaynak
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakEdisKaynak($HakEdisKaynak)
    {
      $this->HakEdisKaynak = $HakEdisKaynak;
      return $this;
    }

    /**
     * @return float
     */
    public function getHakEdisKmBirimFiyat()
    {
      return $this->HakEdisKmBirimFiyat;
    }

    /**
     * @param float $HakEdisKmBirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakEdisKmBirimFiyat($HakEdisKmBirimFiyat)
    {
      $this->HakEdisKmBirimFiyat = $HakEdisKmBirimFiyat;
      return $this;
    }

    /**
     * @return float
     */
    public function getHakedisMesafe()
    {
      return $this->HakedisMesafe;
    }

    /**
     * @param float $HakedisMesafe
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakedisMesafe($HakedisMesafe)
    {
      $this->HakedisMesafe = $HakedisMesafe;
      return $this;
    }

    /**
     * @return float
     */
    public function getKesinti()
    {
      return $this->Kesinti;
    }

    /**
     * @param float $Kesinti
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKesinti($Kesinti)
    {
      $this->Kesinti = $Kesinti;
      return $this;
    }

    /**
     * @return float
     */
    public function getHakEdisSeferAyakTutar()
    {
      return $this->HakEdisSeferAyakTutar;
    }

    /**
     * @param float $HakEdisSeferAyakTutar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakEdisSeferAyakTutar($HakEdisSeferAyakTutar)
    {
      $this->HakEdisSeferAyakTutar = $HakEdisSeferAyakTutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getHakedis()
    {
      return $this->Hakedis;
    }

    /**
     * @param float $Hakedis
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHakedis($Hakedis)
    {
      $this->Hakedis = $Hakedis;
      return $this;
    }

    /**
     * @return float
     */
    public function getMasraf()
    {
      return $this->Masraf;
    }

    /**
     * @param float $Masraf
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setMasraf($Masraf)
    {
      $this->Masraf = $Masraf;
      return $this;
    }

    /**
     * @return float
     */
    public function getKdv()
    {
      return $this->Kdv;
    }

    /**
     * @param float $Kdv
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKdv($Kdv)
    {
      $this->Kdv = $Kdv;
      return $this;
    }

    /**
     * @return float
     */
    public function getKdvDahil()
    {
      return $this->KdvDahil;
    }

    /**
     * @param float $KdvDahil
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setKdvDahil($KdvDahil)
    {
      $this->KdvDahil = $KdvDahil;
      return $this;
    }

    /**
     * @return float
     */
    public function getAracSozKmBirimFiyat()
    {
      return $this->AracSozKmBirimFiyat;
    }

    /**
     * @param float $AracSozKmBirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setAracSozKmBirimFiyat($AracSozKmBirimFiyat)
    {
      $this->AracSozKmBirimFiyat = $AracSozKmBirimFiyat;
      return $this;
    }

    /**
     * @return float
     */
    public function getAracHatKmBirimFiyat()
    {
      return $this->AracHatKmBirimFiyat;
    }

    /**
     * @param float $AracHatKmBirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setAracHatKmBirimFiyat($AracHatKmBirimFiyat)
    {
      $this->AracHatKmBirimFiyat = $AracHatKmBirimFiyat;
      return $this;
    }

    /**
     * @return float
     */
    public function getHatKmBirimFiyat()
    {
      return $this->HatKmBirimFiyat;
    }

    /**
     * @param float $HatKmBirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHatKmBirimFiyat($HatKmBirimFiyat)
    {
      $this->HatKmBirimFiyat = $HatKmBirimFiyat;
      return $this;
    }

    /**
     * @return float
     */
    public function getHatMesafe()
    {
      return $this->HatMesafe;
    }

    /**
     * @param float $HatMesafe
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setHatMesafe($HatMesafe)
    {
      $this->HatMesafe = $HatMesafe;
      return $this;
    }

    /**
     * @return float
     */
    public function getAracHatMesafe()
    {
      return $this->AracHatMesafe;
    }

    /**
     * @param float $AracHatMesafe
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setAracHatMesafe($AracHatMesafe)
    {
      $this->AracHatMesafe = $AracHatMesafe;
      return $this;
    }

    /**
     * @return float
     */
    public function getSeferAyakMesafe()
    {
      return $this->SeferAyakMesafe;
    }

    /**
     * @param float $SeferAyakMesafe
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setSeferAyakMesafe($SeferAyakMesafe)
    {
      $this->SeferAyakMesafe = $SeferAyakMesafe;
      return $this;
    }

    /**
     * @return float
     */
    public function getYapilanKm()
    {
      return $this->YapilanKm;
    }

    /**
     * @param float $YapilanKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setYapilanKm($YapilanKm)
    {
      $this->YapilanKm = $YapilanKm;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPlKalkisTar()
    {
      if ($this->PlKalkisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PlKalkisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PlKalkisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setPlKalkisTar(\DateTime $PlKalkisTar)
    {
      $this->PlKalkisTar = $PlKalkisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPlVarisTar()
    {
      if ($this->PlVarisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PlVarisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PlVarisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setPlVarisTar(\DateTime $PlVarisTar)
    {
      $this->PlVarisTar = $PlVarisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGrdenPlVarisTar()
    {
      if ($this->GrdenPlVarisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GrdenPlVarisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GrdenPlVarisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setGrdenPlVarisTar(\DateTime $GrdenPlVarisTar)
    {
      $this->GrdenPlVarisTar = $GrdenPlVarisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getGrBekleme()
    {
      return $this->GrBekleme;
    }

    /**
     * @param float $GrBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setGrBekleme($GrBekleme)
    {
      $this->GrBekleme = $GrBekleme;
      return $this;
    }

    /**
     * @return float
     */
    public function getPlBekleme()
    {
      return $this->PlBekleme;
    }

    /**
     * @param float $PlBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setPlBekleme($PlBekleme)
    {
      $this->PlBekleme = $PlBekleme;
      return $this;
    }

    /**
     * @return float
     */
    public function getPlYolBekleme()
    {
      return $this->PlYolBekleme;
    }

    /**
     * @param float $PlYolBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setPlYolBekleme($PlYolBekleme)
    {
      $this->PlYolBekleme = $PlYolBekleme;
      return $this;
    }

    /**
     * @return float
     */
    public function getGrYolBekleme()
    {
      return $this->GrYolBekleme;
    }

    /**
     * @param float $GrYolBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setGrYolBekleme($GrYolBekleme)
    {
      $this->GrYolBekleme = $GrYolBekleme;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMobilDagitimSeferi()
    {
      return $this->IsMobilDagitimSeferi;
    }

    /**
     * @param boolean $IsMobilDagitimSeferi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setIsMobilDagitimSeferi($IsMobilDagitimSeferi)
    {
      $this->IsMobilDagitimSeferi = $IsMobilDagitimSeferi;
      return $this;
    }

    /**
     * @return float
     */
    public function getArac_VerilenUcret()
    {
      return $this->Arac_VerilenUcret;
    }

    /**
     * @param float $Arac_VerilenUcret
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setArac_VerilenUcret($Arac_VerilenUcret)
    {
      $this->Arac_VerilenUcret = $Arac_VerilenUcret;
      return $this;
    }

    /**
     * @return KBirimPointer
     */
    public function getAracVerilenUcretBirim()
    {
      return $this->AracVerilenUcretBirim;
    }

    /**
     * @param KBirimPointer $AracVerilenUcretBirim
     * @return \FurkanMeclis\SuratKargo\Data\KAracSefer
     */
    public function setAracVerilenUcretBirim($AracVerilenUcretBirim)
    {
      $this->AracVerilenUcretBirim = $AracVerilenUcretBirim;
      return $this;
    }

}
