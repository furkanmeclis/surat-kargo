<?php

namespace FurkanMeclis\SuratKargo\Data;

class GonderiModel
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
     * @var int $OdemeTipi
     */
    protected $OdemeTipi = null;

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
     * @var string $BirimDesi
     */
    protected $BirimDesi = null;

    /**
     * @var string $BirimKg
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
     * @var string $KapidanOdemeTutari
     */
    protected $KapidanOdemeTutari = null;

    /**
     * @var string $EkHizmetler
     */
    protected $EkHizmetler = null;

    /**
     * @var int $TasimaSekli
     */
    protected $TasimaSekli = null;

    /**
     * @var int $TeslimSekli
     */
    protected $TeslimSekli = null;

    /**
     * @var string $SevkAdresi
     */
    protected $SevkAdresi = null;

    /**
     * @var int $GonderiSekli
     */
    protected $GonderiSekli = null;

    /**
     * @var string $TeslimSubeKodu
     */
    protected $TeslimSubeKodu = null;

    /**
     * @var int $Pazaryerimi
     */
    protected $Pazaryerimi = null;

    /**
     * @var string $EntegrasyonFirmasi
     */
    protected $EntegrasyonFirmasi = null;

    /**
     * @var boolean $Iademi
     */
    protected $Iademi = null;

    /**
     * @param int $KargoTuru
     * @param int $OdemeTipi
     * @param int $Adet
     * @param int $KapidanOdemeTahsilatTipi
     * @param int $TasimaSekli
     * @param int $TeslimSekli
     * @param int $Pazaryerimi
     * @param boolean $Iademi
     */
    public function __construct($KargoTuru, $OdemeTipi, $Adet, $KapidanOdemeTahsilatTipi, $TasimaSekli, $TeslimSekli, $Pazaryerimi, $Iademi)
    {
      $this->KargoTuru = $KargoTuru;
      $this->OdemeTipi = $OdemeTipi;
      $this->Adet = $Adet;
      $this->KapidanOdemeTahsilatTipi = $KapidanOdemeTahsilatTipi;
      $this->TasimaSekli = $TasimaSekli;
      $this->TeslimSekli = $TeslimSekli;
      $this->Pazaryerimi = $Pazaryerimi;
      $this->Iademi = $Iademi;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setKargoTuru($KargoTuru)
    {
      $this->KargoTuru = $KargoTuru;
      return $this;
    }

    /**
     * @return int
     */
    public function getOdemeTipi()
    {
      return $this->OdemeTipi;
    }

    /**
     * @param int $OdemeTipi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setOdemeTipi($OdemeTipi)
    {
      $this->OdemeTipi = $OdemeTipi;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setAdet($Adet)
    {
      $this->Adet = $Adet;
      return $this;
    }

    /**
     * @return string
     */
    public function getBirimDesi()
    {
      return $this->BirimDesi;
    }

    /**
     * @param string $BirimDesi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setBirimDesi($BirimDesi)
    {
      $this->BirimDesi = $BirimDesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getBirimKg()
    {
      return $this->BirimKg;
    }

    /**
     * @param string $BirimKg
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setKapidanOdemeTahsilatTipi($KapidanOdemeTahsilatTipi)
    {
      $this->KapidanOdemeTahsilatTipi = $KapidanOdemeTahsilatTipi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKapidanOdemeTutari()
    {
      return $this->KapidanOdemeTutari;
    }

    /**
     * @param string $KapidanOdemeTutari
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setEkHizmetler($EkHizmetler)
    {
      $this->EkHizmetler = $EkHizmetler;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setTasimaSekli($TasimaSekli)
    {
      $this->TasimaSekli = $TasimaSekli;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setTeslimSekli($TeslimSekli)
    {
      $this->TeslimSekli = $TeslimSekli;
      return $this;
    }

    /**
     * @return string
     */
    public function getSevkAdresi()
    {
      return $this->SevkAdresi;
    }

    /**
     * @param string $SevkAdresi
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setSevkAdresi($SevkAdresi)
    {
      $this->SevkAdresi = $SevkAdresi;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setGonderiSekli($GonderiSekli)
    {
      $this->GonderiSekli = $GonderiSekli;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setEntegrasyonFirmasi($EntegrasyonFirmasi)
    {
      $this->EntegrasyonFirmasi = $EntegrasyonFirmasi;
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
     * @return \FurkanMeclis\SuratKargo\Data\GonderiModel
     */
    public function setIademi($Iademi)
    {
      $this->Iademi = $Iademi;
      return $this;
    }

}
