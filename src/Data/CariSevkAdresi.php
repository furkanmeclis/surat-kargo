<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariSevkAdresi extends SerendipEntity
{

    /**
     * @var int $SatirNo
     */
    protected $SatirNo = null;

    /**
     * @var CariHesabiPointer $Cari
     */
    protected $Cari = null;

    /**
     * @var Adres $SevkAdresi
     */
    protected $SevkAdresi = null;

    /**
     * @var string $Kod
     */
    protected $Kod = null;

    /**
     * @var string $Unvan
     */
    protected $Unvan = null;

    /**
     * @var string $Telefon
     */
    protected $Telefon = null;

    /**
     * @var string $ePosta
     */
    protected $ePosta = null;

    /**
     * @var int $ETicaretSiteID
     */
    protected $ETicaretSiteID = null;

    /**
     * @var string $SinerjiB2CSchoolName
     */
    protected $SinerjiB2CSchoolName = null;

    /**
     * @var int $SinerjiB2CSchoolId
     */
    protected $SinerjiB2CSchoolId = null;

    /**
     * @var SatisElemaniPointer $SatisElemani
     */
    protected $SatisElemani = null;

    /**
     * @var AktarimEvrakTuru $AktarimEvrakTuru
     */
    protected $AktarimEvrakTuru = null;

    /**
     * @var boolean $Varsayilan
     */
    protected $Varsayilan = null;

    /**
     * @var boolean $KaraListede
     */
    protected $KaraListede = null;

    /**
     * @var boolean $BlokeDurumda
     */
    protected $BlokeDurumda = null;

    /**
     * @var GrupPointer $RefOzelGrup
     */
    protected $RefOzelGrup = null;

    /**
     * @var string $TCNumarasi
     */
    protected $TCNumarasi = null;

    /**
     * @var string $VergiDairesi
     */
    protected $VergiDairesi = null;

    /**
     * @var int $KargoCariObjId
     */
    protected $KargoCariObjId = null;

    /**
     * @var string $KargoCariKodu
     */
    protected $KargoCariKodu = null;

    /**
     * @var int $KargoSevkHesabi_ObjId
     */
    protected $KargoSevkHesabi_ObjId = null;

    /**
     * @var string $KargoSubesi
     */
    protected $KargoSubesi = null;

    /**
     * @var string $KargoAktarmasi
     */
    protected $KargoAktarmasi = null;

    /**
     * @var KargoyaGonderildimi $KargoyaGonderildimi
     */
    protected $KargoyaGonderildimi = null;

    /**
     * @var KargodanGeldimi $KargodanGeldiMi
     */
    protected $KargodanGeldiMi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $SatirNo
     * @param int $ETicaretSiteID
     * @param int $SinerjiB2CSchoolId
     * @param AktarimEvrakTuru $AktarimEvrakTuru
     * @param boolean $Varsayilan
     * @param boolean $KaraListede
     * @param boolean $BlokeDurumda
     * @param int $KargoCariObjId
     * @param int $KargoSevkHesabi_ObjId
     * @param KargoyaGonderildimi $KargoyaGonderildimi
     * @param KargodanGeldimi $KargodanGeldiMi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $SatirNo, $ETicaretSiteID, $SinerjiB2CSchoolId, $AktarimEvrakTuru, $Varsayilan, $KaraListede, $BlokeDurumda, $KargoCariObjId, $KargoSevkHesabi_ObjId, $KargoyaGonderildimi, $KargodanGeldiMi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->SatirNo = $SatirNo;
      $this->ETicaretSiteID = $ETicaretSiteID;
      $this->SinerjiB2CSchoolId = $SinerjiB2CSchoolId;
      $this->AktarimEvrakTuru = $AktarimEvrakTuru;
      $this->Varsayilan = $Varsayilan;
      $this->KaraListede = $KaraListede;
      $this->BlokeDurumda = $BlokeDurumda;
      $this->KargoCariObjId = $KargoCariObjId;
      $this->KargoSevkHesabi_ObjId = $KargoSevkHesabi_ObjId;
      $this->KargoyaGonderildimi = $KargoyaGonderildimi;
      $this->KargodanGeldiMi = $KargodanGeldiMi;
    }

    /**
     * @return int
     */
    public function getSatirNo()
    {
      return $this->SatirNo;
    }

    /**
     * @param int $SatirNo
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setSatirNo($SatirNo)
    {
      $this->SatirNo = $SatirNo;
      return $this;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getCari()
    {
      return $this->Cari;
    }

    /**
     * @param CariHesabiPointer $Cari
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setCari($Cari)
    {
      $this->Cari = $Cari;
      return $this;
    }

    /**
     * @return Adres
     */
    public function getSevkAdresi()
    {
      return $this->SevkAdresi;
    }

    /**
     * @param Adres $SevkAdresi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setSevkAdresi($SevkAdresi)
    {
      $this->SevkAdresi = $SevkAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKod()
    {
      return $this->Kod;
    }

    /**
     * @param string $Kod
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKod($Kod)
    {
      $this->Kod = $Kod;
      return $this;
    }

    /**
     * @return string
     */
    public function getUnvan()
    {
      return $this->Unvan;
    }

    /**
     * @param string $Unvan
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setUnvan($Unvan)
    {
      $this->Unvan = $Unvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefon()
    {
      return $this->Telefon;
    }

    /**
     * @param string $Telefon
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setTelefon($Telefon)
    {
      $this->Telefon = $Telefon;
      return $this;
    }

    /**
     * @return string
     */
    public function getEPosta()
    {
      return $this->ePosta;
    }

    /**
     * @param string $ePosta
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setEPosta($ePosta)
    {
      $this->ePosta = $ePosta;
      return $this;
    }

    /**
     * @return int
     */
    public function getETicaretSiteID()
    {
      return $this->ETicaretSiteID;
    }

    /**
     * @param int $ETicaretSiteID
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setETicaretSiteID($ETicaretSiteID)
    {
      $this->ETicaretSiteID = $ETicaretSiteID;
      return $this;
    }

    /**
     * @return string
     */
    public function getSinerjiB2CSchoolName()
    {
      return $this->SinerjiB2CSchoolName;
    }

    /**
     * @param string $SinerjiB2CSchoolName
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setSinerjiB2CSchoolName($SinerjiB2CSchoolName)
    {
      $this->SinerjiB2CSchoolName = $SinerjiB2CSchoolName;
      return $this;
    }

    /**
     * @return int
     */
    public function getSinerjiB2CSchoolId()
    {
      return $this->SinerjiB2CSchoolId;
    }

    /**
     * @param int $SinerjiB2CSchoolId
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setSinerjiB2CSchoolId($SinerjiB2CSchoolId)
    {
      $this->SinerjiB2CSchoolId = $SinerjiB2CSchoolId;
      return $this;
    }

    /**
     * @return SatisElemaniPointer
     */
    public function getSatisElemani()
    {
      return $this->SatisElemani;
    }

    /**
     * @param SatisElemaniPointer $SatisElemani
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setSatisElemani($SatisElemani)
    {
      $this->SatisElemani = $SatisElemani;
      return $this;
    }

    /**
     * @return AktarimEvrakTuru
     */
    public function getAktarimEvrakTuru()
    {
      return $this->AktarimEvrakTuru;
    }

    /**
     * @param AktarimEvrakTuru $AktarimEvrakTuru
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setAktarimEvrakTuru($AktarimEvrakTuru)
    {
      $this->AktarimEvrakTuru = $AktarimEvrakTuru;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getVarsayilan()
    {
      return $this->Varsayilan;
    }

    /**
     * @param boolean $Varsayilan
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setVarsayilan($Varsayilan)
    {
      $this->Varsayilan = $Varsayilan;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKaraListede()
    {
      return $this->KaraListede;
    }

    /**
     * @param boolean $KaraListede
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKaraListede($KaraListede)
    {
      $this->KaraListede = $KaraListede;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getBlokeDurumda()
    {
      return $this->BlokeDurumda;
    }

    /**
     * @param boolean $BlokeDurumda
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setBlokeDurumda($BlokeDurumda)
    {
      $this->BlokeDurumda = $BlokeDurumda;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getRefOzelGrup()
    {
      return $this->RefOzelGrup;
    }

    /**
     * @param GrupPointer $RefOzelGrup
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setRefOzelGrup($RefOzelGrup)
    {
      $this->RefOzelGrup = $RefOzelGrup;
      return $this;
    }

    /**
     * @return string
     */
    public function getTCNumarasi()
    {
      return $this->TCNumarasi;
    }

    /**
     * @param string $TCNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setTCNumarasi($TCNumarasi)
    {
      $this->TCNumarasi = $TCNumarasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiDairesi()
    {
      return $this->VergiDairesi;
    }

    /**
     * @param string $VergiDairesi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setVergiDairesi($VergiDairesi)
    {
      $this->VergiDairesi = $VergiDairesi;
      return $this;
    }

    /**
     * @return int
     */
    public function getKargoCariObjId()
    {
      return $this->KargoCariObjId;
    }

    /**
     * @param int $KargoCariObjId
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargoCariObjId($KargoCariObjId)
    {
      $this->KargoCariObjId = $KargoCariObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoCariKodu()
    {
      return $this->KargoCariKodu;
    }

    /**
     * @param string $KargoCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargoCariKodu($KargoCariKodu)
    {
      $this->KargoCariKodu = $KargoCariKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getKargoSevkHesabi_ObjId()
    {
      return $this->KargoSevkHesabi_ObjId;
    }

    /**
     * @param int $KargoSevkHesabi_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargoSevkHesabi_ObjId($KargoSevkHesabi_ObjId)
    {
      $this->KargoSevkHesabi_ObjId = $KargoSevkHesabi_ObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoSubesi()
    {
      return $this->KargoSubesi;
    }

    /**
     * @param string $KargoSubesi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargoSubesi($KargoSubesi)
    {
      $this->KargoSubesi = $KargoSubesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoAktarmasi()
    {
      return $this->KargoAktarmasi;
    }

    /**
     * @param string $KargoAktarmasi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargoAktarmasi($KargoAktarmasi)
    {
      $this->KargoAktarmasi = $KargoAktarmasi;
      return $this;
    }

    /**
     * @return KargoyaGonderildimi
     */
    public function getKargoyaGonderildimi()
    {
      return $this->KargoyaGonderildimi;
    }

    /**
     * @param KargoyaGonderildimi $KargoyaGonderildimi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargoyaGonderildimi($KargoyaGonderildimi)
    {
      $this->KargoyaGonderildimi = $KargoyaGonderildimi;
      return $this;
    }

    /**
     * @return KargodanGeldimi
     */
    public function getKargodanGeldiMi()
    {
      return $this->KargodanGeldiMi;
    }

    /**
     * @param KargodanGeldimi $KargodanGeldiMi
     * @return \FurkanMeclis\SuratKargo\Data\CariSevkAdresi
     */
    public function setKargodanGeldiMi($KargodanGeldiMi)
    {
      $this->KargodanGeldiMi = $KargodanGeldiMi;
      return $this;
    }

}
