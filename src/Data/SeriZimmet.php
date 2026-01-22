<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class SeriZimmet extends Entity
{

    /**
     * @var string $Seri
     */
    protected $Seri = null;

    /**
     * @var float $BaslangicSira
     */
    protected $BaslangicSira = null;

    /**
     * @var float $BitisSira
     */
    protected $BitisSira = null;

    /**
     * @var float $SonKullanilanSira
     */
    protected $SonKullanilanSira = null;

    /**
     * @var ZimmetDurum $ZimmetDurumu
     */
    protected $ZimmetDurumu = null;

    /**
     * @var ZimmetTuru $Kaynak
     */
    protected $Kaynak = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $BaslangicSira
     * @param float $BitisSira
     * @param float $SonKullanilanSira
     * @param ZimmetDurum $ZimmetDurumu
     * @param ZimmetTuru $Kaynak
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $BaslangicSira, $BitisSira, $SonKullanilanSira, $ZimmetDurumu, $Kaynak)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->BaslangicSira = $BaslangicSira;
      $this->BitisSira = $BitisSira;
      $this->SonKullanilanSira = $SonKullanilanSira;
      $this->ZimmetDurumu = $ZimmetDurumu;
      $this->Kaynak = $Kaynak;
    }

    /**
     * @return string
     */
    public function getSeri()
    {
      return $this->Seri;
    }

    /**
     * @param string $Seri
     * @return \FurkanMeclis\SuratKargo\Data\SeriZimmet
     */
    public function setSeri($Seri)
    {
      $this->Seri = $Seri;
      return $this;
    }

    /**
     * @return float
     */
    public function getBaslangicSira()
    {
      return $this->BaslangicSira;
    }

    /**
     * @param float $BaslangicSira
     * @return \FurkanMeclis\SuratKargo\Data\SeriZimmet
     */
    public function setBaslangicSira($BaslangicSira)
    {
      $this->BaslangicSira = $BaslangicSira;
      return $this;
    }

    /**
     * @return float
     */
    public function getBitisSira()
    {
      return $this->BitisSira;
    }

    /**
     * @param float $BitisSira
     * @return \FurkanMeclis\SuratKargo\Data\SeriZimmet
     */
    public function setBitisSira($BitisSira)
    {
      $this->BitisSira = $BitisSira;
      return $this;
    }

    /**
     * @return float
     */
    public function getSonKullanilanSira()
    {
      return $this->SonKullanilanSira;
    }

    /**
     * @param float $SonKullanilanSira
     * @return \FurkanMeclis\SuratKargo\Data\SeriZimmet
     */
    public function setSonKullanilanSira($SonKullanilanSira)
    {
      $this->SonKullanilanSira = $SonKullanilanSira;
      return $this;
    }

    /**
     * @return ZimmetDurum
     */
    public function getZimmetDurumu()
    {
      return $this->ZimmetDurumu;
    }

    /**
     * @param ZimmetDurum $ZimmetDurumu
     * @return \FurkanMeclis\SuratKargo\Data\SeriZimmet
     */
    public function setZimmetDurumu($ZimmetDurumu)
    {
      $this->ZimmetDurumu = $ZimmetDurumu;
      return $this;
    }

    /**
     * @return ZimmetTuru
     */
    public function getKaynak()
    {
      return $this->Kaynak;
    }

    /**
     * @param ZimmetTuru $Kaynak
     * @return \FurkanMeclis\SuratKargo\Data\SeriZimmet
     */
    public function setKaynak($Kaynak)
    {
      $this->Kaynak = $Kaynak;
      return $this;
    }

}
