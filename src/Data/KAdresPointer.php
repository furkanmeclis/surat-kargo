<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAdresPointer extends Pointer
{

    /**
     * @var KAdres $Value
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
     * @return KAdres
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KAdres $Value
     * @return \FurkanMeclis\SuratKargo\Data\KAdresPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
