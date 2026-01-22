<?php

namespace FurkanMeclis\SuratKargo\Data;

class KPersonelTicari extends Entity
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
     * @var string $Gorevi
     */
    protected $Gorevi = null;

    /**
     * @var string $Grubu
     */
    protected $Grubu = null;

    /**
     * @var string $CepTelefonu
     */
    protected $CepTelefonu = null;

    /**
     * @var int $TCKimlikNo
     */
    protected $TCKimlikNo = null;

    /**
     * @var KSubePointer $IsYeri
     */
    protected $IsYeri = null;

    /**
     * @var string $Departmani
     */
    protected $Departmani = null;

    /**
     * @var \DateTime $GrubaGirisTarihi
     */
    protected $GrubaGirisTarihi = null;

    /**
     * @var string $KuryeSifre
     */
    protected $KuryeSifre = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $AdiSoyadi
     */
    protected $AdiSoyadi = null;

    /**
     * @var KVardiyaPointer $Vardiya
     */
    protected $Vardiya = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $TCKimlikNo
     * @param \DateTime $GrubaGirisTarihi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TCKimlikNo, \DateTime $GrubaGirisTarihi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TCKimlikNo = $TCKimlikNo;
      $this->GrubaGirisTarihi = $GrubaGirisTarihi->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setSoyad($Soyad)
    {
      $this->Soyad = $Soyad;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setGrubu($Grubu)
    {
      $this->Grubu = $Grubu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setCepTelefonu($CepTelefonu)
    {
      $this->CepTelefonu = $CepTelefonu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setTCKimlikNo($TCKimlikNo)
    {
      $this->TCKimlikNo = $TCKimlikNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setDepartmani($Departmani)
    {
      $this->Departmani = $Departmani;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setGrubaGirisTarihi(\DateTime $GrubaGirisTarihi)
    {
      $this->GrubaGirisTarihi = $GrubaGirisTarihi->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setKuryeSifre($KuryeSifre)
    {
      $this->KuryeSifre = $KuryeSifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setAdiSoyadi($AdiSoyadi)
    {
      $this->AdiSoyadi = $AdiSoyadi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPersonelTicari
     */
    public function setVardiya($Vardiya)
    {
      $this->Vardiya = $Vardiya;
      return $this;
    }

}
