<?php

namespace FurkanMeclis\SuratKargo\Data;

class EFaturaCariHesabi extends SerendipEntity
{

    /**
     * @var CariHesabiPointer $CariHesabi
     */
    protected $CariHesabi = null;

    /**
     * @var \DateTime $EFaturaBaslangicTarihi
     */
    protected $EFaturaBaslangicTarihi = null;

    /**
     * @var \DateTime $EtiketGuncellemeTarihi
     */
    protected $EtiketGuncellemeTarihi = null;

    /**
     * @var \DateTime $EFaturaBitisTarihi
     */
    protected $EFaturaBitisTarihi = null;

    /**
     * @var EFaturaSenaryosu $Senaryo
     */
    protected $Senaryo = null;

    /**
     * @var string $EFaturaCariUnvani
     */
    protected $EFaturaCariUnvani = null;

    /**
     * @var string $EFaturaKurumTipi
     */
    protected $EFaturaKurumTipi = null;

    /**
     * @var boolean $GrupluEFaturaHazirla
     */
    protected $GrupluEFaturaHazirla = null;

    /**
     * @var boolean $SiparisBilgisiEkle
     */
    protected $SiparisBilgisiEkle = null;

    /**
     * @var boolean $IrsaliyeBilgisiEkle
     */
    protected $IrsaliyeBilgisiEkle = null;

    /**
     * @var boolean $KarsiFirmayaSubeNoGoster
     */
    protected $KarsiFirmayaSubeNoGoster = null;

    /**
     * @var boolean $GelenEFaturaKontrolundenMuaf
     */
    protected $GelenEFaturaKontrolundenMuaf = null;

    /**
     * @var string $GelenEFaturaKontrolundenMuafAciklamasi
     */
    protected $GelenEFaturaKontrolundenMuafAciklamasi = null;

    /**
     * @var string $XsltDosyalari
     */
    protected $XsltDosyalari = null;

    /**
     * @var string $EFaturaEPostaGonderenKullanici
     */
    protected $EFaturaEPostaGonderenKullanici = null;

    /**
     * @var string $EFaturaEPostaCC
     */
    protected $EFaturaEPostaCC = null;

    /**
     * @var string $PostaKutusuAlias
     */
    protected $PostaKutusuAlias = null;

    /**
     * @var boolean $EFaturaEPostaGonderenMevcutKullaniciMi
     */
    protected $EFaturaEPostaGonderenMevcutKullaniciMi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $EFaturaBaslangicTarihi
     * @param \DateTime $EtiketGuncellemeTarihi
     * @param \DateTime $EFaturaBitisTarihi
     * @param EFaturaSenaryosu $Senaryo
     * @param boolean $GrupluEFaturaHazirla
     * @param boolean $SiparisBilgisiEkle
     * @param boolean $IrsaliyeBilgisiEkle
     * @param boolean $KarsiFirmayaSubeNoGoster
     * @param boolean $GelenEFaturaKontrolundenMuaf
     * @param boolean $EFaturaEPostaGonderenMevcutKullaniciMi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $EFaturaBaslangicTarihi, \DateTime $EtiketGuncellemeTarihi, \DateTime $EFaturaBitisTarihi, $Senaryo, $GrupluEFaturaHazirla, $SiparisBilgisiEkle, $IrsaliyeBilgisiEkle, $KarsiFirmayaSubeNoGoster, $GelenEFaturaKontrolundenMuaf, $EFaturaEPostaGonderenMevcutKullaniciMi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->EFaturaBaslangicTarihi = $EFaturaBaslangicTarihi->format(\DateTime::ATOM);
      $this->EtiketGuncellemeTarihi = $EtiketGuncellemeTarihi->format(\DateTime::ATOM);
      $this->EFaturaBitisTarihi = $EFaturaBitisTarihi->format(\DateTime::ATOM);
      $this->Senaryo = $Senaryo;
      $this->GrupluEFaturaHazirla = $GrupluEFaturaHazirla;
      $this->SiparisBilgisiEkle = $SiparisBilgisiEkle;
      $this->IrsaliyeBilgisiEkle = $IrsaliyeBilgisiEkle;
      $this->KarsiFirmayaSubeNoGoster = $KarsiFirmayaSubeNoGoster;
      $this->GelenEFaturaKontrolundenMuaf = $GelenEFaturaKontrolundenMuaf;
      $this->EFaturaEPostaGonderenMevcutKullaniciMi = $EFaturaEPostaGonderenMevcutKullaniciMi;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getCariHesabi()
    {
      return $this->CariHesabi;
    }

    /**
     * @param CariHesabiPointer $CariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setCariHesabi($CariHesabi)
    {
      $this->CariHesabi = $CariHesabi;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEFaturaBaslangicTarihi()
    {
      if ($this->EFaturaBaslangicTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EFaturaBaslangicTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EFaturaBaslangicTarihi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaBaslangicTarihi(\DateTime $EFaturaBaslangicTarihi)
    {
      $this->EFaturaBaslangicTarihi = $EFaturaBaslangicTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEtiketGuncellemeTarihi()
    {
      if ($this->EtiketGuncellemeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EtiketGuncellemeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EtiketGuncellemeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEtiketGuncellemeTarihi(\DateTime $EtiketGuncellemeTarihi)
    {
      $this->EtiketGuncellemeTarihi = $EtiketGuncellemeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEFaturaBitisTarihi()
    {
      if ($this->EFaturaBitisTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EFaturaBitisTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EFaturaBitisTarihi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaBitisTarihi(\DateTime $EFaturaBitisTarihi)
    {
      $this->EFaturaBitisTarihi = $EFaturaBitisTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return EFaturaSenaryosu
     */
    public function getSenaryo()
    {
      return $this->Senaryo;
    }

    /**
     * @param EFaturaSenaryosu $Senaryo
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setSenaryo($Senaryo)
    {
      $this->Senaryo = $Senaryo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEFaturaCariUnvani()
    {
      return $this->EFaturaCariUnvani;
    }

    /**
     * @param string $EFaturaCariUnvani
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaCariUnvani($EFaturaCariUnvani)
    {
      $this->EFaturaCariUnvani = $EFaturaCariUnvani;
      return $this;
    }

    /**
     * @return string
     */
    public function getEFaturaKurumTipi()
    {
      return $this->EFaturaKurumTipi;
    }

    /**
     * @param string $EFaturaKurumTipi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaKurumTipi($EFaturaKurumTipi)
    {
      $this->EFaturaKurumTipi = $EFaturaKurumTipi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGrupluEFaturaHazirla()
    {
      return $this->GrupluEFaturaHazirla;
    }

    /**
     * @param boolean $GrupluEFaturaHazirla
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setGrupluEFaturaHazirla($GrupluEFaturaHazirla)
    {
      $this->GrupluEFaturaHazirla = $GrupluEFaturaHazirla;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSiparisBilgisiEkle()
    {
      return $this->SiparisBilgisiEkle;
    }

    /**
     * @param boolean $SiparisBilgisiEkle
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setSiparisBilgisiEkle($SiparisBilgisiEkle)
    {
      $this->SiparisBilgisiEkle = $SiparisBilgisiEkle;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIrsaliyeBilgisiEkle()
    {
      return $this->IrsaliyeBilgisiEkle;
    }

    /**
     * @param boolean $IrsaliyeBilgisiEkle
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setIrsaliyeBilgisiEkle($IrsaliyeBilgisiEkle)
    {
      $this->IrsaliyeBilgisiEkle = $IrsaliyeBilgisiEkle;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKarsiFirmayaSubeNoGoster()
    {
      return $this->KarsiFirmayaSubeNoGoster;
    }

    /**
     * @param boolean $KarsiFirmayaSubeNoGoster
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setKarsiFirmayaSubeNoGoster($KarsiFirmayaSubeNoGoster)
    {
      $this->KarsiFirmayaSubeNoGoster = $KarsiFirmayaSubeNoGoster;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getGelenEFaturaKontrolundenMuaf()
    {
      return $this->GelenEFaturaKontrolundenMuaf;
    }

    /**
     * @param boolean $GelenEFaturaKontrolundenMuaf
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setGelenEFaturaKontrolundenMuaf($GelenEFaturaKontrolundenMuaf)
    {
      $this->GelenEFaturaKontrolundenMuaf = $GelenEFaturaKontrolundenMuaf;
      return $this;
    }

    /**
     * @return string
     */
    public function getGelenEFaturaKontrolundenMuafAciklamasi()
    {
      return $this->GelenEFaturaKontrolundenMuafAciklamasi;
    }

    /**
     * @param string $GelenEFaturaKontrolundenMuafAciklamasi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setGelenEFaturaKontrolundenMuafAciklamasi($GelenEFaturaKontrolundenMuafAciklamasi)
    {
      $this->GelenEFaturaKontrolundenMuafAciklamasi = $GelenEFaturaKontrolundenMuafAciklamasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getXsltDosyalari()
    {
      return $this->XsltDosyalari;
    }

    /**
     * @param string $XsltDosyalari
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setXsltDosyalari($XsltDosyalari)
    {
      $this->XsltDosyalari = $XsltDosyalari;
      return $this;
    }

    /**
     * @return string
     */
    public function getEFaturaEPostaGonderenKullanici()
    {
      return $this->EFaturaEPostaGonderenKullanici;
    }

    /**
     * @param string $EFaturaEPostaGonderenKullanici
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaEPostaGonderenKullanici($EFaturaEPostaGonderenKullanici)
    {
      $this->EFaturaEPostaGonderenKullanici = $EFaturaEPostaGonderenKullanici;
      return $this;
    }

    /**
     * @return string
     */
    public function getEFaturaEPostaCC()
    {
      return $this->EFaturaEPostaCC;
    }

    /**
     * @param string $EFaturaEPostaCC
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaEPostaCC($EFaturaEPostaCC)
    {
      $this->EFaturaEPostaCC = $EFaturaEPostaCC;
      return $this;
    }

    /**
     * @return string
     */
    public function getPostaKutusuAlias()
    {
      return $this->PostaKutusuAlias;
    }

    /**
     * @param string $PostaKutusuAlias
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setPostaKutusuAlias($PostaKutusuAlias)
    {
      $this->PostaKutusuAlias = $PostaKutusuAlias;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEFaturaEPostaGonderenMevcutKullaniciMi()
    {
      return $this->EFaturaEPostaGonderenMevcutKullaniciMi;
    }

    /**
     * @param boolean $EFaturaEPostaGonderenMevcutKullaniciMi
     * @return \FurkanMeclis\SuratKargo\Data\EFaturaCariHesabi
     */
    public function setEFaturaEPostaGonderenMevcutKullaniciMi($EFaturaEPostaGonderenMevcutKullaniciMi)
    {
      $this->EFaturaEPostaGonderenMevcutKullaniciMi = $EFaturaEPostaGonderenMevcutKullaniciMi;
      return $this;
    }

}
