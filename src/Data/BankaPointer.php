<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaPointer extends Pointer
{

    /**
     * @var Banka $Value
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
     * @return Banka
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param Banka $Value
     * @return \FurkanMeclis\SuratKargo\Data\BankaPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
