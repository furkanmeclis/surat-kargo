<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKargoTeslimat extends Entity
{

    /**
     * @var KKargoPointer $Kargo
     */
    protected $Kargo = null;

    /**
     * @var KFaturaPointer $Fatura
     */
    protected $Fatura = null;

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var \DateTime $TeslimTar
     */
    protected $TeslimTar = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @var KSubePointer $CevapSube
     */
    protected $CevapSube = null;

    /**
     * @var KElemanPointer $Eleman
     */
    protected $Eleman = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $BabaAdi
     */
    protected $BabaAdi = null;

    /**
     * @var string $DogumYeri
     */
    protected $DogumYeri = null;

    /**
     * @var \DateTime $DogumTar
     */
    protected $DogumTar = null;

    /**
     * @var string $NufusKayitYer
     */
    protected $NufusKayitYer = null;

    /**
     * @var string $KimlikNo
     */
    protected $KimlikNo = null;

    /**
     * @var KimlikTip $KmlkTip
     */
    protected $KmlkTip = null;

    /**
     * @var KTeslimatDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var int $Sebep
     */
    protected $Sebep = null;

    /**
     * @var boolean $Mgtmi
     */
    protected $Mgtmi = null;

    /**
     * @var boolean $ElTerAliciTcOkutmaTipi
     */
    protected $ElTerAliciTcOkutmaTipi = null;

    /**
     * @var string $Teslim_GSM
     */
    protected $Teslim_GSM = null;

    /**
     * @var boolean $IsTEMASSIZ
     */
    protected $IsTEMASSIZ = null;

    /**
     * @var boolean $IsTcNoZorunlu
     */
    protected $IsTcNoZorunlu = null;

    /**
     * @var int $Yakinlik
     */
    protected $Yakinlik = null;

    /**
     * @var int $GitGelKargoKacGunSonraTeslimAlinacak
     */
    protected $GitGelKargoKacGunSonraTeslimAlinacak = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $TeslimTar
     * @param \DateTime $DogumTar
     * @param KimlikTip $KmlkTip
     * @param KTeslimatDurum $Durum
     * @param int $Sebep
     * @param boolean $Mgtmi
     * @param boolean $ElTerAliciTcOkutmaTipi
     * @param boolean $IsTEMASSIZ
     * @param boolean $IsTcNoZorunlu
     * @param int $Yakinlik
     * @param int $GitGelKargoKacGunSonraTeslimAlinacak
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $TeslimTar, \DateTime $DogumTar, $KmlkTip, $Durum, $Sebep, $Mgtmi, $ElTerAliciTcOkutmaTipi, $IsTEMASSIZ, $IsTcNoZorunlu, $Yakinlik, $GitGelKargoKacGunSonraTeslimAlinacak)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TeslimTar = $TeslimTar->format(\DateTime::ATOM);
      $this->DogumTar = $DogumTar->format(\DateTime::ATOM);
      $this->KmlkTip = $KmlkTip;
      $this->Durum = $Durum;
      $this->Sebep = $Sebep;
      $this->Mgtmi = $Mgtmi;
      $this->ElTerAliciTcOkutmaTipi = $ElTerAliciTcOkutmaTipi;
      $this->IsTEMASSIZ = $IsTEMASSIZ;
      $this->IsTcNoZorunlu = $IsTcNoZorunlu;
      $this->Yakinlik = $Yakinlik;
      $this->GitGelKargoKacGunSonraTeslimAlinacak = $GitGelKargoKacGunSonraTeslimAlinacak;
    }

    /**
     * @return KKargoPointer
     */
    public function getKargo()
    {
      return $this->Kargo;
    }

    /**
     * @param KKargoPointer $Kargo
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setKargo($Kargo)
    {
      $this->Kargo = $Kargo;
      return $this;
    }

    /**
     * @return KFaturaPointer
     */
    public function getFatura()
    {
      return $this->Fatura;
    }

    /**
     * @param KFaturaPointer $Fatura
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setFatura($Fatura)
    {
      $this->Fatura = $Fatura;
      return $this;
    }

    /**
     * @return KTesellumPointer
     */
    public function getTesellum()
    {
      return $this->Tesellum;
    }

    /**
     * @param KTesellumPointer $Tesellum
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTeslimTar()
    {
      if ($this->TeslimTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TeslimTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TeslimTar
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setTeslimTar(\DateTime $TeslimTar)
    {
      $this->TeslimTar = $TeslimTar->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getCevapSube()
    {
      return $this->CevapSube;
    }

    /**
     * @param KSubePointer $CevapSube
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setCevapSube($CevapSube)
    {
      $this->CevapSube = $CevapSube;
      return $this;
    }

    /**
     * @return KElemanPointer
     */
    public function getEleman()
    {
      return $this->Eleman;
    }

    /**
     * @param KElemanPointer $Eleman
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setEleman($Eleman)
    {
      $this->Eleman = $Eleman;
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
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getBabaAdi()
    {
      return $this->BabaAdi;
    }

    /**
     * @param string $BabaAdi
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setBabaAdi($BabaAdi)
    {
      $this->BabaAdi = $BabaAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getDogumYeri()
    {
      return $this->DogumYeri;
    }

    /**
     * @param string $DogumYeri
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setDogumYeri($DogumYeri)
    {
      $this->DogumYeri = $DogumYeri;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getDogumTar()
    {
      if ($this->DogumTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->DogumTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $DogumTar
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setDogumTar(\DateTime $DogumTar)
    {
      $this->DogumTar = $DogumTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getNufusKayitYer()
    {
      return $this->NufusKayitYer;
    }

    /**
     * @param string $NufusKayitYer
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setNufusKayitYer($NufusKayitYer)
    {
      $this->NufusKayitYer = $NufusKayitYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getKimlikNo()
    {
      return $this->KimlikNo;
    }

    /**
     * @param string $KimlikNo
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setKimlikNo($KimlikNo)
    {
      $this->KimlikNo = $KimlikNo;
      return $this;
    }

    /**
     * @return KimlikTip
     */
    public function getKmlkTip()
    {
      return $this->KmlkTip;
    }

    /**
     * @param KimlikTip $KmlkTip
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setKmlkTip($KmlkTip)
    {
      $this->KmlkTip = $KmlkTip;
      return $this;
    }

    /**
     * @return KTeslimatDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KTeslimatDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return int
     */
    public function getSebep()
    {
      return $this->Sebep;
    }

    /**
     * @param int $Sebep
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setSebep($Sebep)
    {
      $this->Sebep = $Sebep;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMgtmi()
    {
      return $this->Mgtmi;
    }

    /**
     * @param boolean $Mgtmi
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setMgtmi($Mgtmi)
    {
      $this->Mgtmi = $Mgtmi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getElTerAliciTcOkutmaTipi()
    {
      return $this->ElTerAliciTcOkutmaTipi;
    }

    /**
     * @param boolean $ElTerAliciTcOkutmaTipi
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setElTerAliciTcOkutmaTipi($ElTerAliciTcOkutmaTipi)
    {
      $this->ElTerAliciTcOkutmaTipi = $ElTerAliciTcOkutmaTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslim_GSM()
    {
      return $this->Teslim_GSM;
    }

    /**
     * @param string $Teslim_GSM
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setTeslim_GSM($Teslim_GSM)
    {
      $this->Teslim_GSM = $Teslim_GSM;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTEMASSIZ()
    {
      return $this->IsTEMASSIZ;
    }

    /**
     * @param boolean $IsTEMASSIZ
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setIsTEMASSIZ($IsTEMASSIZ)
    {
      $this->IsTEMASSIZ = $IsTEMASSIZ;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTcNoZorunlu()
    {
      return $this->IsTcNoZorunlu;
    }

    /**
     * @param boolean $IsTcNoZorunlu
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setIsTcNoZorunlu($IsTcNoZorunlu)
    {
      $this->IsTcNoZorunlu = $IsTcNoZorunlu;
      return $this;
    }

    /**
     * @return int
     */
    public function getYakinlik()
    {
      return $this->Yakinlik;
    }

    /**
     * @param int $Yakinlik
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setYakinlik($Yakinlik)
    {
      $this->Yakinlik = $Yakinlik;
      return $this;
    }

    /**
     * @return int
     */
    public function getGitGelKargoKacGunSonraTeslimAlinacak()
    {
      return $this->GitGelKargoKacGunSonraTeslimAlinacak;
    }

    /**
     * @param int $GitGelKargoKacGunSonraTeslimAlinacak
     * @return \FurkanMeclis\SuratKargo\Data\KKargoTeslimat
     */
    public function setGitGelKargoKacGunSonraTeslimAlinacak($GitGelKargoKacGunSonraTeslimAlinacak)
    {
      $this->GitGelKargoKacGunSonraTeslimAlinacak = $GitGelKargoKacGunSonraTeslimAlinacak;
      return $this;
    }

}
