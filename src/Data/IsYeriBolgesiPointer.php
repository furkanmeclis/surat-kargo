<?php

namespace FurkanMeclis\SuratKargo\Data;

class IsYeriBolgesiPointer extends Pointer
{

    /**
     * @var IsYeriBolgesi $Value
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
     * @return IsYeriBolgesi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param IsYeriBolgesi $Value
     * @return \FurkanMeclis\SuratKargo\Data\IsYeriBolgesiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
