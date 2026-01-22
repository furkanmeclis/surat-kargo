<?php

namespace FurkanMeclis\SuratKargo\Data;

class KWebGonderenDepartman extends Entity
{

    /**
     * @var KCari $GonderenCari
     */
    protected $GonderenCari = null;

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
     * @return KCari
     */
    public function getGonderenCari()
    {
      return $this->GonderenCari;
    }

    /**
     * @param KCari $GonderenCari
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderenDepartman
     */
    public function setGonderenCari($GonderenCari)
    {
      $this->GonderenCari = $GonderenCari;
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderenDepartman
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
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderenDepartman
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

}
