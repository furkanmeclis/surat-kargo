<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSubePointer extends Pointer
{

    /**
     * @var KSube $Value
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
     * @return KSube
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KSube $Value
     * @return \FurkanMeclis\SuratKargo\Data\KSubePointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
