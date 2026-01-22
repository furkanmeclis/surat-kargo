<?php

namespace FurkanMeclis\SuratKargo\Data;

class IlPointer extends Pointer
{

    /**
     * @var Il $Value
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
     * @return Il
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Il $Value
     * @return \FurkanMeclis\SuratKargo\Data\IlPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
