<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracSeferPointer extends Pointer
{

    /**
     * @var KAracSefer $Value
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
     * @return KAracSefer
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KAracSefer $Value
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
