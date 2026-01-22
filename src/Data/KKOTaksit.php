<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKOTaksit extends SerendipEntity
{

    /**
     * @var \DateTime $VadeTarihi
     */
    protected $VadeTarihi = null;

    /**
     * @var int $TaksitSayisi
     */
    protected $TaksitSayisi = null;

    /**
     * @var int $TaksitNo
     */
    protected $TaksitNo = null;

    /**
     * @var KTesellum $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var KFatura $Fatura
     */
    protected $Fatura = null;

    /**
     * @var FATTES $EvrakTuru
     */
    protected $EvrakTuru = null;

    /**
     * @var string $SeriNo
     */
    protected $SeriNo = null;

    /**
     * @var float $SiraNo
     */
    protected $SiraNo = null;

    /**
     * @var DovizliTutar $KargoKesintiBedeli
     */
    protected $KargoKesintiBedeli = null;

    /**
     * @var DovizliTutar $TaksitTutari
     */
    protected $TaksitTutari = null;

    /**
     * @var DovizliTutar $OdenecekTutar
     */
    protected $OdenecekTutar = null;

    /**
     * @var KKOTaksitDurum $Durumu
     */
    protected $Durumu = null;

    /**
     * @var KKOCariHareketiPointer $KOCariHareketi
     */
    protected $KOCariHareketi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $VadeTarihi
     * @param int $TaksitSayisi
     * @param int $TaksitNo
     * @param FATTES $EvrakTuru
     * @param float $SiraNo
     * @param KKOTaksitDurum $Durumu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $VadeTarihi, $TaksitSayisi, $TaksitNo, $EvrakTuru, $SiraNo, $Durumu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->VadeTarihi = $VadeTarihi->format(\DateTime::ATOM);
      $this->TaksitSayisi = $TaksitSayisi;
      $this->TaksitNo = $TaksitNo;
      $this->EvrakTuru = $EvrakTuru;
      $this->SiraNo = $SiraNo;
      $this->Durumu = $Durumu;
    }

    /**
     * @return \DateTime
     */
    public function getVadeTarihi()
    {
      if ($this->VadeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->VadeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $VadeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setVadeTarihi(\DateTime $VadeTarihi)
    {
      $this->VadeTarihi = $VadeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return int
     */
    public function getTaksitSayisi()
    {
      return $this->TaksitSayisi;
    }

    /**
     * @param int $TaksitSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setTaksitSayisi($TaksitSayisi)
    {
      $this->TaksitSayisi = $TaksitSayisi;
      return $this;
    }

    /**
     * @return int
     */
    public function getTaksitNo()
    {
      return $this->TaksitNo;
    }

    /**
     * @param int $TaksitNo
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setTaksitNo($TaksitNo)
    {
      $this->TaksitNo = $TaksitNo;
      return $this;
    }

    /**
     * @return KTesellum
     */
    public function getTesellum()
    {
      return $this->Tesellum;
    }

    /**
     * @param KTesellum $Tesellum
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return KFatura
     */
    public function getFatura()
    {
      return $this->Fatura;
    }

    /**
     * @param KFatura $Fatura
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setFatura($Fatura)
    {
      $this->Fatura = $Fatura;
      return $this;
    }

    /**
     * @return FATTES
     */
    public function getEvrakTuru()
    {
      return $this->EvrakTuru;
    }

    /**
     * @param FATTES $EvrakTuru
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setEvrakTuru($EvrakTuru)
    {
      $this->EvrakTuru = $EvrakTuru;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeriNo()
    {
      return $this->SeriNo;
    }

    /**
     * @param string $SeriNo
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setSeriNo($SeriNo)
    {
      $this->SeriNo = $SeriNo;
      return $this;
    }

    /**
     * @return float
     */
    public function getSiraNo()
    {
      return $this->SiraNo;
    }

    /**
     * @param float $SiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setSiraNo($SiraNo)
    {
      $this->SiraNo = $SiraNo;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getKargoKesintiBedeli()
    {
      return $this->KargoKesintiBedeli;
    }

    /**
     * @param DovizliTutar $KargoKesintiBedeli
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setKargoKesintiBedeli($KargoKesintiBedeli)
    {
      $this->KargoKesintiBedeli = $KargoKesintiBedeli;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTaksitTutari()
    {
      return $this->TaksitTutari;
    }

    /**
     * @param DovizliTutar $TaksitTutari
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setTaksitTutari($TaksitTutari)
    {
      $this->TaksitTutari = $TaksitTutari;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getOdenecekTutar()
    {
      return $this->OdenecekTutar;
    }

    /**
     * @param DovizliTutar $OdenecekTutar
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setOdenecekTutar($OdenecekTutar)
    {
      $this->OdenecekTutar = $OdenecekTutar;
      return $this;
    }

    /**
     * @return KKOTaksitDurum
     */
    public function getDurumu()
    {
      return $this->Durumu;
    }

    /**
     * @param KKOTaksitDurum $Durumu
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setDurumu($Durumu)
    {
      $this->Durumu = $Durumu;
      return $this;
    }

    /**
     * @return KKOCariHareketiPointer
     */
    public function getKOCariHareketi()
    {
      return $this->KOCariHareketi;
    }

    /**
     * @param KKOCariHareketiPointer $KOCariHareketi
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksit
     */
    public function setKOCariHareketi($KOCariHareketi)
    {
      $this->KOCariHareketi = $KOCariHareketi;
      return $this;
    }

}
