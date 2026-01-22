<?php

namespace FurkanMeclis\SuratKargo\Data;

class UlkePointer extends Pointer
{

    /**
     * @var Ulke $Value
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
     * @return Ulke
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Ulke $Value
     * @return \FurkanMeclis\SuratKargo\Data\UlkePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
