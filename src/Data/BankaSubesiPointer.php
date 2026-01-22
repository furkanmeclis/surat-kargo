<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaSubesiPointer extends Pointer
{

    /**
     * @var BankaSubesi $Value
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
     * @return BankaSubesi
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param BankaSubesi $Value
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesiPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
