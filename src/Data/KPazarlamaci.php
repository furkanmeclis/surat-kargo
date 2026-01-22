<?php

namespace FurkanMeclis\SuratKargo\Data;

class KPazarlamaci extends Entity
{

    /**
     * @var string $Firma
     */
    protected $Firma = null;

    /**
     * @var string $Unvan
     */
    protected $Unvan = null;

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var KCariPointer $SirketCarisi
     */
    protected $SirketCarisi = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

    /**
     * @var string $CepTel
     */
    protected $CepTel = null;

    /**
     * @var string $IsTel
     */
    protected $IsTel = null;

    /**
     * @var boolean $IsEmail
     */
    protected $IsEmail = null;

    /**
     * @var boolean $IsSms
     */
    protected $IsSms = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $IsEmail
     * @param boolean $IsSms
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $IsEmail, $IsSms)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->IsEmail = $IsEmail;
      $this->IsSms = $IsSms;
    }

    /**
     * @return string
     */
    public function getFirma()
    {
      return $this->Firma;
    }

    /**
     * @param string $Firma
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setFirma($Firma)
    {
      $this->Firma = $Firma;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setUnvan($Unvan)
    {
      $this->Unvan = $Unvan;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getSirketCarisi()
    {
      return $this->SirketCarisi;
    }

    /**
     * @param KCariPointer $SirketCarisi
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setSirketCarisi($SirketCarisi)
    {
      $this->SirketCarisi = $SirketCarisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getEmail()
    {
      return $this->Email;
    }

    /**
     * @param string $Email
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
      return $this;
    }

    /**
     * @return string
     */
    public function getCepTel()
    {
      return $this->CepTel;
    }

    /**
     * @param string $CepTel
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setCepTel($CepTel)
    {
      $this->CepTel = $CepTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getIsTel()
    {
      return $this->IsTel;
    }

    /**
     * @param string $IsTel
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setIsTel($IsTel)
    {
      $this->IsTel = $IsTel;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsEmail()
    {
      return $this->IsEmail;
    }

    /**
     * @param boolean $IsEmail
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setIsEmail($IsEmail)
    {
      $this->IsEmail = $IsEmail;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSms()
    {
      return $this->IsSms;
    }

    /**
     * @param boolean $IsSms
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setIsSms($IsSms)
    {
      $this->IsSms = $IsSms;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getSube()
    {
      return $this->Sube;
    }

    /**
     * @param KSubePointer $Sube
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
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
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaci
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

}
