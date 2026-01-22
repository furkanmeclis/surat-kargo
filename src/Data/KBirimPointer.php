<?php

namespace FurkanMeclis\SuratKargo\Data;

class KBirimPointer extends Pointer
{

    /**
     * @var KBirim $Value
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
     * @return KBirim
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KBirim $Value
     * @return \FurkanMeclis\SuratKargo\Data\KBirimPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
