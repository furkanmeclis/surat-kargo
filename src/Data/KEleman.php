<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEleman extends Entity
{

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var int $Gorev
     */
    protected $Gorev = null;

    /**
     * @var KSubePointer $Subesi
     */
    protected $Subesi = null;

    /**
     * @var KHatNoktaPointer $HatNokta
     */
    protected $HatNokta = null;

    /**
     * @var \DateTime $BaslangicTarih
     */
    protected $BaslangicTarih = null;

    /**
     * @var \DateTime $BitisTarih
     */
    protected $BitisTarih = null;

    /**
     * @var string $Adres
     */
    protected $Adres = null;

    /**
     * @var string $Telefon
     */
    protected $Telefon = null;

    /**
     * @var KElemanDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var int $SP_KullaniciObjId
     */
    protected $SP_KullaniciObjId = null;

    /**
     * @var string $SicilNo
     */
    protected $SicilNo = null;

    /**
     * @var string $KuryeSifre
     */
    protected $KuryeSifre = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Gorev
     * @param \DateTime $BaslangicTarih
     * @param \DateTime $BitisTarih
     * @param KElemanDurum $Durum
     * @param int $SP_KullaniciObjId
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Gorev, \DateTime $BaslangicTarih, \DateTime $BitisTarih, $Durum, $SP_KullaniciObjId)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Gorev = $Gorev;
      $this->BaslangicTarih = $BaslangicTarih->format(\DateTime::ATOM);
      $this->BitisTarih = $BitisTarih->format(\DateTime::ATOM);
      $this->Durum = $Durum;
      $this->SP_KullaniciObjId = $SP_KullaniciObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
      return $this;
    }

    /**
     * @return int
     */
    public function getGorev()
    {
      return $this->Gorev;
    }

    /**
     * @param int $Gorev
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setGorev($Gorev)
    {
      $this->Gorev = $Gorev;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSubesi()
    {
      return $this->Subesi;
    }

    /**
     * @param KSubePointer $Subesi
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setSubesi($Subesi)
    {
      $this->Subesi = $Subesi;
      return $this;
    }

    /**
     * @return KHatNoktaPointer
     */
    public function getHatNokta()
    {
      return $this->HatNokta;
    }

    /**
     * @param KHatNoktaPointer $HatNokta
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setHatNokta($HatNokta)
    {
      $this->HatNokta = $HatNokta;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBaslangicTarih()
    {
      if ($this->BaslangicTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BaslangicTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BaslangicTarih
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setBaslangicTarih(\DateTime $BaslangicTarih)
    {
      $this->BaslangicTarih = $BaslangicTarih->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBitisTarih()
    {
      if ($this->BitisTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BitisTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BitisTarih
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setBitisTarih(\DateTime $BitisTarih)
    {
      $this->BitisTarih = $BitisTarih->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setAdres($Adres)
    {
      $this->Adres = $Adres;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setTelefon($Telefon)
    {
      $this->Telefon = $Telefon;
      return $this;
    }

    /**
     * @return KElemanDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KElemanDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setSP_KullaniciObjId($SP_KullaniciObjId)
    {
      $this->SP_KullaniciObjId = $SP_KullaniciObjId;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setSicilNo($SicilNo)
    {
      $this->SicilNo = $SicilNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEleman
     */
    public function setKuryeSifre($KuryeSifre)
    {
      $this->KuryeSifre = $KuryeSifre;
      return $this;
    }

}
