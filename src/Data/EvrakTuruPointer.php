<?php

namespace FurkanMeclis\SuratKargo\Data;

class EvrakTuruPointer extends Pointer
{

    /**
     * @var EvrakTuru $Value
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
     * @return EvrakTuru
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param EvrakTuru $Value
     * @return \FurkanMeclis\SuratKargo\Data\EvrakTuruPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
