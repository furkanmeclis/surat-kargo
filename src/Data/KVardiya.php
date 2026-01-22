<?php

namespace FurkanMeclis\SuratKargo\Data;

class KVardiya extends Entity
{

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var string $BasSaat
     */
    protected $BasSaat = null;

    /**
     * @var string $BitSaat
     */
    protected $BitSaat = null;

    /**
     * @var string $CumBasSaat
     */
    protected $CumBasSaat = null;

    /**
     * @var string $CumBitSaat
     */
    protected $CumBitSaat = null;

    /**
     * @var string $PazBasSaat
     */
    protected $PazBasSaat = null;

    /**
     * @var string $PazBitSaat
     */
    protected $PazBitSaat = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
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
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
      return $this;
    }

    /**
     * @return string
     */
    public function getBasSaat()
    {
      return $this->BasSaat;
    }

    /**
     * @param string $BasSaat
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setBasSaat($BasSaat)
    {
      $this->BasSaat = $BasSaat;
      return $this;
    }

    /**
     * @return string
     */
    public function getBitSaat()
    {
      return $this->BitSaat;
    }

    /**
     * @param string $BitSaat
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setBitSaat($BitSaat)
    {
      $this->BitSaat = $BitSaat;
      return $this;
    }

    /**
     * @return string
     */
    public function getCumBasSaat()
    {
      return $this->CumBasSaat;
    }

    /**
     * @param string $CumBasSaat
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setCumBasSaat($CumBasSaat)
    {
      $this->CumBasSaat = $CumBasSaat;
      return $this;
    }

    /**
     * @return string
     */
    public function getCumBitSaat()
    {
      return $this->CumBitSaat;
    }

    /**
     * @param string $CumBitSaat
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setCumBitSaat($CumBitSaat)
    {
      $this->CumBitSaat = $CumBitSaat;
      return $this;
    }

    /**
     * @return string
     */
    public function getPazBasSaat()
    {
      return $this->PazBasSaat;
    }

    /**
     * @param string $PazBasSaat
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setPazBasSaat($PazBasSaat)
    {
      $this->PazBasSaat = $PazBasSaat;
      return $this;
    }

    /**
     * @return string
     */
    public function getPazBitSaat()
    {
      return $this->PazBitSaat;
    }

    /**
     * @param string $PazBitSaat
     * @return \FurkanMeclis\SuratKargo\Data\KVardiya
     */
    public function setPazBitSaat($PazBitSaat)
    {
      $this->PazBitSaat = $PazBitSaat;
      return $this;
    }

}
