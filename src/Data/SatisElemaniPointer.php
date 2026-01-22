<?php

namespace FurkanMeclis\SuratKargo\Data;

class SatisElemaniPointer extends Pointer
{

    /**
     * @var SatisElemani $Value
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
     * @return SatisElemani
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param SatisElemani $Value
     * @return \FurkanMeclis\SuratKargo\Data\SatisElemaniPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
