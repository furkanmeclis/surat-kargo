<?php

namespace FurkanMeclis\SuratKargo\Data;

class Gonderi
{

    /**
     * @var int $GonderiSekli
     */
    protected $GonderiSekli = null;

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
     * @var int $VarisSubeObjId
     */
    protected $VarisSubeObjId = null;

    /**
     * @var string $VarisSubeAdi
     */
    protected $VarisSubeAdi = null;

    /**
     * @var string $AktarmaSubeKodu
     */
    protected $AktarmaSubeKodu = null;

    /**
     * @var string $VarisAktarma
     */
    protected $VarisAktarma = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @var string $EvrakSeriNo
     */
    protected $EvrakSeriNo = null;

    /**
     * @var float $EvrakSiraNo
     */
    protected $EvrakSiraNo = null;

    /**
     * @var int $SiparisObjId
     */
    protected $SiparisObjId = null;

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
     * @var string $UniqueTextHash
     */
    protected $UniqueTextHash = null;

    /**
     * @var string $OrtakBarkotDesi
     */
    protected $OrtakBarkotDesi = null;

    /**
     * @var string $OrtakBarkotKg
     */
    protected $OrtakBarkotKg = null;

    /**
     * @var string $TeslimSubeKodu
     */
    protected $TeslimSubeKodu = null;

    /**
     * @var int $Pazaryerimi
     */
    protected $Pazaryerimi = null;

    /**
     * @var string $WhoPays
     */
    protected $WhoPays = null;

    /**
     * @var string $EntegrasyonMusteri
     */
    protected $EntegrasyonMusteri = null;

    /**
     * @var string $EntegrasyonFirmasi
     */
    protected $EntegrasyonFirmasi = null;

    /**
     * @var int $EntegrasyonSozlesme
     */
    protected $EntegrasyonSozlesme = null;

    /**
     * @var boolean $Iademi
     */
    protected $Iademi = null;

    /**
     * @var KWebGonderiGirisiKaynak $KWebGonderiGirisiKaynak
     */
    protected $KWebGonderiGirisiKaynak = null;

    /**
     * @var string $KonsolidasyonTakipNumarasi
     */
    protected $KonsolidasyonTakipNumarasi = null;

    /**
     * @var string $PaletId
     */
    protected $PaletId = null;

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
     * @param int $VarisSubeObjId
     * @param float $EvrakSiraNo
     * @param int $SiparisObjId
     * @param int $EntegrasyonSozlesme
     * @param boolean $Iademi
     * @param KWebGonderiGirisiKaynak $KWebGonderiGirisiKaynak
     */
    public function __construct($KargoTuru, $Odemetipi, $Adet, $BirimDesi, $BirimKg, $KapidanOdemeTahsilatTipi, $KapidanOdemeTutari, $TeslimSekli, $TasimaSekli, $VarisSubeObjId, $EvrakSiraNo, $SiparisObjId, $EntegrasyonSozlesme, $Iademi, $KWebGonderiGirisiKaynak)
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
      $this->VarisSubeObjId = $VarisSubeObjId;
      $this->EvrakSiraNo = $EvrakSiraNo;
      $this->SiparisObjId = $SiparisObjId;
      $this->EntegrasyonSozlesme = $EntegrasyonSozlesme;
      $this->Iademi = $Iademi;
      $this->KWebGonderiGirisiKaynak = $KWebGonderiGirisiKaynak;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setGonderiSekli($GonderiSekli)
    {
      $this->GonderiSekli = $GonderiSekli;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setEntegrasyonHesaplamaTuru($EntegrasyonHesaplamaTuru)
    {
      $this->EntegrasyonHesaplamaTuru = $EntegrasyonHesaplamaTuru;
      return $this;
    }

    /**
     * @return int
     */
    public function getVarisSubeObjId()
    {
      return $this->VarisSubeObjId;
    }

    /**
     * @param int $VarisSubeObjId
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setVarisSubeObjId($VarisSubeObjId)
    {
      $this->VarisSubeObjId = $VarisSubeObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getVarisSubeAdi()
    {
      return $this->VarisSubeAdi;
    }

    /**
     * @param string $VarisSubeAdi
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setVarisSubeAdi($VarisSubeAdi)
    {
      $this->VarisSubeAdi = $VarisSubeAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getAktarmaSubeKodu()
    {
      return $this->AktarmaSubeKodu;
    }

    /**
     * @param string $AktarmaSubeKodu
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setAktarmaSubeKodu($AktarmaSubeKodu)
    {
      $this->AktarmaSubeKodu = $AktarmaSubeKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setVarisAktarma($VarisAktarma)
    {
      $this->VarisAktarma = $VarisAktarma;
      return $this;
    }

    /**
     * @return string
     */
    public function getBarkod()
    {
      return $this->Barkod;
    }

    /**
     * @param string $Barkod
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->TakipNo;
    }

    /**
     * @param string $TakipNo
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getEvrakSeriNo()
    {
      return $this->EvrakSeriNo;
    }

    /**
     * @param string $EvrakSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setEvrakSeriNo($EvrakSeriNo)
    {
      $this->EvrakSeriNo = $EvrakSeriNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getEvrakSiraNo()
    {
      return $this->EvrakSiraNo;
    }

    /**
     * @param float $EvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setEvrakSiraNo($EvrakSiraNo)
    {
      $this->EvrakSiraNo = $EvrakSiraNo;
      return $this;
    }

    /**
     * @return int
     */
    public function getSiparisObjId()
    {
      return $this->SiparisObjId;
    }

    /**
     * @param int $SiparisObjId
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setSiparisObjId($SiparisObjId)
    {
      $this->SiparisObjId = $SiparisObjId;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setTespitTipi($TespitTipi)
    {
      $this->TespitTipi = $TespitTipi;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setUniqueTextHash($UniqueTextHash)
    {
      $this->UniqueTextHash = $UniqueTextHash;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrtakBarkotDesi()
    {
      return $this->OrtakBarkotDesi;
    }

    /**
     * @param string $OrtakBarkotDesi
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setOrtakBarkotDesi($OrtakBarkotDesi)
    {
      $this->OrtakBarkotDesi = $OrtakBarkotDesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrtakBarkotKg()
    {
      return $this->OrtakBarkotKg;
    }

    /**
     * @param string $OrtakBarkotKg
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setOrtakBarkotKg($OrtakBarkotKg)
    {
      $this->OrtakBarkotKg = $OrtakBarkotKg;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimSubeKodu()
    {
      return $this->TeslimSubeKodu;
    }

    /**
     * @param string $TeslimSubeKodu
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setTeslimSubeKodu($TeslimSubeKodu)
    {
      $this->TeslimSubeKodu = $TeslimSubeKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setPazaryerimi($Pazaryerimi)
    {
      $this->Pazaryerimi = $Pazaryerimi;
      return $this;
    }

    /**
     * @return string
     */
    public function getWhoPays()
    {
      return $this->WhoPays;
    }

    /**
     * @param string $WhoPays
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setWhoPays($WhoPays)
    {
      $this->WhoPays = $WhoPays;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonMusteri()
    {
      return $this->EntegrasyonMusteri;
    }

    /**
     * @param string $EntegrasyonMusteri
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setEntegrasyonMusteri($EntegrasyonMusteri)
    {
      $this->EntegrasyonMusteri = $EntegrasyonMusteri;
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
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
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setEntegrasyonSozlesme($EntegrasyonSozlesme)
    {
      $this->EntegrasyonSozlesme = $EntegrasyonSozlesme;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIademi()
    {
      return $this->Iademi;
    }

    /**
     * @param boolean $Iademi
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setIademi($Iademi)
    {
      $this->Iademi = $Iademi;
      return $this;
    }

    /**
     * @return KWebGonderiGirisiKaynak
     */
    public function getKWebGonderiGirisiKaynak()
    {
      return $this->KWebGonderiGirisiKaynak;
    }

    /**
     * @param KWebGonderiGirisiKaynak $KWebGonderiGirisiKaynak
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setKWebGonderiGirisiKaynak($KWebGonderiGirisiKaynak)
    {
      $this->KWebGonderiGirisiKaynak = $KWebGonderiGirisiKaynak;
      return $this;
    }

    /**
     * @return string
     */
    public function getKonsolidasyonTakipNumarasi()
    {
      return $this->KonsolidasyonTakipNumarasi;
    }

    /**
     * @param string $KonsolidasyonTakipNumarasi
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setKonsolidasyonTakipNumarasi($KonsolidasyonTakipNumarasi)
    {
      $this->KonsolidasyonTakipNumarasi = $KonsolidasyonTakipNumarasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getPaletId()
    {
      return $this->PaletId;
    }

    /**
     * @param string $PaletId
     * @return \FurkanMeclis\SuratKargo\Data\Gonderi
     */
    public function setPaletId($PaletId)
    {
      $this->PaletId = $PaletId;
      return $this;
    }

}
