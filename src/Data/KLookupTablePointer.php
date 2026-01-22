<?php

namespace FurkanMeclis\SuratKargo\Data;

class KLookupTablePointer extends Pointer
{

    /**
     * @var KLookupTable $Value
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
     * @return KLookupTable
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KLookupTable $Value
     * @return \FurkanMeclis\SuratKargo\Data\KLookupTablePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
