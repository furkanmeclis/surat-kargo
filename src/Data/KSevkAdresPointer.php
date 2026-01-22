<?php

namespace FurkanMeclis\SuratKargo\Data;

class KSevkAdresPointer extends Pointer
{

    /**
     * @var KSevkAdres $Value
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
     * @return KSevkAdres
     */
    public function getValue()
    {
      return $this->Value;
    }

    /**
     * @param KSevkAdres $Value
     * @return \FurkanMeclis\SuratKargo\Data\KSevkAdresPointer
     */
    public function setValue($Value)
    {
      $this->Value = $Value;
      return $this;
    }

}
