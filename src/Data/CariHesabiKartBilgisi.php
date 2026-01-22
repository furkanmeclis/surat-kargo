<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariHesabiKartBilgisi extends SerendipEntity
{

    /**
     * @var string $KartNoIlk4Hane
     */
    protected $KartNoIlk4Hane = null;

    /**
     * @var string $KartNoSon4Hane
     */
    protected $KartNoSon4Hane = null;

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
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
    }

    /**
     * @return string
     */
    public function getKartNoIlk4Hane()
    {
      return $this->KartNoIlk4Hane;
    }

    /**
     * @param string $KartNoIlk4Hane
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiKartBilgisi
     */
    public function setKartNoIlk4Hane($KartNoIlk4Hane)
    {
      $this->KartNoIlk4Hane = $KartNoIlk4Hane;
      return $this;
    }

    /**
     * @return string
     */
    public function getKartNoSon4Hane()
    {
      return $this->KartNoSon4Hane;
    }

    /**
     * @param string $KartNoSon4Hane
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiKartBilgisi
     */
    public function setKartNoSon4Hane($KartNoSon4Hane)
    {
      $this->KartNoSon4Hane = $KartNoSon4Hane;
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
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiKartBilgisi
     */
    public function setCariHesabi($CariHesabi)
    {
      $this->CariHesabi = $CariHesabi;
      return $this;
    }

}
