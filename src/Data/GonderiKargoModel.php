<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiKargoModel
{

    /**
     * @var string $KisiKurum
     */
    protected $KisiKurum = null;

    /**
     * @var string $SahisBirim
     */
    protected $SahisBirim = null;

    /**
     * @var string $AliciAdresi
     */
    protected $AliciAdresi = null;

    /**
     * @var string $Il
     */
    protected $Il = null;

    /**
     * @var string $Ilce
     */
    protected $Ilce = null;

    /**
     * @var string $TelefonEv
     */
    protected $TelefonEv = null;

    /**
     * @var string $TelefonIs
     */
    protected $TelefonIs = null;

    /**
     * @var string $TelefonCep
     */
    protected $TelefonCep = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

    /**
     * @var string $AliciKodu
     */
    protected $AliciKodu = null;

    /**
     * @var int $KargoTuru
     */
    protected $KargoTuru = null;

    /**
     * @var int $Odemetipi
     */
    protected $Odemetipi = null;

    /**
     * @var string $IrsaliyeSeriNo
     */
    protected $IrsaliyeSeriNo = null;

    /**
     * @var string $IrsaliyeSiraNo
     */
    protected $IrsaliyeSiraNo = null;

    /**
     * @var string $ReferansNo
     */
    protected $ReferansNo = null;

    /**
     * @var string $OzelKargoTakipNo
     */
    protected $OzelKargoTakipNo = null;

    /**
     * @var int $Adet
     */
    protected $Adet = null;

    /**
     * @var float $BirimDesi
     */
    protected $BirimDesi = null;

    /**
     * @var float $BirimKg
     */
    protected $BirimKg = null;

    /**
     * @var string $KargoIcerigi
     */
    protected $KargoIcerigi = null;

    /**
     * @var int $KapidanOdemeTahsilatTipi
     */
    protected $KapidanOdemeTahsilatTipi = null;

    /**
     * @var float $KapidanOdemeTutari
     */
    protected $KapidanOdemeTutari = null;

    /**
     * @var string $EkHizmetler
     */
    protected $EkHizmetler = null;

    /**
     * @var string $SevkAdresiAdi
     */
    protected $SevkAdresiAdi = null;

    /**
     * @var int $TeslimSekli
     */
    protected $TeslimSekli = null;

    /**
     * @var int $TasimaSekli
     */
    protected $TasimaSekli = null;

    /**
     * @var string $BayiNo
     */
    protected $BayiNo = null;

    /**
     * @var string $EntegrasyonId
     */
    protected $EntegrasyonId = null;

    /**
     * @var string $EntegrasyonHesaplamaTuru
     */
    protected $EntegrasyonHesaplamaTuru = null;

    /**
     * @var int $Pazaryerimi
     */
    protected $Pazaryerimi = null;

    /**
     * @var string $EntegrasyonFirmasi
     */
    protected $EntegrasyonFirmasi = null;

    /**
     * @var int $EntegrasyonSozlesme
     */
    protected $EntegrasyonSozlesme = null;

    /**
     * @var int $GonderiSekli
     */
    protected $GonderiSekli = null;

    /**
     * @param int $KargoTuru
     * @param int $Odemetipi
     * @param int $Adet
     * @param float $BirimDesi
     * @param float $BirimKg
     * @param int $KapidanOdemeTahsilatTipi
     * @param float $KapidanOdemeTutari
     * @param int $TeslimSekli
     * @param int $TasimaSekli
     * @param int $Pazaryerimi
     * @param int $EntegrasyonSozlesme
     */
    public function __construct($KargoTuru, $Odemetipi, $Adet, $BirimDesi, $BirimKg, $KapidanOdemeTahsilatTipi, $KapidanOdemeTutari, $TeslimSekli, $TasimaSekli, $Pazaryerimi, $EntegrasyonSozlesme)
    {
      $this->KargoTuru = $KargoTuru;
      $this->Odemetipi = $Odemetipi;
      $this->Adet = $Adet;
      $this->BirimDesi = $BirimDesi;
      $this->BirimKg = $BirimKg;
      $this->KapidanOdemeTahsilatTipi = $KapidanOdemeTahsilatTipi;
      $this->KapidanOdemeTutari = $KapidanOdemeTutari;
      $this->TeslimSekli = $TeslimSekli;
      $this->TasimaSekli = $TasimaSekli;
      $this->Pazaryerimi = $Pazaryerimi;
      $this->EntegrasyonSozlesme = $EntegrasyonSozlesme;
    }

    /**
     * @return string
     */
    public function getKisiKurum()
    {
      return $this->KisiKurum;
    }

    /**
     * @param string $KisiKurum
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setKisiKurum($KisiKurum)
    {
      $this->KisiKurum = $KisiKurum;
      return $this;
    }

    /**
     * @return string
     */
    public function getSahisBirim()
    {
      return $this->SahisBirim;
    }

    /**
     * @param string $SahisBirim
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setSahisBirim($SahisBirim)
    {
      $this->SahisBirim = $SahisBirim;
      return $this;
    }

    /**
     * @return string
     */
    public function getAliciAdresi()
    {
      return $this->AliciAdresi;
    }

    /**
     * @param string $AliciAdresi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setAliciAdresi($AliciAdresi)
    {
      $this->AliciAdresi = $AliciAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIl()
    {
      return $this->Il;
    }

    /**
     * @param string $Il
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setIl($Il)
    {
      $this->Il = $Il;
      return $this;
    }

    /**
     * @return string
     */
    public function getIlce()
    {
      return $this->Ilce;
    }

    /**
     * @param string $Ilce
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setIlce($Ilce)
    {
      $this->Ilce = $Ilce;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonEv()
    {
      return $this->TelefonEv;
    }

    /**
     * @param string $TelefonEv
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setTelefonEv($TelefonEv)
    {
      $this->TelefonEv = $TelefonEv;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonIs()
    {
      return $this->TelefonIs;
    }

    /**
     * @param string $TelefonIs
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setTelefonIs($TelefonIs)
    {
      $this->TelefonIs = $TelefonIs;
      return $this;
    }

    /**
     * @return string
     */
    public function getTelefonCep()
    {
      return $this->TelefonCep;
    }

    /**
     * @param string $TelefonCep
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setTelefonCep($TelefonCep)
    {
      $this->TelefonCep = $TelefonCep;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setAliciKodu($AliciKodu)
    {
      $this->AliciKodu = $AliciKodu;
      return $this;
    }

    /**
     * @return int
     */
    public function getKargoTuru()
    {
      return $this->KargoTuru;
    }

    /**
     * @param int $KargoTuru
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setKargoTuru($KargoTuru)
    {
      $this->KargoTuru = $KargoTuru;
      return $this;
    }

    /**
     * @return int
     */
    public function getOdemetipi()
    {
      return $this->Odemetipi;
    }

    /**
     * @param int $Odemetipi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setOdemetipi($Odemetipi)
    {
      $this->Odemetipi = $Odemetipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIrsaliyeSeriNo()
    {
      return $this->IrsaliyeSeriNo;
    }

    /**
     * @param string $IrsaliyeSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setIrsaliyeSeriNo($IrsaliyeSeriNo)
    {
      $this->IrsaliyeSeriNo = $IrsaliyeSeriNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getIrsaliyeSiraNo()
    {
      return $this->IrsaliyeSiraNo;
    }

    /**
     * @param string $IrsaliyeSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setIrsaliyeSiraNo($IrsaliyeSiraNo)
    {
      $this->IrsaliyeSiraNo = $IrsaliyeSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getReferansNo()
    {
      return $this->ReferansNo;
    }

    /**
     * @param string $ReferansNo
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setReferansNo($ReferansNo)
    {
      $this->ReferansNo = $ReferansNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getOzelKargoTakipNo()
    {
      return $this->OzelKargoTakipNo;
    }

    /**
     * @param string $OzelKargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setOzelKargoTakipNo($OzelKargoTakipNo)
    {
      $this->OzelKargoTakipNo = $OzelKargoTakipNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getAdet()
    {
      return $this->Adet;
    }

    /**
     * @param int $Adet
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setAdet($Adet)
    {
      $this->Adet = $Adet;
      return $this;
    }

    /**
     * @return float
     */
    public function getBirimDesi()
    {
      return $this->BirimDesi;
    }

    /**
     * @param float $BirimDesi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setBirimDesi($BirimDesi)
    {
      $this->BirimDesi = $BirimDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getBirimKg()
    {
      return $this->BirimKg;
    }

    /**
     * @param float $BirimKg
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setBirimKg($BirimKg)
    {
      $this->BirimKg = $BirimKg;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoIcerigi()
    {
      return $this->KargoIcerigi;
    }

    /**
     * @param string $KargoIcerigi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setKargoIcerigi($KargoIcerigi)
    {
      $this->KargoIcerigi = $KargoIcerigi;
      return $this;
    }

    /**
     * @return int
     */
    public function getKapidanOdemeTahsilatTipi()
    {
      return $this->KapidanOdemeTahsilatTipi;
    }

    /**
     * @param int $KapidanOdemeTahsilatTipi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setKapidanOdemeTahsilatTipi($KapidanOdemeTahsilatTipi)
    {
      $this->KapidanOdemeTahsilatTipi = $KapidanOdemeTahsilatTipi;
      return $this;
    }

    /**
     * @return float
     */
    public function getKapidanOdemeTutari()
    {
      return $this->KapidanOdemeTutari;
    }

    /**
     * @param float $KapidanOdemeTutari
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setKapidanOdemeTutari($KapidanOdemeTutari)
    {
      $this->KapidanOdemeTutari = $KapidanOdemeTutari;
      return $this;
    }

    /**
     * @return string
     */
    public function getEkHizmetler()
    {
      return $this->EkHizmetler;
    }

    /**
     * @param string $EkHizmetler
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setEkHizmetler($EkHizmetler)
    {
      $this->EkHizmetler = $EkHizmetler;
      return $this;
    }

    /**
     * @return string
     */
    public function getSevkAdresiAdi()
    {
      return $this->SevkAdresiAdi;
    }

    /**
     * @param string $SevkAdresiAdi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setSevkAdresiAdi($SevkAdresiAdi)
    {
      $this->SevkAdresiAdi = $SevkAdresiAdi;
      return $this;
    }

    /**
     * @return int
     */
    public function getTeslimSekli()
    {
      return $this->TeslimSekli;
    }

    /**
     * @param int $TeslimSekli
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setTeslimSekli($TeslimSekli)
    {
      $this->TeslimSekli = $TeslimSekli;
      return $this;
    }

    /**
     * @return int
     */
    public function getTasimaSekli()
    {
      return $this->TasimaSekli;
    }

    /**
     * @param int $TasimaSekli
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setTasimaSekli($TasimaSekli)
    {
      $this->TasimaSekli = $TasimaSekli;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setBayiNo($BayiNo)
    {
      $this->BayiNo = $BayiNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonId()
    {
      return $this->EntegrasyonId;
    }

    /**
     * @param string $EntegrasyonId
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setEntegrasyonId($EntegrasyonId)
    {
      $this->EntegrasyonId = $EntegrasyonId;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonHesaplamaTuru()
    {
      return $this->EntegrasyonHesaplamaTuru;
    }

    /**
     * @param string $EntegrasyonHesaplamaTuru
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setEntegrasyonHesaplamaTuru($EntegrasyonHesaplamaTuru)
    {
      $this->EntegrasyonHesaplamaTuru = $EntegrasyonHesaplamaTuru;
      return $this;
    }

    /**
     * @return int
     */
    public function getPazaryerimi()
    {
      return $this->Pazaryerimi;
    }

    /**
     * @param int $Pazaryerimi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setPazaryerimi($Pazaryerimi)
    {
      $this->Pazaryerimi = $Pazaryerimi;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonFirmasi()
    {
      return $this->EntegrasyonFirmasi;
    }

    /**
     * @param string $EntegrasyonFirmasi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setEntegrasyonFirmasi($EntegrasyonFirmasi)
    {
      $this->EntegrasyonFirmasi = $EntegrasyonFirmasi;
      return $this;
    }

    /**
     * @return int
     */
    public function getEntegrasyonSozlesme()
    {
      return $this->EntegrasyonSozlesme;
    }

    /**
     * @param int $EntegrasyonSozlesme
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setEntegrasyonSozlesme($EntegrasyonSozlesme)
    {
      $this->EntegrasyonSozlesme = $EntegrasyonSozlesme;
      return $this;
    }

    /**
     * @return int
     */
    public function getGonderiSekli()
    {
      return $this->GonderiSekli;
    }

    /**
     * @param int $GonderiSekli
     * @return \FurkanMeclis\SuratKargo\Data\GonderiKargoModel
     */
    public function setGonderiSekli($GonderiSekli)
    {
      $this->GonderiSekli = $GonderiSekli;
      return $this;
    }

}
