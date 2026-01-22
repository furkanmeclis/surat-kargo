<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class Evrak extends EvrakBase
{

    /**
     * @var FaaliyetMerkeziPointer $FaaliyetMerkezi
     */
    protected $FaaliyetMerkezi = null;

    /**
     * @var FaaliyetMerkeziMaliyetHavuzuPointer $MaliyetHavuzu
     */
    protected $MaliyetHavuzu = null;

    /**
     * @var FaaliyetMerkeziDagitimAnahtariPointer $DagitimAnahtari
     */
    protected $DagitimAnahtari = null;

    /**
     * @var DovizliTutar $ToplamTutar
     */
    protected $ToplamTutar = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $Tarih
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $Tarih)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Tarih);
    }

    /**
     * @return FaaliyetMerkeziPointer
     */
    public function getFaaliyetMerkezi()
    {
      return $this->FaaliyetMerkezi;
    }

    /**
     * @param FaaliyetMerkeziPointer $FaaliyetMerkezi
     * @return \FurkanMeclis\SuratKargo\Data\Evrak
     */
    public function setFaaliyetMerkezi($FaaliyetMerkezi)
    {
      $this->FaaliyetMerkezi = $FaaliyetMerkezi;
      return $this;
    }

    /**
     * @return FaaliyetMerkeziMaliyetHavuzuPointer
     */
    public function getMaliyetHavuzu()
    {
      return $this->MaliyetHavuzu;
    }

    /**
     * @param FaaliyetMerkeziMaliyetHavuzuPointer $MaliyetHavuzu
     * @return \FurkanMeclis\SuratKargo\Data\Evrak
     */
    public function setMaliyetHavuzu($MaliyetHavuzu)
    {
      $this->MaliyetHavuzu = $MaliyetHavuzu;
      return $this;
    }

    /**
     * @return FaaliyetMerkeziDagitimAnahtariPointer
     */
    public function getDagitimAnahtari()
    {
      return $this->DagitimAnahtari;
    }

    /**
     * @param FaaliyetMerkeziDagitimAnahtariPointer $DagitimAnahtari
     * @return \FurkanMeclis\SuratKargo\Data\Evrak
     */
    public function setDagitimAnahtari($DagitimAnahtari)
    {
      $this->DagitimAnahtari = $DagitimAnahtari;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getToplamTutar()
    {
      return $this->ToplamTutar;
    }

    /**
     * @param DovizliTutar $ToplamTutar
     * @return \FurkanMeclis\SuratKargo\Data\Evrak
     */
    public function setToplamTutar($ToplamTutar)
    {
      $this->ToplamTutar = $ToplamTutar;
      return $this;
    }

}
