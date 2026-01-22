<?php

namespace FurkanMeclis\SuratKargo\Data;

class SevkiyatTuru extends Tanim
{

    /**
     * @var boolean $B2CEkranlarindaGosterilsin
     */
    protected $B2CEkranlarindaGosterilsin = null;

    /**
     * @var CariHesabiPointer $CariHesabi
     */
    protected $CariHesabi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $B2CEkranlarindaGosterilsin
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $B2CEkranlarindaGosterilsin)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->B2CEkranlarindaGosterilsin = $B2CEkranlarindaGosterilsin;
    }

    /**
     * @return boolean
     */
    public function getB2CEkranlarindaGosterilsin()
    {
      return $this->B2CEkranlarindaGosterilsin;
    }

    /**
     * @param boolean $B2CEkranlarindaGosterilsin
     * @return \FurkanMeclis\SuratKargo\Data\SevkiyatTuru
     */
    public function setB2CEkranlarindaGosterilsin($B2CEkranlarindaGosterilsin)
    {
      $this->B2CEkranlarindaGosterilsin = $B2CEkranlarindaGosterilsin;
      return $this;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getCariHesabi()
    {
      return $this->CariHesabi;
    }

    /**
     * @param CariHesabiPointer $CariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\SevkiyatTuru
     */
    public function setCariHesabi($CariHesabi)
    {
      $this->CariHesabi = $CariHesabi;
      return $this;
    }

}
