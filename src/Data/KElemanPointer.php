<?php

namespace FurkanMeclis\SuratKargo\Data;

class KElemanPointer extends Pointer
{

    /**
     * @var KEleman $Value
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
     * @return KEleman
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KEleman $Value
     * @return \FurkanMeclis\SuratKargo\Data\KElemanPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
