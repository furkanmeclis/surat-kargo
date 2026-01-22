<?php

namespace FurkanMeclis\SuratKargo\Data;

class KPazarlamaciPointer extends Pointer
{

    /**
     * @var KPazarlamaci $Value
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
     * @return KPazarlamaci
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KPazarlamaci $Value
     * @return \FurkanMeclis\SuratKargo\Data\KPazarlamaciPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
