<?php

namespace FurkanMeclis\SuratKargo\Data;

class DovizTuruPointer extends Pointer
{

    /**
     * @var DovizTuru $Value2
     */
    protected $Value2 = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     */
    public function __construct($ReadState, $ObjId)
    {
      parent::__construct($ReadState, $ObjId);
    }

    /**
     * @return DovizTuru
     */
    public function getValue2()
    {
      return $this->Value2;
    }

    /**
     * @param DovizTuru $Value2
     * @return \FurkanMeclis\SuratKargo\Data\DovizTuruPointer
     */
    public function setValue2($Value2)
    {
      $this->Value2 = $Value2;
      return $this;
    }

}
