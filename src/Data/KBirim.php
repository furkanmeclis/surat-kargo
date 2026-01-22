<?php

namespace FurkanMeclis\SuratKargo\Data;

class KBirim extends Tanim
{

    /**
     * @var float $DesiBas
     */
    protected $DesiBas = null;

    /**
     * @var float $DesiBit
     */
    protected $DesiBit = null;

    /**
     * @var boolean $KargoTakipVar
     */
    protected $KargoTakipVar = null;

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
     * @param float $DesiBas
     * @param float $DesiBit
     * @param boolean $KargoTakipVar
     * @param float $BirimFiyat
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $DesiBas, $DesiBit, $KargoTakipVar, $BirimFiyat)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->DesiBas = $DesiBas;
      $this->DesiBit = $DesiBit;
      $this->KargoTakipVar = $KargoTakipVar;
      $this->BirimFiyat = $BirimFiyat;
    }

    /**
     * @return float
     */
    public function getDesiBas()
    {
      return $this->DesiBas;
    }

    /**
     * @param float $DesiBas
     * @return \FurkanMeclis\SuratKargo\Data\KBirim
     */
    public function setDesiBas($DesiBas)
    {
      $this->DesiBas = $DesiBas;
      return $this;
    }

    /**
     * @return float
     */
    public function getDesiBit()
    {
      return $this->DesiBit;
    }

    /**
     * @param float $DesiBit
     * @return \FurkanMeclis\SuratKargo\Data\KBirim
     */
    public function setDesiBit($DesiBit)
    {
      $this->DesiBit = $DesiBit;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKargoTakipVar()
    {
      return $this->KargoTakipVar;
    }

    /**
     * @param boolean $KargoTakipVar
     * @return \FurkanMeclis\SuratKargo\Data\KBirim
     */
    public function setKargoTakipVar($KargoTakipVar)
    {
      $this->KargoTakipVar = $KargoTakipVar;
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
     * @return \FurkanMeclis\SuratKargo\Data\KBirim
     */
    public function setBirimFiyat($BirimFiyat)
    {
      $this->BirimFiyat = $BirimFiyat;
      return $this;
    }

}
