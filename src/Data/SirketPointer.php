<?php

namespace FurkanMeclis\SuratKargo\Data;

class SirketPointer extends Pointer
{

    /**
     * @var Sirket $Value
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
     * @return Sirket
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Sirket $Value
     * @return \FurkanMeclis\SuratKargo\Data\SirketPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
