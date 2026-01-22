<?php

namespace FurkanMeclis\SuratKargo\Data;

class KProje extends Entity
{

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var ProjeTur $Tur
     */
    protected $Tur = null;

    /**
     * @var KSubePointer $Sube
     */
    protected $Sube = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param ProjeTur $Tur
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tur)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Tur = $Tur;
    }

    /**
     * @return string
     */
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\KProje
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\KProje
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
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
     * @return \FurkanMeclis\SuratKargo\Data\KProje
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return ProjeTur
     */
    public function getTur()
    {
      return $this->Tur;
    }

    /**
     * @param ProjeTur $Tur
     * @return \FurkanMeclis\SuratKargo\Data\KProje
     */
    public function setTur($Tur)
    {
      $this->Tur = $Tur;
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
     * @return \FurkanMeclis\SuratKargo\Data\KProje
     */
    public function setSube($Sube)
    {
      $this->Sube = $Sube;
      return $this;
    }

}
