<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSurucuPointer extends Pointer
{

    /**
     * @var KSurucu $Value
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
     * @return KSurucu
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KSurucu $Value
     * @return \FurkanMeclis\SuratKargo\Data\KSurucuPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
