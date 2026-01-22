<?php

namespace FurkanMeclis\SuratKargo\Data;

class KHat extends Entity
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
     * @var HatTip $Tip
     */
    protected $Tip = null;

    /**
     * @var HatYonTip $YonTip
     */
    protected $YonTip = null;

    /**
     * @var float $TahminSure
     */
    protected $TahminSure = null;

    /**
     * @var float $Mesafe
     */
    protected $Mesafe = null;

    /**
     * @var HatPeriyot $Periyot
     */
    protected $Periyot = null;

    /**
     * @var boolean $Gun1
     */
    protected $Gun1 = null;

    /**
     * @var boolean $Gun2
     */
    protected $Gun2 = null;

    /**
     * @var boolean $Gun3
     */
    protected $Gun3 = null;

    /**
     * @var boolean $Gun4
     */
    protected $Gun4 = null;

    /**
     * @var boolean $Gun5
     */
    protected $Gun5 = null;

    /**
     * @var boolean $Gun6
     */
    protected $Gun6 = null;

    /**
     * @var boolean $Gun7
     */
    protected $Gun7 = null;

    /**
     * @var float $OrtalamaHiz
     */
    protected $OrtalamaHiz = null;

    /**
     * @var \DateTime $KalkisSaat
     */
    protected $KalkisSaat = null;

    /**
     * @var float $KmBirimFiyat
     */
    protected $KmBirimFiyat = null;

    /**
     * @var float $SeferAyakTutar
     */
    protected $SeferAyakTutar = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param HatTip $Tip
     * @param HatYonTip $YonTip
     * @param float $TahminSure
     * @param float $Mesafe
     * @param HatPeriyot $Periyot
     * @param boolean $Gun1
     * @param boolean $Gun2
     * @param boolean $Gun3
     * @param boolean $Gun4
     * @param boolean $Gun5
     * @param boolean $Gun6
     * @param boolean $Gun7
     * @param float $OrtalamaHiz
     * @param \DateTime $KalkisSaat
     * @param float $KmBirimFiyat
     * @param float $SeferAyakTutar
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tip, $YonTip, $TahminSure, $Mesafe, $Periyot, $Gun1, $Gun2, $Gun3, $Gun4, $Gun5, $Gun6, $Gun7, $OrtalamaHiz, \DateTime $KalkisSaat, $KmBirimFiyat, $SeferAyakTutar)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Tip = $Tip;
      $this->YonTip = $YonTip;
      $this->TahminSure = $TahminSure;
      $this->Mesafe = $Mesafe;
      $this->Periyot = $Periyot;
      $this->Gun1 = $Gun1;
      $this->Gun2 = $Gun2;
      $this->Gun3 = $Gun3;
      $this->Gun4 = $Gun4;
      $this->Gun5 = $Gun5;
      $this->Gun6 = $Gun6;
      $this->Gun7 = $Gun7;
      $this->OrtalamaHiz = $OrtalamaHiz;
      $this->KalkisSaat = $KalkisSaat->format(\DateTime::ATOM);
      $this->KmBirimFiyat = $KmBirimFiyat;
      $this->SeferAyakTutar = $SeferAyakTutar;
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
     * @return \FurkanMeclis\SuratKargo\Data\KHat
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
     * @return \FurkanMeclis\SuratKargo\Data\KHat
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
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return HatTip
     */
    public function getTip()
    {
      return $this->Tip;
    }

    /**
     * @param HatTip $Tip
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setTip($Tip)
    {
      $this->Tip = $Tip;
      return $this;
    }

    /**
     * @return HatYonTip
     */
    public function getYonTip()
    {
      return $this->YonTip;
    }

    /**
     * @param HatYonTip $YonTip
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setYonTip($YonTip)
    {
      $this->YonTip = $YonTip;
      return $this;
    }

    /**
     * @return float
     */
    public function getTahminSure()
    {
      return $this->TahminSure;
    }

    /**
     * @param float $TahminSure
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setTahminSure($TahminSure)
    {
      $this->TahminSure = $TahminSure;
      return $this;
    }

    /**
     * @return float
     */
    public function getMesafe()
    {
      return $this->Mesafe;
    }

    /**
     * @param float $Mesafe
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setMesafe($Mesafe)
    {
      $this->Mesafe = $Mesafe;
      return $this;
    }

    /**
     * @return HatPeriyot
     */
    public function getPeriyot()
    {
      return $this->Periyot;
    }

    /**
     * @param HatPeriyot $Periyot
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setPeriyot($Periyot)
    {
      $this->Periyot = $Periyot;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun1()
    {
      return $this->Gun1;
    }

    /**
     * @param boolean $Gun1
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun1($Gun1)
    {
      $this->Gun1 = $Gun1;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun2()
    {
      return $this->Gun2;
    }

    /**
     * @param boolean $Gun2
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun2($Gun2)
    {
      $this->Gun2 = $Gun2;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun3()
    {
      return $this->Gun3;
    }

    /**
     * @param boolean $Gun3
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun3($Gun3)
    {
      $this->Gun3 = $Gun3;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun4()
    {
      return $this->Gun4;
    }

    /**
     * @param boolean $Gun4
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun4($Gun4)
    {
      $this->Gun4 = $Gun4;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun5()
    {
      return $this->Gun5;
    }

    /**
     * @param boolean $Gun5
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun5($Gun5)
    {
      $this->Gun5 = $Gun5;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun6()
    {
      return $this->Gun6;
    }

    /**
     * @param boolean $Gun6
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun6($Gun6)
    {
      $this->Gun6 = $Gun6;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGun7()
    {
      return $this->Gun7;
    }

    /**
     * @param boolean $Gun7
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setGun7($Gun7)
    {
      $this->Gun7 = $Gun7;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz()
    {
      return $this->OrtalamaHiz;
    }

    /**
     * @param float $OrtalamaHiz
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setOrtalamaHiz($OrtalamaHiz)
    {
      $this->OrtalamaHiz = $OrtalamaHiz;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKalkisSaat()
    {
      if ($this->KalkisSaat == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KalkisSaat);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KalkisSaat
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setKalkisSaat(\DateTime $KalkisSaat)
    {
      $this->KalkisSaat = $KalkisSaat->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getKmBirimFiyat()
    {
      return $this->KmBirimFiyat;
    }

    /**
     * @param float $KmBirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setKmBirimFiyat($KmBirimFiyat)
    {
      $this->KmBirimFiyat = $KmBirimFiyat;
      return $this;
    }

    /**
     * @return float
     */
    public function getSeferAyakTutar()
    {
      return $this->SeferAyakTutar;
    }

    /**
     * @param float $SeferAyakTutar
     * @return \FurkanMeclis\SuratKargo\Data\KHat
     */
    public function setSeferAyakTutar($SeferAyakTutar)
    {
      $this->SeferAyakTutar = $SeferAyakTutar;
      return $this;
    }

}
