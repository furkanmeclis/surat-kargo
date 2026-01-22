<?php

namespace FurkanMeclis\SuratKargo\Data;

class KTesFatProforma extends Entity
{

    /**
     * @var KFaturaPointer $Fatura
     */
    protected $Fatura = null;

    /**
     * @var KTesellumPointer $Tesellum
     */
    protected $Tesellum = null;

    /**
     * @var string $GonderininTanimi
     */
    protected $GonderininTanimi = null;

    /**
     * @var string $GonderininTarifeKodu
     */
    protected $GonderininTarifeKodu = null;

    /**
     * @var string $Mensei
     */
    protected $Mensei = null;

    /**
     * @var int $Adet
     */
    protected $Adet = null;

    /**
     * @var float $BirimFiyat
     */
    protected $BirimFiyat = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $Adet
     * @param float $BirimFiyat
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Adet, $BirimFiyat)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Adet = $Adet;
      $this->BirimFiyat = $BirimFiyat;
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
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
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
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
     */
    public function setTesellum($Tesellum)
    {
      $this->Tesellum = $Tesellum;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderininTanimi()
    {
      return $this->GonderininTanimi;
    }

    /**
     * @param string $GonderininTanimi
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
     */
    public function setGonderininTanimi($GonderininTanimi)
    {
      $this->GonderininTanimi = $GonderininTanimi;
      return $this;
    }

    /**
     * @return string
     */
    public function getGonderininTarifeKodu()
    {
      return $this->GonderininTarifeKodu;
    }

    /**
     * @param string $GonderininTarifeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
     */
    public function setGonderininTarifeKodu($GonderininTarifeKodu)
    {
      $this->GonderininTarifeKodu = $GonderininTarifeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getMensei()
    {
      return $this->Mensei;
    }

    /**
     * @param string $Mensei
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
     */
    public function setMensei($Mensei)
    {
      $this->Mensei = $Mensei;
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
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
     */
    public function setAdet($Adet)
    {
      $this->Adet = $Adet;
      return $this;
    }

    /**
     * @return float
     */
    public function getBirimFiyat()
    {
      return $this->BirimFiyat;
    }

    /**
     * @param float $BirimFiyat
     * @return \FurkanMeclis\SuratKargo\Data\KTesFatProforma
     */
    public function setBirimFiyat($BirimFiyat)
    {
      $this->BirimFiyat = $BirimFiyat;
      return $this;
    }

}
