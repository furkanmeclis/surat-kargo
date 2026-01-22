<?php

namespace FurkanMeclis\SuratKargo\Data;

class OdemePlani extends SerendipEntity
{

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var float $ErkenOdemeFaizi
     */
    protected $ErkenOdemeFaizi = null;

    /**
     * @var float $GecOdemeFaizi
     */
    protected $GecOdemeFaizi = null;

    /**
     * @var boolean $GunPazartesi
     */
    protected $GunPazartesi = null;

    /**
     * @var boolean $GunSali
     */
    protected $GunSali = null;

    /**
     * @var boolean $GunCarsamba
     */
    protected $GunCarsamba = null;

    /**
     * @var boolean $GunPersembe
     */
    protected $GunPersembe = null;

    /**
     * @var boolean $GunCuma
     */
    protected $GunCuma = null;

    /**
     * @var boolean $GunCumartesi
     */
    protected $GunCumartesi = null;

    /**
     * @var boolean $GunPazar
     */
    protected $GunPazar = null;

    /**
     * @var boolean $GunResmiTatil
     */
    protected $GunResmiTatil = null;

    /**
     * @var boolean $SadecePosIcin
     */
    protected $SadecePosIcin = null;

    /**
     * @var boolean $SatisIcinKullanilsin
     */
    protected $SatisIcinKullanilsin = null;

    /**
     * @var boolean $SatinalmaIcinKullanilsin
     */
    protected $SatinalmaIcinKullanilsin = null;

    /**
     * @var ArrayOfOdemePlaniSatiri $FormulSatirlari
     */
    protected $FormulSatirlari = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $ErkenOdemeFaizi
     * @param float $GecOdemeFaizi
     * @param boolean $GunPazartesi
     * @param boolean $GunSali
     * @param boolean $GunCarsamba
     * @param boolean $GunPersembe
     * @param boolean $GunCuma
     * @param boolean $GunCumartesi
     * @param boolean $GunPazar
     * @param boolean $GunResmiTatil
     * @param boolean $SadecePosIcin
     * @param boolean $SatisIcinKullanilsin
     * @param boolean $SatinalmaIcinKullanilsin
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $ErkenOdemeFaizi, $GecOdemeFaizi, $GunPazartesi, $GunSali, $GunCarsamba, $GunPersembe, $GunCuma, $GunCumartesi, $GunPazar, $GunResmiTatil, $SadecePosIcin, $SatisIcinKullanilsin, $SatinalmaIcinKullanilsin)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->ErkenOdemeFaizi = $ErkenOdemeFaizi;
      $this->GecOdemeFaizi = $GecOdemeFaizi;
      $this->GunPazartesi = $GunPazartesi;
      $this->GunSali = $GunSali;
      $this->GunCarsamba = $GunCarsamba;
      $this->GunPersembe = $GunPersembe;
      $this->GunCuma = $GunCuma;
      $this->GunCumartesi = $GunCumartesi;
      $this->GunPazar = $GunPazar;
      $this->GunResmiTatil = $GunResmiTatil;
      $this->SadecePosIcin = $SadecePosIcin;
      $this->SatisIcinKullanilsin = $SatisIcinKullanilsin;
      $this->SatinalmaIcinKullanilsin = $SatinalmaIcinKullanilsin;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return float
     */
    public function getErkenOdemeFaizi()
    {
      return $this->ErkenOdemeFaizi;
    }

    /**
     * @param float $ErkenOdemeFaizi
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setErkenOdemeFaizi($ErkenOdemeFaizi)
    {
      $this->ErkenOdemeFaizi = $ErkenOdemeFaizi;
      return $this;
    }

    /**
     * @return float
     */
    public function getGecOdemeFaizi()
    {
      return $this->GecOdemeFaizi;
    }

    /**
     * @param float $GecOdemeFaizi
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGecOdemeFaizi($GecOdemeFaizi)
    {
      $this->GecOdemeFaizi = $GecOdemeFaizi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunPazartesi()
    {
      return $this->GunPazartesi;
    }

    /**
     * @param boolean $GunPazartesi
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunPazartesi($GunPazartesi)
    {
      $this->GunPazartesi = $GunPazartesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunSali()
    {
      return $this->GunSali;
    }

    /**
     * @param boolean $GunSali
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunSali($GunSali)
    {
      $this->GunSali = $GunSali;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunCarsamba()
    {
      return $this->GunCarsamba;
    }

    /**
     * @param boolean $GunCarsamba
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunCarsamba($GunCarsamba)
    {
      $this->GunCarsamba = $GunCarsamba;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunPersembe()
    {
      return $this->GunPersembe;
    }

    /**
     * @param boolean $GunPersembe
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunPersembe($GunPersembe)
    {
      $this->GunPersembe = $GunPersembe;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunCuma()
    {
      return $this->GunCuma;
    }

    /**
     * @param boolean $GunCuma
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunCuma($GunCuma)
    {
      $this->GunCuma = $GunCuma;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunCumartesi()
    {
      return $this->GunCumartesi;
    }

    /**
     * @param boolean $GunCumartesi
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunCumartesi($GunCumartesi)
    {
      $this->GunCumartesi = $GunCumartesi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunPazar()
    {
      return $this->GunPazar;
    }

    /**
     * @param boolean $GunPazar
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunPazar($GunPazar)
    {
      $this->GunPazar = $GunPazar;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGunResmiTatil()
    {
      return $this->GunResmiTatil;
    }

    /**
     * @param boolean $GunResmiTatil
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setGunResmiTatil($GunResmiTatil)
    {
      $this->GunResmiTatil = $GunResmiTatil;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSadecePosIcin()
    {
      return $this->SadecePosIcin;
    }

    /**
     * @param boolean $SadecePosIcin
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setSadecePosIcin($SadecePosIcin)
    {
      $this->SadecePosIcin = $SadecePosIcin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSatisIcinKullanilsin()
    {
      return $this->SatisIcinKullanilsin;
    }

    /**
     * @param boolean $SatisIcinKullanilsin
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setSatisIcinKullanilsin($SatisIcinKullanilsin)
    {
      $this->SatisIcinKullanilsin = $SatisIcinKullanilsin;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSatinalmaIcinKullanilsin()
    {
      return $this->SatinalmaIcinKullanilsin;
    }

    /**
     * @param boolean $SatinalmaIcinKullanilsin
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setSatinalmaIcinKullanilsin($SatinalmaIcinKullanilsin)
    {
      $this->SatinalmaIcinKullanilsin = $SatinalmaIcinKullanilsin;
      return $this;
    }

    /**
     * @return ArrayOfOdemePlaniSatiri
     */
    public function getFormulSatirlari()
    {
      return $this->FormulSatirlari;
    }

    /**
     * @param ArrayOfOdemePlaniSatiri $FormulSatirlari
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlani
     */
    public function setFormulSatirlari($FormulSatirlari)
    {
      $this->FormulSatirlari = $FormulSatirlari;
      return $this;
    }

}
