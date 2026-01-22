<?php

namespace FurkanMeclis\SuratKargo\Data;

class KDesiKgKontrol extends Entity
{

    /**
     * @var KSubePointer $IslemSube
     */
    protected $IslemSube = null;

    /**
     * @var KSubePointer $CikisSube
     */
    protected $CikisSube = null;

    /**
     * @var KSubePointer $CikisBolge
     */
    protected $CikisBolge = null;

    /**
     * @var KSubePointer $VarisSube
     */
    protected $VarisSube = null;

    /**
     * @var KAracKaraPointer $Arac
     */
    protected $Arac = null;

    /**
     * @var string $Plaka
     */
    protected $Plaka = null;

    /**
     * @var \DateTime $TutanakTarihi
     */
    protected $TutanakTarihi = null;

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var KFaturaPointer $Fatura
     */
    protected $Fatura = null;

    /**
     * @var string $EvrakSeriNo
     */
    protected $EvrakSeriNo = null;

    /**
     * @var float $EvrakSiraNo
     */
    protected $EvrakSiraNo = null;

    /**
     * @var \DateTime $EvrakTarih
     */
    protected $EvrakTarih = null;

    /**
     * @var int $EvrakParcaAdedi
     */
    protected $EvrakParcaAdedi = null;

    /**
     * @var int $OlcumParcaAdedi
     */
    protected $OlcumParcaAdedi = null;

    /**
     * @var float $EvrakDesi
     */
    protected $EvrakDesi = null;

    /**
     * @var float $OlcumDesi
     */
    protected $OlcumDesi = null;

    /**
     * @var float $EvrakKg
     */
    protected $EvrakKg = null;

    /**
     * @var float $OlcumKg
     */
    protected $OlcumKg = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var boolean $EvrakIptalBaslat
     */
    protected $EvrakIptalBaslat = null;

    /**
     * @var KEvrakIptalPointer $EvrakIptal
     */
    protected $EvrakIptal = null;

    /**
     * @var string $YeniEvrakSeriNo
     */
    protected $YeniEvrakSeriNo = null;

    /**
     * @var float $YeniEvrakSiraNo
     */
    protected $YeniEvrakSiraNo = null;

    /**
     * @var boolean $IsKEKFaturasi
     */
    protected $IsKEKFaturasi = null;

    /**
     * @var KEKTuru $KekTuru
     */
    protected $KekTuru = null;

    /**
     * @var KDesiKgKontrolFaturalasmamaNedeni $FaturalanmamaNedenleri
     */
    protected $FaturalanmamaNedenleri = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $TutanakTarihi
     * @param float $EvrakSiraNo
     * @param \DateTime $EvrakTarih
     * @param int $EvrakParcaAdedi
     * @param int $OlcumParcaAdedi
     * @param float $EvrakDesi
     * @param float $OlcumDesi
     * @param float $EvrakKg
     * @param float $OlcumKg
     * @param boolean $EvrakIptalBaslat
     * @param float $YeniEvrakSiraNo
     * @param boolean $IsKEKFaturasi
     * @param KEKTuru $KekTuru
     * @param KDesiKgKontrolFaturalasmamaNedeni $FaturalanmamaNedenleri
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $TutanakTarihi, $EvrakSiraNo, \DateTime $EvrakTarih, $EvrakParcaAdedi, $OlcumParcaAdedi, $EvrakDesi, $OlcumDesi, $EvrakKg, $OlcumKg, $EvrakIptalBaslat, $YeniEvrakSiraNo, $IsKEKFaturasi, $KekTuru, $FaturalanmamaNedenleri)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->TutanakTarihi = $TutanakTarihi->format(\DateTime::ATOM);
      $this->EvrakSiraNo = $EvrakSiraNo;
      $this->EvrakTarih = $EvrakTarih->format(\DateTime::ATOM);
      $this->EvrakParcaAdedi = $EvrakParcaAdedi;
      $this->OlcumParcaAdedi = $OlcumParcaAdedi;
      $this->EvrakDesi = $EvrakDesi;
      $this->OlcumDesi = $OlcumDesi;
      $this->EvrakKg = $EvrakKg;
      $this->OlcumKg = $OlcumKg;
      $this->EvrakIptalBaslat = $EvrakIptalBaslat;
      $this->YeniEvrakSiraNo = $YeniEvrakSiraNo;
      $this->IsKEKFaturasi = $IsKEKFaturasi;
      $this->KekTuru = $KekTuru;
      $this->FaturalanmamaNedenleri = $FaturalanmamaNedenleri;
    }

    /**
     * @return KSubePointer
     */
    public function getIslemSube()
    {
      return $this->IslemSube;
    }

    /**
     * @param KSubePointer $IslemSube
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setIslemSube($IslemSube)
    {
      $this->IslemSube = $IslemSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getCikisSube()
    {
      return $this->CikisSube;
    }

    /**
     * @param KSubePointer $CikisSube
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setCikisSube($CikisSube)
    {
      $this->CikisSube = $CikisSube;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getCikisBolge()
    {
      return $this->CikisBolge;
    }

    /**
     * @param KSubePointer $CikisBolge
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setCikisBolge($CikisBolge)
    {
      $this->CikisBolge = $CikisBolge;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getVarisSube()
    {
      return $this->VarisSube;
    }

    /**
     * @param KSubePointer $VarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setVarisSube($VarisSube)
    {
      $this->VarisSube = $VarisSube;
      return $this;
    }

    /**
     * @return KAracKaraPointer
     */
    public function getArac()
    {
      return $this->Arac;
    }

    /**
     * @param KAracKaraPointer $Arac
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setArac($Arac)
    {
      $this->Arac = $Arac;
      return $this;
    }

    /**
     * @return string
     */
    public function getPlaka()
    {
      return $this->Plaka;
    }

    /**
     * @param string $Plaka
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setPlaka($Plaka)
    {
      $this->Plaka = $Plaka;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTutanakTarihi()
    {
      if ($this->TutanakTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TutanakTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TutanakTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setTutanakTarihi(\DateTime $TutanakTarihi)
    {
      $this->TutanakTarihi = $TutanakTarihi->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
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
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setFatura($Fatura)
    {
      $this->Fatura = $Fatura;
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
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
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
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakSiraNo($EvrakSiraNo)
    {
      $this->EvrakSiraNo = $EvrakSiraNo;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getEvrakTarih()
    {
      if ($this->EvrakTarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->EvrakTarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $EvrakTarih
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakTarih(\DateTime $EvrakTarih)
    {
      $this->EvrakTarih = $EvrakTarih->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getEvrakParcaAdedi()
    {
      return $this->EvrakParcaAdedi;
    }

    /**
     * @param int $EvrakParcaAdedi
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakParcaAdedi($EvrakParcaAdedi)
    {
      $this->EvrakParcaAdedi = $EvrakParcaAdedi;
      return $this;
    }

    /**
     * @return int
     */
    public function getOlcumParcaAdedi()
    {
      return $this->OlcumParcaAdedi;
    }

    /**
     * @param int $OlcumParcaAdedi
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setOlcumParcaAdedi($OlcumParcaAdedi)
    {
      $this->OlcumParcaAdedi = $OlcumParcaAdedi;
      return $this;
    }

    /**
     * @return float
     */
    public function getEvrakDesi()
    {
      return $this->EvrakDesi;
    }

    /**
     * @param float $EvrakDesi
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakDesi($EvrakDesi)
    {
      $this->EvrakDesi = $EvrakDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getOlcumDesi()
    {
      return $this->OlcumDesi;
    }

    /**
     * @param float $OlcumDesi
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setOlcumDesi($OlcumDesi)
    {
      $this->OlcumDesi = $OlcumDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getEvrakKg()
    {
      return $this->EvrakKg;
    }

    /**
     * @param float $EvrakKg
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakKg($EvrakKg)
    {
      $this->EvrakKg = $EvrakKg;
      return $this;
    }

    /**
     * @return float
     */
    public function getOlcumKg()
    {
      return $this->OlcumKg;
    }

    /**
     * @param float $OlcumKg
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setOlcumKg($OlcumKg)
    {
      $this->OlcumKg = $OlcumKg;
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
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getEvrakIptalBaslat()
    {
      return $this->EvrakIptalBaslat;
    }

    /**
     * @param boolean $EvrakIptalBaslat
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakIptalBaslat($EvrakIptalBaslat)
    {
      $this->EvrakIptalBaslat = $EvrakIptalBaslat;
      return $this;
    }

    /**
     * @return KEvrakIptalPointer
     */
    public function getEvrakIptal()
    {
      return $this->EvrakIptal;
    }

    /**
     * @param KEvrakIptalPointer $EvrakIptal
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setEvrakIptal($EvrakIptal)
    {
      $this->EvrakIptal = $EvrakIptal;
      return $this;
    }

    /**
     * @return string
     */
    public function getYeniEvrakSeriNo()
    {
      return $this->YeniEvrakSeriNo;
    }

    /**
     * @param string $YeniEvrakSeriNo
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setYeniEvrakSeriNo($YeniEvrakSeriNo)
    {
      $this->YeniEvrakSeriNo = $YeniEvrakSeriNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getYeniEvrakSiraNo()
    {
      return $this->YeniEvrakSiraNo;
    }

    /**
     * @param float $YeniEvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setYeniEvrakSiraNo($YeniEvrakSiraNo)
    {
      $this->YeniEvrakSiraNo = $YeniEvrakSiraNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKEKFaturasi()
    {
      return $this->IsKEKFaturasi;
    }

    /**
     * @param boolean $IsKEKFaturasi
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setIsKEKFaturasi($IsKEKFaturasi)
    {
      $this->IsKEKFaturasi = $IsKEKFaturasi;
      return $this;
    }

    /**
     * @return KEKTuru
     */
    public function getKekTuru()
    {
      return $this->KekTuru;
    }

    /**
     * @param KEKTuru $KekTuru
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setKekTuru($KekTuru)
    {
      $this->KekTuru = $KekTuru;
      return $this;
    }

    /**
     * @return KDesiKgKontrolFaturalasmamaNedeni
     */
    public function getFaturalanmamaNedenleri()
    {
      return $this->FaturalanmamaNedenleri;
    }

    /**
     * @param KDesiKgKontrolFaturalasmamaNedeni $FaturalanmamaNedenleri
     * @return \FurkanMeclis\SuratKargo\Data\KDesiKgKontrol
     */
    public function setFaturalanmamaNedenleri($FaturalanmamaNedenleri)
    {
      $this->FaturalanmamaNedenleri = $FaturalanmamaNedenleri;
      return $this;
    }

}
