<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariFisiPointer extends Pointer
{

    /**
     * @var CariFisi $Value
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
     * @return CariFisi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param CariFisi $Value
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
