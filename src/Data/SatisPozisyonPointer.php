<?php

namespace FurkanMeclis\SuratKargo\Data;

class SatisPozisyonPointer extends Pointer
{

    /**
     * @var SatisPozisyon $Value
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
     * @return SatisPozisyon
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param SatisPozisyon $Value
     * @return \FurkanMeclis\SuratKargo\Data\SatisPozisyonPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
