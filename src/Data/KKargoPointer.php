<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKargoPointer extends Pointer
{

    /**
     * @var KKargo $Value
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
     * @return KKargo
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KKargo $Value
     * @return \FurkanMeclis\SuratKargo\Data\KKargoPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
