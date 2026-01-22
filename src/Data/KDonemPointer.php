<?php

namespace FurkanMeclis\SuratKargo\Data;

class KDonemPointer extends Pointer
{

    /**
     * @var KDonem $Value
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
     * @return KDonem
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KDonem $Value
     * @return \FurkanMeclis\SuratKargo\Data\KDonemPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
