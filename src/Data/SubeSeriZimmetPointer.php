<?php

namespace FurkanMeclis\SuratKargo\Data;

class SubeSeriZimmetPointer extends Pointer
{

    /**
     * @var SubeSeriZimmet $Value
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
     * @return SubeSeriZimmet
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param SubeSeriZimmet $Value
     * @return \FurkanMeclis\SuratKargo\Data\SubeSeriZimmetPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
