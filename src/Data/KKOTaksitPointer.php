<?php

namespace FurkanMeclis\SuratKargo\Data;

class KKOTaksitPointer extends Pointer
{

    /**
     * @var KKOTaksit $Value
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
     * @return KKOTaksit
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KKOTaksit $Value
     * @return \FurkanMeclis\SuratKargo\Data\KKOTaksitPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
