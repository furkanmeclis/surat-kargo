<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEkHizmetPointer extends Pointer
{

    /**
     * @var KEkHizmet $Value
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
     * @return KEkHizmet
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KEkHizmet $Value
     * @return \FurkanMeclis\SuratKargo\Data\KEkHizmetPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
