<?php

namespace FurkanMeclis\SuratKargo\Data;

class KMesafeDerece extends Tanim
{

    /**
     * @var float $Baslangic
     */
    protected $Baslangic = null;

    /**
     * @var float $Bitis
     */
    protected $Bitis = null;

    /**
     * @var float $Mesafe
     */
    protected $Mesafe = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param float $Baslangic
     * @param float $Bitis
     * @param float $Mesafe
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Baslangic, $Bitis, $Mesafe)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Baslangic = $Baslangic;
      $this->Bitis = $Bitis;
      $this->Mesafe = $Mesafe;
    }

    /**
     * @return float
     */
    public function getBaslangic()
    {
      return $this->Baslangic;
    }

    /**
     * @param float $Baslangic
     * @return \FurkanMeclis\SuratKargo\Data\KMesafeDerece
     */
    public function setBaslangic($Baslangic)
    {
      $this->Baslangic = $Baslangic;
      return $this;
    }

    /**
     * @return float
     */
    public function getBitis()
    {
      return $this->Bitis;
    }

    /**
     * @param float $Bitis
     * @return \FurkanMeclis\SuratKargo\Data\KMesafeDerece
     */
    public function setBitis($Bitis)
    {
      $this->Bitis = $Bitis;
      return $this;
    }

    /**
     * @return float
     */
    public function getMesafe()
    {
      return $this->Mesafe;
    }

    /**
     * @param float $Mesafe
     * @return \FurkanMeclis\SuratKargo\Data\KMesafeDerece
     */
    public function setMesafe($Mesafe)
    {
      $this->Mesafe = $Mesafe;
      return $this;
    }

}
