<?php

namespace FurkanMeclis\SuratKargo\Data;

class KVardiyaPointer extends Pointer
{

    /**
     * @var KVardiya $Value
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
     * @return KVardiya
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KVardiya $Value
     * @return \FurkanMeclis\SuratKargo\Data\KVardiyaPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
