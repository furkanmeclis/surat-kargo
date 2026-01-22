<?php

namespace FurkanMeclis\SuratKargo\Data;

class KWebCari extends Entity
{

    /**
     * @var boolean $TelValidasyon
     */
    protected $TelValidasyon = null;

    /**
     * @var KCari $GonderenCari
     */
    protected $GonderenCari = null;

    /**
     * @var KCari $SerendipAliciCari
     */
    protected $SerendipAliciCari = null;

    /**
     * @var KAdres $SerendipAliciCariAdresi
     */
    protected $SerendipAliciCariAdresi = null;

    /**
     * @var KInterland $Il
     */
    protected $Il = null;

    /**
     * @var string $IlAdi
     */
    protected $IlAdi = null;

    /**
     * @var KInterland $Ilce
     */
    protected $Ilce = null;

    /**
     * @var string $IlceAdi
     */
    protected $IlceAdi = null;

    /**
     * @var KInterland $Mahalle
     */
    protected $Mahalle = null;

    /**
     * @var string $MahalleAdi
     */
    protected $MahalleAdi = null;

    /**
     * @var KInterland $Cadde
     */
    protected $Cadde = null;

    /**
     * @var string $CaddeAdi
     */
    protected $CaddeAdi = null;

    /**
     * @var KInterland $Sokak
     */
    protected $Sokak = null;

    /**
     * @var string $SokakAdi
     */
    protected $SokakAdi = null;

    /**
     * @var string $Adres
     */
    protected $Adres = null;

    /**
     * @var string $SadeceAdresTextBox
     */
    protected $SadeceAdresTextBox = null;

    /**
     * @var string $CepTel
     */
    protected $CepTel = null;

    /**
     * @var string $IsTel
     */
    protected $IsTel = null;

    /**
     * @var string $EvTel
     */
    protected $EvTel = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

    /**
     * @var string $VergiDaire
     */
    protected $VergiDaire = null;

    /**
     * @var string $VergiNo
     */
    protected $VergiNo = null;

    /**
     * @var string $Unvan
     */
    protected $Unvan = null;

    /**
     * @var string $AliciKodu
     */
    protected $AliciKodu = null;

    /**
     * @var string $BayiNo
     */
    protected $BayiNo = null;

    /**
     * @var KWebKullanici $Kullanici
     */
    protected $Kullanici = null;

    /**
     * @var KWebCarininGelisSekli $CarininGelisSekli
     */
    protected $CarininGelisSekli = null;

    /**
     * @var boolean $IsYonlendirmeGormus
     */
    protected $IsYonlendirmeGormus = null;

    /**
     * @var int $AliciCariAdi
     */
    protected $AliciCariAdi = null;

    /**
     * @var int $AliciAdresi
     */
    protected $AliciAdresi = null;

    /**
     * @var boolean $ForceIlIlceOku
     */
    protected $ForceIlIlceOku = null;

    /**
     * @var int $LojistikCariSevkAdresiObjId
     */
    protected $LojistikCariSevkAdresiObjId = null;

    /**
     * @var string $LojistikSirketKodu
     */
    protected $LojistikSirketKodu = null;

    /**
     * @var int $LojistikCariSevkAktarimTuru
     */
    protected $LojistikCariSevkAktarimTuru = null;

    /**
     * @var int $BilgiTipi
     */
    protected $BilgiTipi = null;

    /**
     * @var string $XCoor
     */
    protected $XCoor = null;

    /**
     * @var string $YCoor
     */
    protected $YCoor = null;

    /**
     * @var string $TespitTipi
     */
    protected $TespitTipi = null;

    /**
     * @var string $VarisMerkezi
     */
    protected $VarisMerkezi = null;

    /**
     * @var string $VarisAktarma
     */
    protected $VarisAktarma = null;

    /**
     * @var string $KapiNo
     */
    protected $KapiNo = null;

    /**
     * @var string $HaneNo
     */
    protected $HaneNo = null;

    /**
     * @var string $Kat
     */
    protected $Kat = null;

    /**
     * @var string $Blok
     */
    protected $Blok = null;

    /**
     * @var string $VarisSubeObjId
     */
    protected $VarisSubeObjId = null;

    /**
     * @var string $NoktaAdi
     */
    protected $NoktaAdi = null;

    /**
     * @var string $UniqueTextHash
     */
    protected $UniqueTextHash = null;

    /**
     * @var string $OnayKodu
     */
    protected $OnayKodu = null;

    /**
     * @var string $KuryeCalismaAlani
     */
    protected $KuryeCalismaAlani = null;

    /**
     * @var string $KuryeCalismaId
     */
    protected $KuryeCalismaId = null;

    /**
     * @var KSube $KargoSubesi
     */
    protected $KargoSubesi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $TelValidasyon
     * @param KWebCarininGelisSekli $CarininGelisSekli
     * @param boolean $IsYonlendirmeGormus
     * @param int $AliciCariAdi
     * @param int $AliciAdresi
     * @param boolean $ForceIlIlceOku
     * @param int $LojistikCariSevkAdresiObjId
     * @param int $LojistikCariSevkAktarimTuru
     * @param int $BilgiTipi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $TelValidasyon, $CarininGelisSekli, $IsYonlendirmeGormus, $AliciCariAdi, $AliciAdresi, $ForceIlIlceOku, $LojistikCariSevkAdresiObjId, $LojistikCariSevkAktarimTuru, $BilgiTipi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TelValidasyon = $TelValidasyon;
      $this->CarininGelisSekli = $CarininGelisSekli;
      $this->IsYonlendirmeGormus = $IsYonlendirmeGormus;
      $this->AliciCariAdi = $AliciCariAdi;
      $this->AliciAdresi = $AliciAdresi;
      $this->ForceIlIlceOku = $ForceIlIlceOku;
      $this->LojistikCariSevkAdresiObjId = $LojistikCariSevkAdresiObjId;
      $this->LojistikCariSevkAktarimTuru = $LojistikCariSevkAktarimTuru;
      $this->BilgiTipi = $BilgiTipi;
    }

    /**
     * @return boolean
     */
    public function getTelValidasyon()
    {
      return $this->TelValidasyon;
    }

    /**
     * @param boolean $TelValidasyon
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setTelValidasyon($TelValidasyon)
    {
      $this->TelValidasyon = $TelValidasyon;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setGonderenCari($GonderenCari)
    {
      $this->GonderenCari = $GonderenCari;
      return $this;
    }

    /**
     * @return KCari
     */
    public function getSerendipAliciCari()
    {
      return $this->SerendipAliciCari;
    }

    /**
     * @param KCari $SerendipAliciCari
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setSerendipAliciCari($SerendipAliciCari)
    {
      $this->SerendipAliciCari = $SerendipAliciCari;
      return $this;
    }

    /**
     * @return KAdres
     */
    public function getSerendipAliciCariAdresi()
    {
      return $this->SerendipAliciCariAdresi;
    }

    /**
     * @param KAdres $SerendipAliciCariAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setSerendipAliciCariAdresi($SerendipAliciCariAdresi)
    {
      $this->SerendipAliciCariAdresi = $SerendipAliciCariAdresi;
      return $this;
    }

    /**
     * @return KInterland
     */
    public function getIl()
    {
      return $this->Il;
    }

    /**
     * @param KInterland $Il
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setIl($Il)
    {
      $this->Il = $Il;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setIlAdi($IlAdi)
    {
      $this->IlAdi = $IlAdi;
      return $this;
    }

    /**
     * @return KInterland
     */
    public function getIlce()
    {
      return $this->Ilce;
    }

    /**
     * @param KInterland $Ilce
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setIlce($Ilce)
    {
      $this->Ilce = $Ilce;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setIlceAdi($IlceAdi)
    {
      $this->IlceAdi = $IlceAdi;
      return $this;
    }

    /**
     * @return KInterland
     */
    public function getMahalle()
    {
      return $this->Mahalle;
    }

    /**
     * @param KInterland $Mahalle
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setMahalleAdi($MahalleAdi)
    {
      $this->MahalleAdi = $MahalleAdi;
      return $this;
    }

    /**
     * @return KInterland
     */
    public function getCadde()
    {
      return $this->Cadde;
    }

    /**
     * @param KInterland $Cadde
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setCaddeAdi($CaddeAdi)
    {
      $this->CaddeAdi = $CaddeAdi;
      return $this;
    }

    /**
     * @return KInterland
     */
    public function getSokak()
    {
      return $this->Sokak;
    }

    /**
     * @param KInterland $Sokak
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setSokakAdi($SokakAdi)
    {
      $this->SokakAdi = $SokakAdi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setAdres($Adres)
    {
      $this->Adres = $Adres;
      return $this;
    }

    /**
     * @return string
     */
    public function getSadeceAdresTextBox()
    {
      return $this->SadeceAdresTextBox;
    }

    /**
     * @param string $SadeceAdresTextBox
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setSadeceAdresTextBox($SadeceAdresTextBox)
    {
      $this->SadeceAdresTextBox = $SadeceAdresTextBox;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setIsTel($IsTel)
    {
      $this->IsTel = $IsTel;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvTel()
    {
      return $this->EvTel;
    }

    /**
     * @param string $EvTel
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setEvTel($EvTel)
    {
      $this->EvTel = $EvTel;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiDaire()
    {
      return $this->VergiDaire;
    }

    /**
     * @param string $VergiDaire
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setVergiDaire($VergiDaire)
    {
      $this->VergiDaire = $VergiDaire;
      return $this;
    }

    /**
     * @return string
     */
    public function getVergiNo()
    {
      return $this->VergiNo;
    }

    /**
     * @param string $VergiNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setVergiNo($VergiNo)
    {
      $this->VergiNo = $VergiNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setUnvan($Unvan)
    {
      $this->Unvan = $Unvan;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciKodu()
    {
      return $this->AliciKodu;
    }

    /**
     * @param string $AliciKodu
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setAliciKodu($AliciKodu)
    {
      $this->AliciKodu = $AliciKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getBayiNo()
    {
      return $this->BayiNo;
    }

    /**
     * @param string $BayiNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setBayiNo($BayiNo)
    {
      $this->BayiNo = $BayiNo;
      return $this;
    }

    /**
     * @return KWebKullanici
     */
    public function getKullanici()
    {
      return $this->Kullanici;
    }

    /**
     * @param KWebKullanici $Kullanici
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setKullanici($Kullanici)
    {
      $this->Kullanici = $Kullanici;
      return $this;
    }

    /**
     * @return KWebCarininGelisSekli
     */
    public function getCarininGelisSekli()
    {
      return $this->CarininGelisSekli;
    }

    /**
     * @param KWebCarininGelisSekli $CarininGelisSekli
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setCarininGelisSekli($CarininGelisSekli)
    {
      $this->CarininGelisSekli = $CarininGelisSekli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsYonlendirmeGormus()
    {
      return $this->IsYonlendirmeGormus;
    }

    /**
     * @param boolean $IsYonlendirmeGormus
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setIsYonlendirmeGormus($IsYonlendirmeGormus)
    {
      $this->IsYonlendirmeGormus = $IsYonlendirmeGormus;
      return $this;
    }

    /**
     * @return int
     */
    public function getAliciCariAdi()
    {
      return $this->AliciCariAdi;
    }

    /**
     * @param int $AliciCariAdi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setAliciCariAdi($AliciCariAdi)
    {
      $this->AliciCariAdi = $AliciCariAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getAliciAdresi()
    {
      return $this->AliciAdresi;
    }

    /**
     * @param int $AliciAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setAliciAdresi($AliciAdresi)
    {
      $this->AliciAdresi = $AliciAdresi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getForceIlIlceOku()
    {
      return $this->ForceIlIlceOku;
    }

    /**
     * @param boolean $ForceIlIlceOku
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setForceIlIlceOku($ForceIlIlceOku)
    {
      $this->ForceIlIlceOku = $ForceIlIlceOku;
      return $this;
    }

    /**
     * @return int
     */
    public function getLojistikCariSevkAdresiObjId()
    {
      return $this->LojistikCariSevkAdresiObjId;
    }

    /**
     * @param int $LojistikCariSevkAdresiObjId
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setLojistikCariSevkAdresiObjId($LojistikCariSevkAdresiObjId)
    {
      $this->LojistikCariSevkAdresiObjId = $LojistikCariSevkAdresiObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getLojistikSirketKodu()
    {
      return $this->LojistikSirketKodu;
    }

    /**
     * @param string $LojistikSirketKodu
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setLojistikSirketKodu($LojistikSirketKodu)
    {
      $this->LojistikSirketKodu = $LojistikSirketKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getLojistikCariSevkAktarimTuru()
    {
      return $this->LojistikCariSevkAktarimTuru;
    }

    /**
     * @param int $LojistikCariSevkAktarimTuru
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setLojistikCariSevkAktarimTuru($LojistikCariSevkAktarimTuru)
    {
      $this->LojistikCariSevkAktarimTuru = $LojistikCariSevkAktarimTuru;
      return $this;
    }

    /**
     * @return int
     */
    public function getBilgiTipi()
    {
      return $this->BilgiTipi;
    }

    /**
     * @param int $BilgiTipi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setBilgiTipi($BilgiTipi)
    {
      $this->BilgiTipi = $BilgiTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getXCoor()
    {
      return $this->XCoor;
    }

    /**
     * @param string $XCoor
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setXCoor($XCoor)
    {
      $this->XCoor = $XCoor;
      return $this;
    }

    /**
     * @return string
     */
    public function getYCoor()
    {
      return $this->YCoor;
    }

    /**
     * @param string $YCoor
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setYCoor($YCoor)
    {
      $this->YCoor = $YCoor;
      return $this;
    }

    /**
     * @return string
     */
    public function getTespitTipi()
    {
      return $this->TespitTipi;
    }

    /**
     * @param string $TespitTipi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setTespitTipi($TespitTipi)
    {
      $this->TespitTipi = $TespitTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getVarisMerkezi()
    {
      return $this->VarisMerkezi;
    }

    /**
     * @param string $VarisMerkezi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setVarisMerkezi($VarisMerkezi)
    {
      $this->VarisMerkezi = $VarisMerkezi;
      return $this;
    }

    /**
     * @return string
     */
    public function getVarisAktarma()
    {
      return $this->VarisAktarma;
    }

    /**
     * @param string $VarisAktarma
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setVarisAktarma($VarisAktarma)
    {
      $this->VarisAktarma = $VarisAktarma;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setHaneNo($HaneNo)
    {
      $this->HaneNo = $HaneNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setKat($Kat)
    {
      $this->Kat = $Kat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setBlok($Blok)
    {
      $this->Blok = $Blok;
      return $this;
    }

    /**
     * @return string
     */
    public function getVarisSubeObjId()
    {
      return $this->VarisSubeObjId;
    }

    /**
     * @param string $VarisSubeObjId
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setVarisSubeObjId($VarisSubeObjId)
    {
      $this->VarisSubeObjId = $VarisSubeObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setNoktaAdi($NoktaAdi)
    {
      $this->NoktaAdi = $NoktaAdi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setUniqueTextHash($UniqueTextHash)
    {
      $this->UniqueTextHash = $UniqueTextHash;
      return $this;
    }

    /**
     * @return string
     */
    public function getOnayKodu()
    {
      return $this->OnayKodu;
    }

    /**
     * @param string $OnayKodu
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setOnayKodu($OnayKodu)
    {
      $this->OnayKodu = $OnayKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getKuryeCalismaAlani()
    {
      return $this->KuryeCalismaAlani;
    }

    /**
     * @param string $KuryeCalismaAlani
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setKuryeCalismaAlani($KuryeCalismaAlani)
    {
      $this->KuryeCalismaAlani = $KuryeCalismaAlani;
      return $this;
    }

    /**
     * @return string
     */
    public function getKuryeCalismaId()
    {
      return $this->KuryeCalismaId;
    }

    /**
     * @param string $KuryeCalismaId
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setKuryeCalismaId($KuryeCalismaId)
    {
      $this->KuryeCalismaId = $KuryeCalismaId;
      return $this;
    }

    /**
     * @return KSube
     */
    public function getKargoSubesi()
    {
      return $this->KargoSubesi;
    }

    /**
     * @param KSube $KargoSubesi
     * @return \FurkanMeclis\SuratKargo\Data\KWebCari
     */
    public function setKargoSubesi($KargoSubesi)
    {
      $this->KargoSubesi = $KargoSubesi;
      return $this;
    }

}
