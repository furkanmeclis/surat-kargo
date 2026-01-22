<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariFisiSatiriPointer extends Pointer
{

    /**
     * @var CariFisiSatiri $Value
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
     * @return CariFisiSatiri
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param CariFisiSatiri $Value
     * @return \FurkanMeclis\SuratKargo\Data\CariFisiSatiriPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
