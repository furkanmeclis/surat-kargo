<?php

namespace FurkanMeclis\SuratKargo\Data;

class KHatNokta extends Entity
{

    /**
     * @var float $SiraNo
     */
    protected $SiraNo = null;

    /**
     * @var KSubePointer $SubeNokta
     */
    protected $SubeNokta = null;

    /**
     * @var KSevkAdresPointer $SevkNokta
     */
    protected $SevkNokta = null;

    /**
     * @var KHatPointer $Hat
     */
    protected $Hat = null;

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var float $Mesafe
     */
    protected $Mesafe = null;

    /**
     * @var float $OrtalamaHiz
     */
    protected $OrtalamaHiz = null;

    /**
     * @var float $OrtalamaHiz01
     */
    protected $OrtalamaHiz01 = null;

    /**
     * @var float $OrtalamaHiz02
     */
    protected $OrtalamaHiz02 = null;

    /**
     * @var float $OrtalamaHiz03
     */
    protected $OrtalamaHiz03 = null;

    /**
     * @var float $OrtalamaHiz04
     */
    protected $OrtalamaHiz04 = null;

    /**
     * @var float $OrtalamaHiz05
     */
    protected $OrtalamaHiz05 = null;

    /**
     * @var float $OrtalamaHiz06
     */
    protected $OrtalamaHiz06 = null;

    /**
     * @var float $OrtalamaHiz07
     */
    protected $OrtalamaHiz07 = null;

    /**
     * @var float $OrtalamaHiz08
     */
    protected $OrtalamaHiz08 = null;

    /**
     * @var float $OrtalamaHiz09
     */
    protected $OrtalamaHiz09 = null;

    /**
     * @var float $OrtalamaHiz10
     */
    protected $OrtalamaHiz10 = null;

    /**
     * @var float $OrtalamaHiz11
     */
    protected $OrtalamaHiz11 = null;

    /**
     * @var float $OrtalamaHiz12
     */
    protected $OrtalamaHiz12 = null;

    /**
     * @var \DateTime $VarisSaat
     */
    protected $VarisSaat = null;

    /**
     * @var \DateTime $KalkisSaat
     */
    protected $KalkisSaat = null;

    /**
     * @var float $BeklemeSuresi
     */
    protected $BeklemeSuresi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $SiraNo
     * @param float $Mesafe
     * @param float $OrtalamaHiz
     * @param float $OrtalamaHiz01
     * @param float $OrtalamaHiz02
     * @param float $OrtalamaHiz03
     * @param float $OrtalamaHiz04
     * @param float $OrtalamaHiz05
     * @param float $OrtalamaHiz06
     * @param float $OrtalamaHiz07
     * @param float $OrtalamaHiz08
     * @param float $OrtalamaHiz09
     * @param float $OrtalamaHiz10
     * @param float $OrtalamaHiz11
     * @param float $OrtalamaHiz12
     * @param \DateTime $VarisSaat
     * @param \DateTime $KalkisSaat
     * @param float $BeklemeSuresi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $SiraNo, $Mesafe, $OrtalamaHiz, $OrtalamaHiz01, $OrtalamaHiz02, $OrtalamaHiz03, $OrtalamaHiz04, $OrtalamaHiz05, $OrtalamaHiz06, $OrtalamaHiz07, $OrtalamaHiz08, $OrtalamaHiz09, $OrtalamaHiz10, $OrtalamaHiz11, $OrtalamaHiz12, \DateTime $VarisSaat, \DateTime $KalkisSaat, $BeklemeSuresi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->SiraNo = $SiraNo;
      $this->Mesafe = $Mesafe;
      $this->OrtalamaHiz = $OrtalamaHiz;
      $this->OrtalamaHiz01 = $OrtalamaHiz01;
      $this->OrtalamaHiz02 = $OrtalamaHiz02;
      $this->OrtalamaHiz03 = $OrtalamaHiz03;
      $this->OrtalamaHiz04 = $OrtalamaHiz04;
      $this->OrtalamaHiz05 = $OrtalamaHiz05;
      $this->OrtalamaHiz06 = $OrtalamaHiz06;
      $this->OrtalamaHiz07 = $OrtalamaHiz07;
      $this->OrtalamaHiz08 = $OrtalamaHiz08;
      $this->OrtalamaHiz09 = $OrtalamaHiz09;
      $this->OrtalamaHiz10 = $OrtalamaHiz10;
      $this->OrtalamaHiz11 = $OrtalamaHiz11;
      $this->OrtalamaHiz12 = $OrtalamaHiz12;
      $this->VarisSaat = $VarisSaat->format(\DateTime::ATOM);
      $this->KalkisSaat = $KalkisSaat->format(\DateTime::ATOM);
      $this->BeklemeSuresi = $BeklemeSuresi;
    }

    /**
     * @return float
     */
    public function getSiraNo()
    {
      return $this->SiraNo;
    }

    /**
     * @param float $SiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setSiraNo($SiraNo)
    {
      $this->SiraNo = $SiraNo;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSubeNokta()
    {
      return $this->SubeNokta;
    }

    /**
     * @param KSubePointer $SubeNokta
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setSubeNokta($SubeNokta)
    {
      $this->SubeNokta = $SubeNokta;
      return $this;
    }

    /**
     * @return KSevkAdresPointer
     */
    public function getSevkNokta()
    {
      return $this->SevkNokta;
    }

    /**
     * @param KSevkAdresPointer $SevkNokta
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setSevkNokta($SevkNokta)
    {
      $this->SevkNokta = $SevkNokta;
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
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setHat($Hat)
    {
      $this->Hat = $Hat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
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
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setMesafe($Mesafe)
    {
      $this->Mesafe = $Mesafe;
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
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz($OrtalamaHiz)
    {
      $this->OrtalamaHiz = $OrtalamaHiz;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz01()
    {
      return $this->OrtalamaHiz01;
    }

    /**
     * @param float $OrtalamaHiz01
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz01($OrtalamaHiz01)
    {
      $this->OrtalamaHiz01 = $OrtalamaHiz01;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz02()
    {
      return $this->OrtalamaHiz02;
    }

    /**
     * @param float $OrtalamaHiz02
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz02($OrtalamaHiz02)
    {
      $this->OrtalamaHiz02 = $OrtalamaHiz02;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz03()
    {
      return $this->OrtalamaHiz03;
    }

    /**
     * @param float $OrtalamaHiz03
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz03($OrtalamaHiz03)
    {
      $this->OrtalamaHiz03 = $OrtalamaHiz03;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz04()
    {
      return $this->OrtalamaHiz04;
    }

    /**
     * @param float $OrtalamaHiz04
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz04($OrtalamaHiz04)
    {
      $this->OrtalamaHiz04 = $OrtalamaHiz04;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz05()
    {
      return $this->OrtalamaHiz05;
    }

    /**
     * @param float $OrtalamaHiz05
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz05($OrtalamaHiz05)
    {
      $this->OrtalamaHiz05 = $OrtalamaHiz05;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz06()
    {
      return $this->OrtalamaHiz06;
    }

    /**
     * @param float $OrtalamaHiz06
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz06($OrtalamaHiz06)
    {
      $this->OrtalamaHiz06 = $OrtalamaHiz06;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz07()
    {
      return $this->OrtalamaHiz07;
    }

    /**
     * @param float $OrtalamaHiz07
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz07($OrtalamaHiz07)
    {
      $this->OrtalamaHiz07 = $OrtalamaHiz07;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz08()
    {
      return $this->OrtalamaHiz08;
    }

    /**
     * @param float $OrtalamaHiz08
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz08($OrtalamaHiz08)
    {
      $this->OrtalamaHiz08 = $OrtalamaHiz08;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz09()
    {
      return $this->OrtalamaHiz09;
    }

    /**
     * @param float $OrtalamaHiz09
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz09($OrtalamaHiz09)
    {
      $this->OrtalamaHiz09 = $OrtalamaHiz09;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz10()
    {
      return $this->OrtalamaHiz10;
    }

    /**
     * @param float $OrtalamaHiz10
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz10($OrtalamaHiz10)
    {
      $this->OrtalamaHiz10 = $OrtalamaHiz10;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz11()
    {
      return $this->OrtalamaHiz11;
    }

    /**
     * @param float $OrtalamaHiz11
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz11($OrtalamaHiz11)
    {
      $this->OrtalamaHiz11 = $OrtalamaHiz11;
      return $this;
    }

    /**
     * @return float
     */
    public function getOrtalamaHiz12()
    {
      return $this->OrtalamaHiz12;
    }

    /**
     * @param float $OrtalamaHiz12
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setOrtalamaHiz12($OrtalamaHiz12)
    {
      $this->OrtalamaHiz12 = $OrtalamaHiz12;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getVarisSaat()
    {
      if ($this->VarisSaat == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->VarisSaat);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $VarisSaat
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setVarisSaat(\DateTime $VarisSaat)
    {
      $this->VarisSaat = $VarisSaat->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setKalkisSaat(\DateTime $KalkisSaat)
    {
      $this->KalkisSaat = $KalkisSaat->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getBeklemeSuresi()
    {
      return $this->BeklemeSuresi;
    }

    /**
     * @param float $BeklemeSuresi
     * @return \FurkanMeclis\SuratKargo\Data\KHatNokta
     */
    public function setBeklemeSuresi($BeklemeSuresi)
    {
      $this->BeklemeSuresi = $BeklemeSuresi;
      return $this;
    }

}
