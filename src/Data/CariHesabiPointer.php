<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariHesabiPointer extends Pointer
{

    /**
     * @var CariHesabi $Value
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
     * @return CariHesabi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param CariHesabi $Value
     * @return \FurkanMeclis\SuratKargo\Data\CariHesabiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
