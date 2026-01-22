<?php

namespace FurkanMeclis\SuratKargo\Data;

class BtcBMT extends SerendipEntity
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
     * @var string $Telefon1
     */
    protected $Telefon1 = null;

    /**
     * @var string $Telefon2
     */
    protected $Telefon2 = null;

    /**
     * @var string $CepTel
     */
    protected $CepTel = null;

    /**
     * @var string $Faks
     */
    protected $Faks = null;

    /**
     * @var string $EMail
     */
    protected $EMail = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var string $SerendipUserLogin
     */
    protected $SerendipUserLogin = null;

    /**
     * @var ArrayOfBtcBMTPazarlamaGrubu $PazarlamaGruplari
     */
    protected $PazarlamaGruplari = null;

    /**
     * @var KullaniciTipi $kullaniciTipi
     */
    protected $kullaniciTipi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KullaniciTipi $kullaniciTipi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $kullaniciTipi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->kullaniciTipi = $kullaniciTipi;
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
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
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
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefon1()
    {
      return $this->Telefon1;
    }

    /**
     * @param string $Telefon1
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setTelefon1($Telefon1)
    {
      $this->Telefon1 = $Telefon1;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefon2()
    {
      return $this->Telefon2;
    }

    /**
     * @param string $Telefon2
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setTelefon2($Telefon2)
    {
      $this->Telefon2 = $Telefon2;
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
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setCepTel($CepTel)
    {
      $this->CepTel = $CepTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getFaks()
    {
      return $this->Faks;
    }

    /**
     * @param string $Faks
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setFaks($Faks)
    {
      $this->Faks = $Faks;
      return $this;
    }

    /**
     * @return string
     */
    public function getEMail()
    {
      return $this->EMail;
    }

    /**
     * @param string $EMail
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setEMail($EMail)
    {
      $this->EMail = $EMail;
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
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getSerendipUserLogin()
    {
      return $this->SerendipUserLogin;
    }

    /**
     * @param string $SerendipUserLogin
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setSerendipUserLogin($SerendipUserLogin)
    {
      $this->SerendipUserLogin = $SerendipUserLogin;
      return $this;
    }

    /**
     * @return ArrayOfBtcBMTPazarlamaGrubu
     */
    public function getPazarlamaGruplari()
    {
      return $this->PazarlamaGruplari;
    }

    /**
     * @param ArrayOfBtcBMTPazarlamaGrubu $PazarlamaGruplari
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setPazarlamaGruplari($PazarlamaGruplari)
    {
      $this->PazarlamaGruplari = $PazarlamaGruplari;
      return $this;
    }

    /**
     * @return KullaniciTipi
     */
    public function getKullaniciTipi()
    {
      return $this->kullaniciTipi;
    }

    /**
     * @param KullaniciTipi $kullaniciTipi
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMT
     */
    public function setKullaniciTipi($kullaniciTipi)
    {
      $this->kullaniciTipi = $kullaniciTipi;
      return $this;
    }

}
