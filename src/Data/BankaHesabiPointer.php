<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaHesabiPointer extends Pointer
{

    /**
     * @var BankaHesabi $Value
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
     * @return BankaHesabi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param BankaHesabi $Value
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
