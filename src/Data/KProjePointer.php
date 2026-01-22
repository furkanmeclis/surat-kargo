<?php

namespace FurkanMeclis\SuratKargo\Data;

class KProjePointer extends Pointer
{

    /**
     * @var KProje $Value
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
     * @return KProje
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KProje $Value
     * @return \FurkanMeclis\SuratKargo\Data\KProjePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
