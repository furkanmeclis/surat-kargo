<?php

namespace FurkanMeclis\SuratKargo\Data;

class Kullanici extends Entity
{

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

    /**
     * @var string $PersonelNo
     */
    protected $PersonelNo = null;

    /**
     * @var string $CepTelefonu
     */
    protected $CepTelefonu = null;

    /**
     * @var int $SatanPersonel_ObjId
     */
    protected $SatanPersonel_ObjId = null;

    /**
     * @var int $AlanPersonel_ObjId
     */
    protected $AlanPersonel_ObjId = null;

    /**
     * @var int $AktifIsYeri_ObjId
     */
    protected $AktifIsYeri_ObjId = null;

    /**
     * @var SirketPointer $AktifSirketi
     */
    protected $AktifSirketi = null;

    /**
     * @var int $AktifDepo_ObjId
     */
    protected $AktifDepo_ObjId = null;

    /**
     * @var boolean $OzelDepoFiltresiUygulanir
     */
    protected $OzelDepoFiltresiUygulanir = null;

    /**
     * @var int $GenelGrup_ObjId
     */
    protected $GenelGrup_ObjId = null;

    /**
     * @var int $TicariIslemGrubu_ObjId
     */
    protected $TicariIslemGrubu_ObjId = null;

    /**
     * @var int $EkGrup1_ObjId
     */
    protected $EkGrup1_ObjId = null;

    /**
     * @var int $EkGrup2_ObjId
     */
    protected $EkGrup2_ObjId = null;

    /**
     * @var int $SatisOzelGrup_ObjId
     */
    protected $SatisOzelGrup_ObjId = null;

    /**
     * @var string $MusteriTemsilcisiEmail
     */
    protected $MusteriTemsilcisiEmail = null;

    /**
     * @var int $RefCariHesabi_ObjId
     */
    protected $RefCariHesabi_ObjId = null;

    /**
     * @var boolean $B2CSozlesmesiOnaylandi
     */
    protected $B2CSozlesmesiOnaylandi = null;

    /**
     * @var \DateTime $SonGirisZamani
     */
    protected $SonGirisZamani = null;

    /**
     * @var int $KullaniciTipi
     */
    protected $KullaniciTipi = null;

    /**
     * @var string $RefCariHesabi_Adi
     */
    protected $RefCariHesabi_Adi = null;

    /**
     * @var string $Login
     */
    protected $Login = null;

    /**
     * @var string $TamAdi
     */
    protected $TamAdi = null;

    /**
     * @var string $TamAdiWithLogin
     */
    protected $TamAdiWithLogin = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $SatanPersonel_ObjId
     * @param int $AlanPersonel_ObjId
     * @param int $AktifIsYeri_ObjId
     * @param int $AktifDepo_ObjId
     * @param boolean $OzelDepoFiltresiUygulanir
     * @param int $GenelGrup_ObjId
     * @param int $TicariIslemGrubu_ObjId
     * @param int $EkGrup1_ObjId
     * @param int $EkGrup2_ObjId
     * @param int $SatisOzelGrup_ObjId
     * @param int $RefCariHesabi_ObjId
     * @param boolean $B2CSozlesmesiOnaylandi
     * @param \DateTime $SonGirisZamani
     * @param int $KullaniciTipi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $SatanPersonel_ObjId, $AlanPersonel_ObjId, $AktifIsYeri_ObjId, $AktifDepo_ObjId, $OzelDepoFiltresiUygulanir, $GenelGrup_ObjId, $TicariIslemGrubu_ObjId, $EkGrup1_ObjId, $EkGrup2_ObjId, $SatisOzelGrup_ObjId, $RefCariHesabi_ObjId, $B2CSozlesmesiOnaylandi, \DateTime $SonGirisZamani, $KullaniciTipi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->SatanPersonel_ObjId = $SatanPersonel_ObjId;
      $this->AlanPersonel_ObjId = $AlanPersonel_ObjId;
      $this->AktifIsYeri_ObjId = $AktifIsYeri_ObjId;
      $this->AktifDepo_ObjId = $AktifDepo_ObjId;
      $this->OzelDepoFiltresiUygulanir = $OzelDepoFiltresiUygulanir;
      $this->GenelGrup_ObjId = $GenelGrup_ObjId;
      $this->TicariIslemGrubu_ObjId = $TicariIslemGrubu_ObjId;
      $this->EkGrup1_ObjId = $EkGrup1_ObjId;
      $this->EkGrup2_ObjId = $EkGrup2_ObjId;
      $this->SatisOzelGrup_ObjId = $SatisOzelGrup_ObjId;
      $this->RefCariHesabi_ObjId = $RefCariHesabi_ObjId;
      $this->B2CSozlesmesiOnaylandi = $B2CSozlesmesiOnaylandi;
      $this->SonGirisZamani = $SonGirisZamani->format(\DateTime::ATOM);
      $this->KullaniciTipi = $KullaniciTipi;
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
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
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
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
      return $this;
    }

    /**
     * @return string
     */
    public function getPersonelNo()
    {
      return $this->PersonelNo;
    }

    /**
     * @param string $PersonelNo
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setPersonelNo($PersonelNo)
    {
      $this->PersonelNo = $PersonelNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setCepTelefonu($CepTelefonu)
    {
      $this->CepTelefonu = $CepTelefonu;
      return $this;
    }

    /**
     * @return int
     */
    public function getSatanPersonel_ObjId()
    {
      return $this->SatanPersonel_ObjId;
    }

    /**
     * @param int $SatanPersonel_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setSatanPersonel_ObjId($SatanPersonel_ObjId)
    {
      $this->SatanPersonel_ObjId = $SatanPersonel_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getAlanPersonel_ObjId()
    {
      return $this->AlanPersonel_ObjId;
    }

    /**
     * @param int $AlanPersonel_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setAlanPersonel_ObjId($AlanPersonel_ObjId)
    {
      $this->AlanPersonel_ObjId = $AlanPersonel_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getAktifIsYeri_ObjId()
    {
      return $this->AktifIsYeri_ObjId;
    }

    /**
     * @param int $AktifIsYeri_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setAktifIsYeri_ObjId($AktifIsYeri_ObjId)
    {
      $this->AktifIsYeri_ObjId = $AktifIsYeri_ObjId;
      return $this;
    }

    /**
     * @return SirketPointer
     */
    public function getAktifSirketi()
    {
      return $this->AktifSirketi;
    }

    /**
     * @param SirketPointer $AktifSirketi
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setAktifSirketi($AktifSirketi)
    {
      $this->AktifSirketi = $AktifSirketi;
      return $this;
    }

    /**
     * @return int
     */
    public function getAktifDepo_ObjId()
    {
      return $this->AktifDepo_ObjId;
    }

    /**
     * @param int $AktifDepo_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setAktifDepo_ObjId($AktifDepo_ObjId)
    {
      $this->AktifDepo_ObjId = $AktifDepo_ObjId;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getOzelDepoFiltresiUygulanir()
    {
      return $this->OzelDepoFiltresiUygulanir;
    }

    /**
     * @param boolean $OzelDepoFiltresiUygulanir
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setOzelDepoFiltresiUygulanir($OzelDepoFiltresiUygulanir)
    {
      $this->OzelDepoFiltresiUygulanir = $OzelDepoFiltresiUygulanir;
      return $this;
    }

    /**
     * @return int
     */
    public function getGenelGrup_ObjId()
    {
      return $this->GenelGrup_ObjId;
    }

    /**
     * @param int $GenelGrup_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setGenelGrup_ObjId($GenelGrup_ObjId)
    {
      $this->GenelGrup_ObjId = $GenelGrup_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getTicariIslemGrubu_ObjId()
    {
      return $this->TicariIslemGrubu_ObjId;
    }

    /**
     * @param int $TicariIslemGrubu_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setTicariIslemGrubu_ObjId($TicariIslemGrubu_ObjId)
    {
      $this->TicariIslemGrubu_ObjId = $TicariIslemGrubu_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getEkGrup1_ObjId()
    {
      return $this->EkGrup1_ObjId;
    }

    /**
     * @param int $EkGrup1_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setEkGrup1_ObjId($EkGrup1_ObjId)
    {
      $this->EkGrup1_ObjId = $EkGrup1_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getEkGrup2_ObjId()
    {
      return $this->EkGrup2_ObjId;
    }

    /**
     * @param int $EkGrup2_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setEkGrup2_ObjId($EkGrup2_ObjId)
    {
      $this->EkGrup2_ObjId = $EkGrup2_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getSatisOzelGrup_ObjId()
    {
      return $this->SatisOzelGrup_ObjId;
    }

    /**
     * @param int $SatisOzelGrup_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setSatisOzelGrup_ObjId($SatisOzelGrup_ObjId)
    {
      $this->SatisOzelGrup_ObjId = $SatisOzelGrup_ObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriTemsilcisiEmail()
    {
      return $this->MusteriTemsilcisiEmail;
    }

    /**
     * @param string $MusteriTemsilcisiEmail
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setMusteriTemsilcisiEmail($MusteriTemsilcisiEmail)
    {
      $this->MusteriTemsilcisiEmail = $MusteriTemsilcisiEmail;
      return $this;
    }

    /**
     * @return int
     */
    public function getRefCariHesabi_ObjId()
    {
      return $this->RefCariHesabi_ObjId;
    }

    /**
     * @param int $RefCariHesabi_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setRefCariHesabi_ObjId($RefCariHesabi_ObjId)
    {
      $this->RefCariHesabi_ObjId = $RefCariHesabi_ObjId;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getB2CSozlesmesiOnaylandi()
    {
      return $this->B2CSozlesmesiOnaylandi;
    }

    /**
     * @param boolean $B2CSozlesmesiOnaylandi
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setB2CSozlesmesiOnaylandi($B2CSozlesmesiOnaylandi)
    {
      $this->B2CSozlesmesiOnaylandi = $B2CSozlesmesiOnaylandi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSonGirisZamani()
    {
      if ($this->SonGirisZamani == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SonGirisZamani);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SonGirisZamani
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setSonGirisZamani(\DateTime $SonGirisZamani)
    {
      $this->SonGirisZamani = $SonGirisZamani->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getKullaniciTipi()
    {
      return $this->KullaniciTipi;
    }

    /**
     * @param int $KullaniciTipi
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setKullaniciTipi($KullaniciTipi)
    {
      $this->KullaniciTipi = $KullaniciTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getRefCariHesabi_Adi()
    {
      return $this->RefCariHesabi_Adi;
    }

    /**
     * @param string $RefCariHesabi_Adi
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setRefCariHesabi_Adi($RefCariHesabi_Adi)
    {
      $this->RefCariHesabi_Adi = $RefCariHesabi_Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getLogin()
    {
      return $this->Login;
    }

    /**
     * @param string $Login
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setLogin($Login)
    {
      $this->Login = $Login;
      return $this;
    }

    /**
     * @return string
     */
    public function getTamAdi()
    {
      return $this->TamAdi;
    }

    /**
     * @param string $TamAdi
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setTamAdi($TamAdi)
    {
      $this->TamAdi = $TamAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTamAdiWithLogin()
    {
      return $this->TamAdiWithLogin;
    }

    /**
     * @param string $TamAdiWithLogin
     * @return \FurkanMeclis\SuratKargo\Data\Kullanici
     */
    public function setTamAdiWithLogin($TamAdiWithLogin)
    {
      $this->TamAdiWithLogin = $TamAdiWithLogin;
      return $this;
    }

}
