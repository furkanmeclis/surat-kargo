<?php

namespace FurkanMeclis\SuratKargo\Data;

class KasaHesabi extends Hesap
{

    /**
     * @var DovizTuruPointer $IslemDovizi
     */
    protected $IslemDovizi = null;

    /**
     * @var Adres $Adresi
     */
    protected $Adresi = null;

    /**
     * @var MuhasebeHesabiPointer $MuhasebeKodu
     */
    protected $MuhasebeKodu = null;

    /**
     * @var KasaMuhasebeHesapSablonuPointer $MuhasebeHesapSablonu
     */
    protected $MuhasebeHesapSablonu = null;

    /**
     * @var ArrayOfKasaHesabiBakiye $Bakiyeler
     */
    protected $Bakiyeler = null;

    /**
     * @var YetkiPointer $ReferansYetki
     */
    protected $ReferansYetki = null;

    /**
     * @var float $IslemLimiti
     */
    protected $IslemLimiti = null;

    /**
     * @var float $AylikIslemLimiti
     */
    protected $AylikIslemLimiti = null;

    /**
     * @var boolean $NegatifOlamaz
     */
    protected $NegatifOlamaz = null;

    /**
     * @var \DateTime $OnayTarihi
     */
    protected $OnayTarihi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $IslemLimiti
     * @param float $AylikIslemLimiti
     * @param boolean $NegatifOlamaz
     * @param \DateTime $OnayTarihi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $IslemLimiti, $AylikIslemLimiti, $NegatifOlamaz, \DateTime $OnayTarihi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->IslemLimiti = $IslemLimiti;
      $this->AylikIslemLimiti = $AylikIslemLimiti;
      $this->NegatifOlamaz = $NegatifOlamaz;
      $this->OnayTarihi = $OnayTarihi->format(\DateTime::ATOM);
    }

    /**
     * @return DovizTuruPointer
     */
    public function getIslemDovizi()
    {
      return $this->IslemDovizi;
    }

    /**
     * @param DovizTuruPointer $IslemDovizi
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setIslemDovizi($IslemDovizi)
    {
      $this->IslemDovizi = $IslemDovizi;
      return $this;
    }

    /**
     * @return Adres
     */
    public function getAdresi()
    {
      return $this->Adresi;
    }

    /**
     * @param Adres $Adresi
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setAdresi($Adresi)
    {
      $this->Adresi = $Adresi;
      return $this;
    }

    /**
     * @return MuhasebeHesabiPointer
     */
    public function getMuhasebeKodu()
    {
      return $this->MuhasebeKodu;
    }

    /**
     * @param MuhasebeHesabiPointer $MuhasebeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setMuhasebeKodu($MuhasebeKodu)
    {
      $this->MuhasebeKodu = $MuhasebeKodu;
      return $this;
    }

    /**
     * @return KasaMuhasebeHesapSablonuPointer
     */
    public function getMuhasebeHesapSablonu()
    {
      return $this->MuhasebeHesapSablonu;
    }

    /**
     * @param KasaMuhasebeHesapSablonuPointer $MuhasebeHesapSablonu
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setMuhasebeHesapSablonu($MuhasebeHesapSablonu)
    {
      $this->MuhasebeHesapSablonu = $MuhasebeHesapSablonu;
      return $this;
    }

    /**
     * @return ArrayOfKasaHesabiBakiye
     */
    public function getBakiyeler()
    {
      return $this->Bakiyeler;
    }

    /**
     * @param ArrayOfKasaHesabiBakiye $Bakiyeler
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setBakiyeler($Bakiyeler)
    {
      $this->Bakiyeler = $Bakiyeler;
      return $this;
    }

    /**
     * @return YetkiPointer
     */
    public function getReferansYetki()
    {
      return $this->ReferansYetki;
    }

    /**
     * @param YetkiPointer $ReferansYetki
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setReferansYetki($ReferansYetki)
    {
      $this->ReferansYetki = $ReferansYetki;
      return $this;
    }

    /**
     * @return float
     */
    public function getIslemLimiti()
    {
      return $this->IslemLimiti;
    }

    /**
     * @param float $IslemLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setIslemLimiti($IslemLimiti)
    {
      $this->IslemLimiti = $IslemLimiti;
      return $this;
    }

    /**
     * @return float
     */
    public function getAylikIslemLimiti()
    {
      return $this->AylikIslemLimiti;
    }

    /**
     * @param float $AylikIslemLimiti
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setAylikIslemLimiti($AylikIslemLimiti)
    {
      $this->AylikIslemLimiti = $AylikIslemLimiti;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getNegatifOlamaz()
    {
      return $this->NegatifOlamaz;
    }

    /**
     * @param boolean $NegatifOlamaz
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setNegatifOlamaz($NegatifOlamaz)
    {
      $this->NegatifOlamaz = $NegatifOlamaz;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOnayTarihi()
    {
      if ($this->OnayTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OnayTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OnayTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KasaHesabi
     */
    public function setOnayTarihi(\DateTime $OnayTarihi)
    {
      $this->OnayTarihi = $OnayTarihi->format(\DateTime::ATOM);
      return $this;
    }

}
