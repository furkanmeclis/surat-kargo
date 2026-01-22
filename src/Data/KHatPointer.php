<?php

namespace FurkanMeclis\SuratKargo\Data;

class KHatPointer extends Pointer
{

    /**
     * @var KHat $Value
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
     * @return KHat
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KHat $Value
     * @return \FurkanMeclis\SuratKargo\Data\KHatPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
