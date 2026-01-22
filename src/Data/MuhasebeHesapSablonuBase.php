<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class MuhasebeHesapSablonuBase extends SerendipEntity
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
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesapSablonuBase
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
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesapSablonuBase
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
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesapSablonuBase
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

}
