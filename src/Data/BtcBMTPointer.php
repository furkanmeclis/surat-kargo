<?php

namespace FurkanMeclis\SuratKargo\Data;

class BtcBMTPointer extends Pointer
{

    /**
     * @var BtcBMT $Value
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
     * @return BtcBMT
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param BtcBMT $Value
     * @return \FurkanMeclis\SuratKargo\Data\BtcBMTPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
