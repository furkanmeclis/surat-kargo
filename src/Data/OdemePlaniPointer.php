<?php

namespace FurkanMeclis\SuratKargo\Data;

class OdemePlaniPointer extends Pointer
{

    /**
     * @var OdemePlani $Value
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
     * @return OdemePlani
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param OdemePlani $Value
     * @return \FurkanMeclis\SuratKargo\Data\OdemePlaniPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
