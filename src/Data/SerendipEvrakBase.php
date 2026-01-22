<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class SerendipEvrakBase extends SerendipEntity
{

    /**
     * @var \DateTime $Tarih
     */
    protected $Tarih = null;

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
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
    }

    /**
     * @return \DateTime
     */
    public function getTarih()
    {
      if ($this->Tarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Tarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Tarih
     * @return \FurkanMeclis\SuratKargo\Data\SerendipEvrakBase
     */
    public function setTarih(\DateTime $Tarih)
    {
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
      return $this;
    }

}
