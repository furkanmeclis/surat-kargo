<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class Bakiye extends SerendipEntity
{

    /**
     * @var DovizliTutar $BorcBakiye
     */
    protected $BorcBakiye = null;

    /**
     * @var DovizliTutar $AlacakBakiye
     */
    protected $AlacakBakiye = null;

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
     * @return DovizliTutar
     */
    public function getBorcBakiye()
    {
      return $this->BorcBakiye;
    }

    /**
     * @param DovizliTutar $BorcBakiye
     * @return \FurkanMeclis\SuratKargo\Data\Bakiye
     */
    public function setBorcBakiye($BorcBakiye)
    {
      $this->BorcBakiye = $BorcBakiye;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getAlacakBakiye()
    {
      return $this->AlacakBakiye;
    }

    /**
     * @param DovizliTutar $AlacakBakiye
     * @return \FurkanMeclis\SuratKargo\Data\Bakiye
     */
    public function setAlacakBakiye($AlacakBakiye)
    {
      $this->AlacakBakiye = $AlacakBakiye;
      return $this;
    }

}
