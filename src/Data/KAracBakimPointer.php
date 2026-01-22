<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracBakimPointer extends Pointer
{

    /**
     * @var KAracBakim $Value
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
     * @return KAracBakim
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KAracBakim $Value
     * @return \FurkanMeclis\SuratKargo\Data\KAracBakimPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
