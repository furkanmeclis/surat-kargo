<?php

namespace FurkanMeclis\SuratKargo\Data;

class KWebKullanici extends Entity
{

    /**
     * @var KCari $GonderenCari
     */
    protected $GonderenCari = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Soyadi
     */
    protected $Soyadi = null;

    /**
     * @var KWebGonderenDepartman $GonderenDepartman
     */
    protected $GonderenDepartman = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

    /**
     * @var string $Telefon
     */
    protected $Telefon = null;

    /**
     * @var string $CepTel
     */
    protected $CepTel = null;

    /**
     * @var string $KullaniciAdi
     */
    protected $KullaniciAdi = null;

    /**
     * @var boolean $WebPasswordReset
     */
    protected $WebPasswordReset = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $WebPasswordReset
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $WebPasswordReset)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->WebPasswordReset = $WebPasswordReset;
    }

    /**
     * @return KCari
     */
    public function getGonderenCari()
    {
      return $this->GonderenCari;
    }

    /**
     * @param KCari $GonderenCari
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setGonderenCari($GonderenCari)
    {
      $this->GonderenCari = $GonderenCari;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getSoyadi()
    {
      return $this->Soyadi;
    }

    /**
     * @param string $Soyadi
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setSoyadi($Soyadi)
    {
      $this->Soyadi = $Soyadi;
      return $this;
    }

    /**
     * @return KWebGonderenDepartman
     */
    public function getGonderenDepartman()
    {
      return $this->GonderenDepartman;
    }

    /**
     * @param KWebGonderenDepartman $GonderenDepartman
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setGonderenDepartman($GonderenDepartman)
    {
      $this->GonderenDepartman = $GonderenDepartman;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setTelefon($Telefon)
    {
      $this->Telefon = $Telefon;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setCepTel($CepTel)
    {
      $this->CepTel = $CepTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getKullaniciAdi()
    {
      return $this->KullaniciAdi;
    }

    /**
     * @param string $KullaniciAdi
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setKullaniciAdi($KullaniciAdi)
    {
      $this->KullaniciAdi = $KullaniciAdi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getWebPasswordReset()
    {
      return $this->WebPasswordReset;
    }

    /**
     * @param boolean $WebPasswordReset
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setWebPasswordReset($WebPasswordReset)
    {
      $this->WebPasswordReset = $WebPasswordReset;
      return $this;
    }

    /**
     * @return string
     */
    public function getSifre()
    {
      return $this->Sifre;
    }

    /**
     * @param string $Sifre
     * @return \FurkanMeclis\SuratKargo\Data\KWebKullanici
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

}
