<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSurucu extends Entity
{

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var string $EhliyetNo
     */
    protected $EhliyetNo = null;

    /**
     * @var string $EhliyetAldigiYer
     */
    protected $EhliyetAldigiYer = null;

    /**
     * @var string $EhliyetSinif
     */
    protected $EhliyetSinif = null;

    /**
     * @var string $SurucuBelgeNumarasi
     */
    protected $SurucuBelgeNumarasi = null;

    /**
     * @var string $SurucuPersonelSicilNo
     */
    protected $SurucuPersonelSicilNo = null;

    /**
     * @var KSurucuDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var KAracKaraPointer $CalismaArac
     */
    protected $CalismaArac = null;

    /**
     * @var KHatPointer $CalismaHat
     */
    protected $CalismaHat = null;

    /**
     * @var KSubePointer $CalismaSube
     */
    protected $CalismaSube = null;

    /**
     * @var KAdresPointer $Adres
     */
    protected $Adres = null;

    /**
     * @var string $CepTel
     */
    protected $CepTel = null;

    /**
     * @var string $EvTel
     */
    protected $EvTel = null;

    /**
     * @var KSurucuHareketPointer $SonHareket
     */
    protected $SonHareket = null;

    /**
     * @var base64Binary $PersonelResim
     */
    protected $PersonelResim = null;

    /**
     * @var int $DogumYili
     */
    protected $DogumYili = null;

    /**
     * @var string $TcKimlikNo
     */
    protected $TcKimlikNo = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KSurucuDurum $Durum
     * @param int $DogumYili
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Durum, $DogumYili)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Durum = $Durum;
      $this->DogumYili = $DogumYili;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
      return $this;
    }

    /**
     * @return string
     */
    public function getEhliyetNo()
    {
      return $this->EhliyetNo;
    }

    /**
     * @param string $EhliyetNo
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setEhliyetNo($EhliyetNo)
    {
      $this->EhliyetNo = $EhliyetNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEhliyetAldigiYer()
    {
      return $this->EhliyetAldigiYer;
    }

    /**
     * @param string $EhliyetAldigiYer
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setEhliyetAldigiYer($EhliyetAldigiYer)
    {
      $this->EhliyetAldigiYer = $EhliyetAldigiYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getEhliyetSinif()
    {
      return $this->EhliyetSinif;
    }

    /**
     * @param string $EhliyetSinif
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setEhliyetSinif($EhliyetSinif)
    {
      $this->EhliyetSinif = $EhliyetSinif;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuBelgeNumarasi()
    {
      return $this->SurucuBelgeNumarasi;
    }

    /**
     * @param string $SurucuBelgeNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setSurucuBelgeNumarasi($SurucuBelgeNumarasi)
    {
      $this->SurucuBelgeNumarasi = $SurucuBelgeNumarasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getSurucuPersonelSicilNo()
    {
      return $this->SurucuPersonelSicilNo;
    }

    /**
     * @param string $SurucuPersonelSicilNo
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setSurucuPersonelSicilNo($SurucuPersonelSicilNo)
    {
      $this->SurucuPersonelSicilNo = $SurucuPersonelSicilNo;
      return $this;
    }

    /**
     * @return KSurucuDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KSurucuDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return KAracKaraPointer
     */
    public function getCalismaArac()
    {
      return $this->CalismaArac;
    }

    /**
     * @param KAracKaraPointer $CalismaArac
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setCalismaArac($CalismaArac)
    {
      $this->CalismaArac = $CalismaArac;
      return $this;
    }

    /**
     * @return KHatPointer
     */
    public function getCalismaHat()
    {
      return $this->CalismaHat;
    }

    /**
     * @param KHatPointer $CalismaHat
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setCalismaHat($CalismaHat)
    {
      $this->CalismaHat = $CalismaHat;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getCalismaSube()
    {
      return $this->CalismaSube;
    }

    /**
     * @param KSubePointer $CalismaSube
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setCalismaSube($CalismaSube)
    {
      $this->CalismaSube = $CalismaSube;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getAdres()
    {
      return $this->Adres;
    }

    /**
     * @param KAdresPointer $Adres
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setAdres($Adres)
    {
      $this->Adres = $Adres;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setCepTel($CepTel)
    {
      $this->CepTel = $CepTel;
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
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setEvTel($EvTel)
    {
      $this->EvTel = $EvTel;
      return $this;
    }

    /**
     * @return KSurucuHareketPointer
     */
    public function getSonHareket()
    {
      return $this->SonHareket;
    }

    /**
     * @param KSurucuHareketPointer $SonHareket
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setSonHareket($SonHareket)
    {
      $this->SonHareket = $SonHareket;
      return $this;
    }

    /**
     * @return base64Binary
     */
    public function getPersonelResim()
    {
      return $this->PersonelResim;
    }

    /**
     * @param base64Binary $PersonelResim
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setPersonelResim($PersonelResim)
    {
      $this->PersonelResim = $PersonelResim;
      return $this;
    }

    /**
     * @return int
     */
    public function getDogumYili()
    {
      return $this->DogumYili;
    }

    /**
     * @param int $DogumYili
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setDogumYili($DogumYili)
    {
      $this->DogumYili = $DogumYili;
      return $this;
    }

    /**
     * @return string
     */
    public function getTcKimlikNo()
    {
      return $this->TcKimlikNo;
    }

    /**
     * @param string $TcKimlikNo
     * @return \FurkanMeclis\SuratKargo\Data\KSurucu
     */
    public function setTcKimlikNo($TcKimlikNo)
    {
      $this->TcKimlikNo = $TcKimlikNo;
      return $this;
    }

}
