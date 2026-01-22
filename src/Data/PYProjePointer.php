<?php

namespace FurkanMeclis\SuratKargo\Data;

class PYProjePointer extends Pointer
{

    /**
     * @var PYProje $Value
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
     * @return PYProje
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param PYProje $Value
     * @return \FurkanMeclis\SuratKargo\Data\PYProjePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
