<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAdres extends Entity
{

    /**
     * @var KInterlandPointer $Nokta
     */
    protected $Nokta = null;

    /**
     * @var string $NoktaAdi
     */
    protected $NoktaAdi = null;

    /**
     * @var KInterlandPointer $Site
     */
    protected $Site = null;

    /**
     * @var string $SiteAdi
     */
    protected $SiteAdi = null;

    /**
     * @var KInterlandPointer $Sokak
     */
    protected $Sokak = null;

    /**
     * @var string $SokakAdi
     */
    protected $SokakAdi = null;

    /**
     * @var KInterlandPointer $Cadde
     */
    protected $Cadde = null;

    /**
     * @var string $CaddeAdi
     */
    protected $CaddeAdi = null;

    /**
     * @var KInterlandPointer $Semt
     */
    protected $Semt = null;

    /**
     * @var string $SemtAdi
     */
    protected $SemtAdi = null;

    /**
     * @var KInterlandPointer $Bucak
     */
    protected $Bucak = null;

    /**
     * @var string $BucakAdi
     */
    protected $BucakAdi = null;

    /**
     * @var KInterlandPointer $Mahalle
     */
    protected $Mahalle = null;

    /**
     * @var string $MahalleAdi
     */
    protected $MahalleAdi = null;

    /**
     * @var KInterlandPointer $Koy
     */
    protected $Koy = null;

    /**
     * @var string $KoyAdi
     */
    protected $KoyAdi = null;

    /**
     * @var KInterlandPointer $Ilcesi
     */
    protected $Ilcesi = null;

    /**
     * @var string $IlceAdi
     */
    protected $IlceAdi = null;

    /**
     * @var KInterlandPointer $Ili
     */
    protected $Ili = null;

    /**
     * @var string $IlAdi
     */
    protected $IlAdi = null;

    /**
     * @var KInterlandPointer $Ulkesi
     */
    protected $Ulkesi = null;

    /**
     * @var string $UlkeAdi
     */
    protected $UlkeAdi = null;

    /**
     * @var KInterlandPointer $UlkeBolgesi
     */
    protected $UlkeBolgesi = null;

    /**
     * @var string $UlkeBolgeAdi
     */
    protected $UlkeBolgeAdi = null;

    /**
     * @var string $KapiNo
     */
    protected $KapiNo = null;

    /**
     * @var string $HaneNo
     */
    protected $HaneNo = null;

    /**
     * @var string $Blok
     */
    protected $Blok = null;

    /**
     * @var string $Kat
     */
    protected $Kat = null;

    /**
     * @var string $AdresSatiri
     */
    protected $AdresSatiri = null;

    /**
     * @var string $UniqueTextCode
     */
    protected $UniqueTextCode = null;

    /**
     * @var string $UniqueTextCodeGIS
     */
    protected $UniqueTextCodeGIS = null;

    /**
     * @var string $UniqueTextHash
     */
    protected $UniqueTextHash = null;

    /**
     * @var string $ToText
     */
    protected $ToText = null;

    /**
     * @var int $AdresTip
     */
    protected $AdresTip = null;

    /**
     * @var boolean $IsMahalleZorunlumu
     */
    protected $IsMahalleZorunlumu = null;

    /**
     * @var boolean $IsSemtZorunlumu
     */
    protected $IsSemtZorunlumu = null;

    /**
     * @var string $IL_ADI
     */
    protected $IL_ADI = null;

    /**
     * @var int $IL_ID
     */
    protected $IL_ID = null;

    /**
     * @var string $ILCE_ADI
     */
    protected $ILCE_ADI = null;

    /**
     * @var int $ILCE_ID
     */
    protected $ILCE_ID = null;

    /**
     * @var string $TespitTip
     */
    protected $TespitTip = null;

    /**
     * @var string $XCOOR
     */
    protected $XCOOR = null;

    /**
     * @var string $YCOOR
     */
    protected $YCOOR = null;

    /**
     * @var string $DagitimSubesi
     */
    protected $DagitimSubesi = null;

    /**
     * @var int $DagitimSubesi_ObjId
     */
    protected $DagitimSubesi_ObjId = null;

    /**
     * @var string $PostaKodu
     */
    protected $PostaKodu = null;

    /**
     * @var string $FreeText
     */
    protected $FreeText = null;

    /**
     * @var string $GeoAdres
     */
    protected $GeoAdres = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $AdresTip
     * @param boolean $IsMahalleZorunlumu
     * @param boolean $IsSemtZorunlumu
     * @param int $IL_ID
     * @param int $ILCE_ID
     * @param int $DagitimSubesi_ObjId
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $AdresTip, $IsMahalleZorunlumu, $IsSemtZorunlumu, $IL_ID, $ILCE_ID, $DagitimSubesi_ObjId)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->AdresTip = $AdresTip;
      $this->IsMahalleZorunlumu = $IsMahalleZorunlumu;
      $this->IsSemtZorunlumu = $IsSemtZorunlumu;
      $this->IL_ID = $IL_ID;
      $this->ILCE_ID = $ILCE_ID;
      $this->DagitimSubesi_ObjId = $DagitimSubesi_ObjId;
    }

    /**
     * @return KInterlandPointer
     */
    public function getNokta()
    {
      return $this->Nokta;
    }

    /**
     * @param KInterlandPointer $Nokta
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setNokta($Nokta)
    {
      $this->Nokta = $Nokta;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setNoktaAdi($NoktaAdi)
    {
      $this->NoktaAdi = $NoktaAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getSite()
    {
      return $this->Site;
    }

    /**
     * @param KInterlandPointer $Site
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setSite($Site)
    {
      $this->Site = $Site;
      return $this;
    }

    /**
     * @return string
     */
    public function getSiteAdi()
    {
      return $this->SiteAdi;
    }

    /**
     * @param string $SiteAdi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setSiteAdi($SiteAdi)
    {
      $this->SiteAdi = $SiteAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getSokak()
    {
      return $this->Sokak;
    }

    /**
     * @param KInterlandPointer $Sokak
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setSokak($Sokak)
    {
      $this->Sokak = $Sokak;
      return $this;
    }

    /**
     * @return string
     */
    public function getSokakAdi()
    {
      return $this->SokakAdi;
    }

    /**
     * @param string $SokakAdi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setSokakAdi($SokakAdi)
    {
      $this->SokakAdi = $SokakAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getCadde()
    {
      return $this->Cadde;
    }

    /**
     * @param KInterlandPointer $Cadde
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setCadde($Cadde)
    {
      $this->Cadde = $Cadde;
      return $this;
    }

    /**
     * @return string
     */
    public function getCaddeAdi()
    {
      return $this->CaddeAdi;
    }

    /**
     * @param string $CaddeAdi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setCaddeAdi($CaddeAdi)
    {
      $this->CaddeAdi = $CaddeAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getSemt()
    {
      return $this->Semt;
    }

    /**
     * @param KInterlandPointer $Semt
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setSemt($Semt)
    {
      $this->Semt = $Semt;
      return $this;
    }

    /**
     * @return string
     */
    public function getSemtAdi()
    {
      return $this->SemtAdi;
    }

    /**
     * @param string $SemtAdi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setSemtAdi($SemtAdi)
    {
      $this->SemtAdi = $SemtAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getBucak()
    {
      return $this->Bucak;
    }

    /**
     * @param KInterlandPointer $Bucak
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setBucak($Bucak)
    {
      $this->Bucak = $Bucak;
      return $this;
    }

    /**
     * @return string
     */
    public function getBucakAdi()
    {
      return $this->BucakAdi;
    }

    /**
     * @param string $BucakAdi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setBucakAdi($BucakAdi)
    {
      $this->BucakAdi = $BucakAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getMahalle()
    {
      return $this->Mahalle;
    }

    /**
     * @param KInterlandPointer $Mahalle
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setMahalle($Mahalle)
    {
      $this->Mahalle = $Mahalle;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setMahalleAdi($MahalleAdi)
    {
      $this->MahalleAdi = $MahalleAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getKoy()
    {
      return $this->Koy;
    }

    /**
     * @param KInterlandPointer $Koy
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setKoy($Koy)
    {
      $this->Koy = $Koy;
      return $this;
    }

    /**
     * @return string
     */
    public function getKoyAdi()
    {
      return $this->KoyAdi;
    }

    /**
     * @param string $KoyAdi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setKoyAdi($KoyAdi)
    {
      $this->KoyAdi = $KoyAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getIlcesi()
    {
      return $this->Ilcesi;
    }

    /**
     * @param KInterlandPointer $Ilcesi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIlcesi($Ilcesi)
    {
      $this->Ilcesi = $Ilcesi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIlceAdi($IlceAdi)
    {
      $this->IlceAdi = $IlceAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getIli()
    {
      return $this->Ili;
    }

    /**
     * @param KInterlandPointer $Ili
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIli($Ili)
    {
      $this->Ili = $Ili;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIlAdi($IlAdi)
    {
      $this->IlAdi = $IlAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getUlkesi()
    {
      return $this->Ulkesi;
    }

    /**
     * @param KInterlandPointer $Ulkesi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUlkesi($Ulkesi)
    {
      $this->Ulkesi = $Ulkesi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUlkeAdi($UlkeAdi)
    {
      $this->UlkeAdi = $UlkeAdi;
      return $this;
    }

    /**
     * @return KInterlandPointer
     */
    public function getUlkeBolgesi()
    {
      return $this->UlkeBolgesi;
    }

    /**
     * @param KInterlandPointer $UlkeBolgesi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUlkeBolgesi($UlkeBolgesi)
    {
      $this->UlkeBolgesi = $UlkeBolgesi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUlkeBolgeAdi($UlkeBolgeAdi)
    {
      $this->UlkeBolgeAdi = $UlkeBolgeAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKapiNo()
    {
      return $this->KapiNo;
    }

    /**
     * @param string $KapiNo
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setKapiNo($KapiNo)
    {
      $this->KapiNo = $KapiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getHaneNo()
    {
      return $this->HaneNo;
    }

    /**
     * @param string $HaneNo
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setHaneNo($HaneNo)
    {
      $this->HaneNo = $HaneNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getBlok()
    {
      return $this->Blok;
    }

    /**
     * @param string $Blok
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setBlok($Blok)
    {
      $this->Blok = $Blok;
      return $this;
    }

    /**
     * @return string
     */
    public function getKat()
    {
      return $this->Kat;
    }

    /**
     * @param string $Kat
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setKat($Kat)
    {
      $this->Kat = $Kat;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdresSatiri()
    {
      return $this->AdresSatiri;
    }

    /**
     * @param string $AdresSatiri
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setAdresSatiri($AdresSatiri)
    {
      $this->AdresSatiri = $AdresSatiri;
      return $this;
    }

    /**
     * @return string
     */
    public function getUniqueTextCode()
    {
      return $this->UniqueTextCode;
    }

    /**
     * @param string $UniqueTextCode
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUniqueTextCode($UniqueTextCode)
    {
      $this->UniqueTextCode = $UniqueTextCode;
      return $this;
    }

    /**
     * @return string
     */
    public function getUniqueTextCodeGIS()
    {
      return $this->UniqueTextCodeGIS;
    }

    /**
     * @param string $UniqueTextCodeGIS
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUniqueTextCodeGIS($UniqueTextCodeGIS)
    {
      $this->UniqueTextCodeGIS = $UniqueTextCodeGIS;
      return $this;
    }

    /**
     * @return string
     */
    public function getUniqueTextHash()
    {
      return $this->UniqueTextHash;
    }

    /**
     * @param string $UniqueTextHash
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setUniqueTextHash($UniqueTextHash)
    {
      $this->UniqueTextHash = $UniqueTextHash;
      return $this;
    }

    /**
     * @return string
     */
    public function getToText()
    {
      return $this->ToText;
    }

    /**
     * @param string $ToText
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setToText($ToText)
    {
      $this->ToText = $ToText;
      return $this;
    }

    /**
     * @return int
     */
    public function getAdresTip()
    {
      return $this->AdresTip;
    }

    /**
     * @param int $AdresTip
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setAdresTip($AdresTip)
    {
      $this->AdresTip = $AdresTip;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMahalleZorunlumu()
    {
      return $this->IsMahalleZorunlumu;
    }

    /**
     * @param boolean $IsMahalleZorunlumu
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIsMahalleZorunlumu($IsMahalleZorunlumu)
    {
      $this->IsMahalleZorunlumu = $IsMahalleZorunlumu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSemtZorunlumu()
    {
      return $this->IsSemtZorunlumu;
    }

    /**
     * @param boolean $IsSemtZorunlumu
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIsSemtZorunlumu($IsSemtZorunlumu)
    {
      $this->IsSemtZorunlumu = $IsSemtZorunlumu;
      return $this;
    }

    /**
     * @return string
     */
    public function getIL_ADI()
    {
      return $this->IL_ADI;
    }

    /**
     * @param string $IL_ADI
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIL_ADI($IL_ADI)
    {
      $this->IL_ADI = $IL_ADI;
      return $this;
    }

    /**
     * @return int
     */
    public function getIL_ID()
    {
      return $this->IL_ID;
    }

    /**
     * @param int $IL_ID
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setIL_ID($IL_ID)
    {
      $this->IL_ID = $IL_ID;
      return $this;
    }

    /**
     * @return string
     */
    public function getILCE_ADI()
    {
      return $this->ILCE_ADI;
    }

    /**
     * @param string $ILCE_ADI
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setILCE_ADI($ILCE_ADI)
    {
      $this->ILCE_ADI = $ILCE_ADI;
      return $this;
    }

    /**
     * @return int
     */
    public function getILCE_ID()
    {
      return $this->ILCE_ID;
    }

    /**
     * @param int $ILCE_ID
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setILCE_ID($ILCE_ID)
    {
      $this->ILCE_ID = $ILCE_ID;
      return $this;
    }

    /**
     * @return string
     */
    public function getTespitTip()
    {
      return $this->TespitTip;
    }

    /**
     * @param string $TespitTip
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setTespitTip($TespitTip)
    {
      $this->TespitTip = $TespitTip;
      return $this;
    }

    /**
     * @return string
     */
    public function getXCOOR()
    {
      return $this->XCOOR;
    }

    /**
     * @param string $XCOOR
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setXCOOR($XCOOR)
    {
      $this->XCOOR = $XCOOR;
      return $this;
    }

    /**
     * @return string
     */
    public function getYCOOR()
    {
      return $this->YCOOR;
    }

    /**
     * @param string $YCOOR
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setYCOOR($YCOOR)
    {
      $this->YCOOR = $YCOOR;
      return $this;
    }

    /**
     * @return string
     */
    public function getDagitimSubesi()
    {
      return $this->DagitimSubesi;
    }

    /**
     * @param string $DagitimSubesi
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setDagitimSubesi($DagitimSubesi)
    {
      $this->DagitimSubesi = $DagitimSubesi;
      return $this;
    }

    /**
     * @return int
     */
    public function getDagitimSubesi_ObjId()
    {
      return $this->DagitimSubesi_ObjId;
    }

    /**
     * @param int $DagitimSubesi_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setDagitimSubesi_ObjId($DagitimSubesi_ObjId)
    {
      $this->DagitimSubesi_ObjId = $DagitimSubesi_ObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setPostaKodu($PostaKodu)
    {
      $this->PostaKodu = $PostaKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getFreeText()
    {
      return $this->FreeText;
    }

    /**
     * @param string $FreeText
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setFreeText($FreeText)
    {
      $this->FreeText = $FreeText;
      return $this;
    }

    /**
     * @return string
     */
    public function getGeoAdres()
    {
      return $this->GeoAdres;
    }

    /**
     * @param string $GeoAdres
     * @return \FurkanMeclis\SuratKargo\Data\KAdres
     */
    public function setGeoAdres($GeoAdres)
    {
      $this->GeoAdres = $GeoAdres;
      return $this;
    }

}
