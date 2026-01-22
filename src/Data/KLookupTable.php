<?php

namespace FurkanMeclis\SuratKargo\Data;

class KLookupTable extends Entity
{

    /**
     * @var string $Tip
     */
    protected $Tip = null;

    /**
     * @var string $Kod
     */
    protected $Kod = null;

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var string $SistemParametreKod
     */
    protected $SistemParametreKod = null;

    /**
     * @var string $Deger
     */
    protected $Deger = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var int $BagliOlduguKategori_ObjId
     */
    protected $BagliOlduguKategori_ObjId = null;

    /**
     * @var string $Kaynak
     */
    protected $Kaynak = null;

    /**
     * @var int $ValueChanged_ObjId
     */
    protected $ValueChanged_ObjId = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $BagliOlduguKategori_ObjId
     * @param int $ValueChanged_ObjId
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $BagliOlduguKategori_ObjId, $ValueChanged_ObjId)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->BagliOlduguKategori_ObjId = $BagliOlduguKategori_ObjId;
      $this->ValueChanged_ObjId = $ValueChanged_ObjId;
    }

    /**
     * @return string
     */
    public function getTip()
    {
      return $this->Tip;
    }

    /**
     * @param string $Tip
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setTip($Tip)
    {
      $this->Tip = $Tip;
      return $this;
    }

    /**
     * @return string
     */
    public function getKod()
    {
      return $this->Kod;
    }

    /**
     * @param string $Kod
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setKod($Kod)
    {
      $this->Kod = $Kod;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
      return $this;
    }

    /**
     * @return string
     */
    public function getSistemParametreKod()
    {
      return $this->SistemParametreKod;
    }

    /**
     * @param string $SistemParametreKod
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setSistemParametreKod($SistemParametreKod)
    {
      $this->SistemParametreKod = $SistemParametreKod;
      return $this;
    }

    /**
     * @return string
     */
    public function getDeger()
    {
      return $this->Deger;
    }

    /**
     * @param string $Deger
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setDeger($Deger)
    {
      $this->Deger = $Deger;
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
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return int
     */
    public function getBagliOlduguKategori_ObjId()
    {
      return $this->BagliOlduguKategori_ObjId;
    }

    /**
     * @param int $BagliOlduguKategori_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setBagliOlduguKategori_ObjId($BagliOlduguKategori_ObjId)
    {
      $this->BagliOlduguKategori_ObjId = $BagliOlduguKategori_ObjId;
      return $this;
    }

    /**
     * @return string
     */
    public function getKaynak()
    {
      return $this->Kaynak;
    }

    /**
     * @param string $Kaynak
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setKaynak($Kaynak)
    {
      $this->Kaynak = $Kaynak;
      return $this;
    }

    /**
     * @return int
     */
    public function getValueChanged_ObjId()
    {
      return $this->ValueChanged_ObjId;
    }

    /**
     * @param int $ValueChanged_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTable
     */
    public function setValueChanged_ObjId($ValueChanged_ObjId)
    {
      $this->ValueChanged_ObjId = $ValueChanged_ObjId;
      return $this;
    }

}
