<?php

namespace FurkanMeclis\SuratKargo\Data;

class MuhasebelestirmeHesapTipiPointer extends Pointer
{

    /**
     * @var MuhasebelestirmeHesapTipi $Value
     */
    protected $Value = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     */
    public function __construct($ReadState, $ObjId)
    {
      parent::__construct($ReadState, $ObjId);
    }

    /**
     * @return MuhasebelestirmeHesapTipi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param MuhasebelestirmeHesapTipi $Value
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebelestirmeHesapTipiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
